<?php

namespace app\modules\complaint\controllers;

use Yii;
use app\modules\complaint\models\TblComplaint;
use app\modules\complaint\models\TblComplaintSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\complaint\models\TblComplaintActivity;
use app\modules\organisation\models\TblProjectState;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use app\modules\general\models\TblGeneralMaster;
use app\modules\complaint\models\TblComplaintAssignment;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\complaint\models\TblComplaintDetailSearch;
use app\modules\general\models\TblFeedbackSearch;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\data\ArrayDataProvider;
use app\modules\complaint\models\TblComplaintTransaction;
use app\modules\complaint\models\TblComplaintTransactionHistory;
use app\modules\complaint\models\TblComplaintTransactionSearch;
use yii\web\Response;
use yii\base\Model;
use app\modules\complaint\models\TblComplaintHistory;
use app\modules\complaint\models\TblComplaintDetailHistory;
use app\modules\inventory\models\TblDispatchDetail;
use yii\bootstrap\ActiveForm;
use app\modules\sms\models\TblAlertNotification;
use yii\helpers\Url;
use yii\helpers\Json;
use app\modules\usermanagement\models\User;
use app\modules\inventory\models\TblMaterialStock;
use app\modules\organisation\models\TblPartyPermissionForSerialNo;
use app\modules\organisation\models\TblProject;
use yii\helpers\ArrayHelper;

/**
 * TblComplaintController implements the CRUD actions for TblComplaint model.
 */
class TblComplaintController extends \app\controllers\ChildController {

    public $freeAccessActions = ['check-sr-no', 'get-grep-no-list', 'check-warranty-period', 'get-transaction-spare'];

    /**
     * Lists all TblComplaint models.
     * @return mixed
     */
    public function actionIndex($complaint_code = '') {
        $searchModel = new TblComplaintSearch();
        $searchModel->scenario = 'searchDate';
        $comp_detail_model = new TblComplaintDetail();
        $comp_detail_data = [];
        if (!empty($complaint_code)) {
            $comp_detail_model->complaint_code = $complaint_code;
//            $comp_detail_data = $comp_detail_model->
            $searchModel->complaint_code = $complaint_code;
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $activity_model = new TblComplaintAssignment();
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'activity_model' => $activity_model
        ]);
    }

    /**
     * Displays a single TblComplaint model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $ajax = false) {
        $model = new TblComplaint();
        $model = $model->findOne($id);
        $searchModel = new TblComplaintDetailSearch();
        $searchModel->complaint_code = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $fsearchModel = new TblFeedbackSearch();
        $fsearchModel->refference_code = $id;
        $fsearchModel->refference_type = $model->tableSchema->name;
        $fdataProvider = $fsearchModel->search(Yii::$app->request->queryParams);
        if ($ajax) {
            return $this->renderAjax('view', [
                        'model' => $model,
                        'searchModel' => $searchModel, 'fsearchModel' => $fsearchModel,
                        'dataProvider' => $dataProvider, 'fdataProvider' => $fdataProvider,
                        'callingAction' => 'view',
            ]);
        } else {
            return $this->render('view', [
                        'model' => $model,
                        'searchModel' => $searchModel, 'fsearchModel' => $fsearchModel,
                        'dataProvider' => $dataProvider, 'fdataProvider' => $fdataProvider,
                        'callingAction' => 'view',
            ]);
        }
    }

    /**
     * Creates a new TblComplaint model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblComplaint();
        $model->scenario = 'create';
        $detail_model = new TblComplaintDetail();
        $detail_model->scenario = 'create';
        $master_model = [];
        $detail_data = [];
        $model->complaint_datetime = date('d-m-Y');
        if (Yii::$app->request->post()) {
            $model->setAttributes(Yii::$app->request->post()['TblComplaint']);
            $model->complaint_code = (string) Yii::$app->general->getUniqueKey();
            $model->complaint_datetime = date('Y-m-d', strtotime($model->complaint_datetime)) . ' ' . $model->time;
            $model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
            $time = $model->time;
            $company_code = $model->company_code;
            $party_code = $model->party_code;
            $plant_code = $model->plant_code;
            $mcc_code = $model->mcc_code;
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }
            $model->state_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') : NULL;
            $model->district_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') : NULL;
            $model->entry_type = 'PORTAL';
            $master_model[] = $model;
            $tblPartyPermission = new TblPartyPermissionForSerialNo();
            $tblPartyPermission = $tblPartyPermission->find()->where(['party_code' => $party_code, 'is_allow_without_sr_no' => 1])->one();
            $detail_data = Yii::$app->request->post()['TblComplaintDetail'];
            unset($detail_data[0]);
            $i = 0;
            foreach ($detail_data as $details) {
                $comp_detail_model = new TblComplaintDetail();
                $comp_detail_model->setAttributes($details);
                if (empty($tblPartyPermission)) {
                    if (Yii::$app->session['VendorType'] == 'OTHER' && $comp_detail_model->warranty_till_date == '' && $comp_detail_model->warranty_till_date == Null) {
                        Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                            'message' => Yii::t('app', 'Please add valid machine details.')]);
                        return $this->redirect('create');
                    }
                }
                $comp_detail_model->complaint_code = $model->complaint_code;
                $comp_detail_model->complaint_detail_code = Yii::$app->general->getUniqueKey($i);
                $comp_detail_model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                $master_model[] = $comp_detail_model;
                $key = $comp_detail_model->machine_code . '_' . $comp_detail_model->machine_sr_no;
                $detail_data[$key] = $details;
                $i++;
            }
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction($master_model, ['Complaint', 'create']);
                if ($transaction == 'customRedirect') {
                    $PastUpdatePermission = User::canRoute('/complaint/tbl-complaint/past-update');
                    if ($PastUpdatePermission) {
                        return $this->redirect(['past-update', 'id' => $model->complaint_code]);
                    } else {
                        return $this->redirect(['index']);
                    }
                } else {
                    $model->time = $time;
                    $model->company_code = $company_code;
                    $model->party_code = $party_code;
                    $model->plant_code = $plant_code;
                    $model->mcc_code = $mcc_code;
                    $model->org_master_code = $mcc_code;
                    $model->complaint_datetime = date('d-m-Y', strtotime($model->complaint_datetime));
                }
            }
        }

        return $this->render('create', [
                    'model' => $model, 'detail_model' => $detail_model, 'detail_data' => $detail_data,
        ]);
    }

    /**
     * Updates an existing TblComplaint model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $past_update = FALSE;
        $editable = FALSE;
        $detailModel = [];
        $dataProvider = [];
        $model = [];
        $updateData = $this->UpdateComaplaint($id, $detailModel, $model, $dataProvider);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'past_update' => $past_update,
                    'editable' => $editable,
                    'detailModel' => $detailModel,
        ]);
    }

    /**
     * Deletes an existing TblComplaint model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TblComplaint model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblComplaint the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblComplaint::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionGetStates() {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $id = $parents[0];
                $model = new TblProjectState();
                $list = $model->getStateList($id);
                foreach ($list as $key => $r) {
                    $out[] = array('id' => $key,
                        'name' => $r);
                }
                echo \yii\helpers\Json::encode(['output' => $out, 'selected' => '']);
                return;
            }
        }
        echo \yii\helpers\Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetPlant() {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $id = $parents[0];
                $model = new TblPlant();
                $list = $model->getPlantList($id);
                foreach ($list as $key => $r) {
                    $out[] = array('id' => $key,
                        'name' => $r);
                }
                echo \yii\helpers\Json::encode(['output' => $out, 'selected' => '']);
                return;
            }
        }
        echo \yii\helpers\Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetDistricts() {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $id = $parents[0];
                $model = new TblDistricts();
                $list = $model->getDistrictsList($id);
                foreach ($list as $key => $r) {
                    $out[] = array('id' => $key,
                        'name' => $r);
                }
                echo \yii\helpers\Json::encode(['output' => $out, 'selected' => '']);
                return;
            }
        }
        echo \yii\helpers\Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetMcc() {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $id = $parents[0];
                $model = new TblMcc();
                $list = $model->getMccList($id);
                foreach ($list as $key => $r) {
                    $out[] = array('id' => $key,
                        'name' => $r);
                }
                echo \yii\helpers\Json::encode(['output' => $out, 'selected' => '']);
                return;
            }
        }
        echo \yii\helpers\Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionPrintComplaint($id) {
        $controls = [];
        $controls['p_complaint_code'] = $id;
        $this->printDocument($controls, '/ServiceReport', 'ServiceReport', 'pdf');
    }

    public function actionDetailTransaction($id, $machine_code = '', $user_code = '', $status_date = '', $status_time = '') {
        $model = new TblComplaintDetail();
        $model = $model->findOne($id);
        $model->machine_code = !empty($machine_code) ? $machine_code : $model->machine_code;
        $model->user_code = !empty($user_code) ? $user_code : $model->user_code;
        $model->complaint_detail_code = !empty($id) ? $id : $model->complaint_detail_code;
        $model->scenario = 'portalupdate';
        $searchModel = new TblComplaintTransactionSearch();
        $searchModel->complaint_detail_code = $model->complaint_detail_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $transactionModel = new TblComplaintTransaction();
        $transactionModel->complaint_detail_code = $model->complaint_detail_code;
        $transactionModel->complaint_code = $model->complaint_code;
        $transactionModel->transaction_date = !empty($status_date) && !empty($status_time) ? date('Y-m-d', strtotime($status_date)) . ' ' . $status_time : $transactionModel->transaction_date;
        if ($transactionModel->load(Yii::$app->request->post())) {
            $transModel = TblComplaintTransaction::find()->where(['complaint_detail_code' => $id])->one();
            $dateTime = $transactionModel->transaction_date;
            if (!empty($transModel)) {
                $dateTime = $transModel['transaction_date'];
            }
            $postData = Yii::$app->request->post();
            $user_code = !empty($postData['TblComplaintDetail']) ? (!empty($postData['TblComplaintDetail']['user_code']) ? $postData['TblComplaintDetail']['user_code'] : $transactionModel->complaintDetail->user_code) : $transactionModel->complaintDetail->user_code;
            $child_model = [];
            $detailModel = new TblComplaintDetail();
            $detailModel = $detailModel->findOne($id);
            $detailModel->status_datetime = $dateTime;
            $detailModel->user_code = $user_code;
            $child_model[] = $detailModel;
            $updateFlag = false;
            if (!empty($transactionModel->complaint_transaction_code)) {
                $transactionModelData = $transactionModel->findOne($transactionModel->complaint_transaction_code);
                if (!empty($transactionModelData)) {
                    $updateFlag = true;
                    $txnHistoryModel = new TblComplaintTransactionHistory();
                    Yii::$app->operation->history($transactionModelData, $txnHistoryModel, 'UPDATE');
                    $child_model[] = $txnHistoryModel;
                    $transactionModel = $transactionModelData;
                    if ($updateFlag == false) {
                        $transactionModel->product_code = '';
                        $transactionModel->new_sr_no = '';
                    }
                    $transactionModel->load(Yii::$app->request->post());
                }
            } else {
                $transactionModel->complaint_transaction_code = !empty($transactionModel->complaint_transaction_code) ? $transactionModel->complaint_transaction_code : Yii::$app->general->getUniqueKey();
            }
            $transactionModel->user_code = !empty($postData['TblComplaintDetail']) ? (!empty($postData['TblComplaintDetail']['user_code']) ? $postData['TblComplaintDetail']['user_code'] : $transactionModel->complaintDetail->user_code) : $transactionModel->complaintDetail->user_code;
            Yii::$app->response->format = Response::FORMAT_JSON;
            $transactionModel->transaction_date = $dateTime;
            $txndetail = $postData['TblComplaintTransaction'];
            if (!empty($txndetail['invoice_no'])) {
                $transactionModel->invoice_no = ($txndetail['invoice_no'] == 1) ? 'AMC' : '';
                $transactionModel->invoice_date = !empty($txndetail['invoice_date']) ? date('Y-m-d H:i:s', strtotime($txndetail['invoice_date'])) : NULL;
                $transactionModel->invoice_update_by = isset(\Yii::$app->user->identity->user_code) ? \Yii::$app->user->identity->user_code : null;
            } else {
                $transactionModel->invoice_no = NULL;
            }
            $transactionModel->scenario = 'portaltransactionupdate';
            $transactionModel->entry_type = 'PORTAL';
            if ($updateFlag == true) {
                $transactionModel->scenario = 'portaltxnupdate';
            }
            $error_flag = false;
            if ($updateFlag == false && !empty($transactionModel->new_sr_no)) {
                $sr_grep = explode('###', $transactionModel->new_sr_no);
                $transactionModel->new_sr_no = $sr_grep[1];
                $transactionModel->new_grep_no = $sr_grep[0];
            }
            $child_model[] = $transactionModel;
            if ($transactionModel->validate()) {
                $transaction = $this->generalModel->saveTransaction($child_model, ['Spare Detail', 'edit']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    $searchModel->complaint_detail_code = $model->complaint_detail_code;
                    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
                    return $this->renderAjax('transaction_grid', [
                                'searchModel' => $searchModel,
                                'dataProvider' => $dataProvider,
                                'actions' => true
                    ]);
                }
            } else {
                $data = [];
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($transactionModel);
                return $data;
            }
        }

        return $this->renderAjax('_transaction_form', [
                    'model' => $model,
                    'transactionModel' => $transactionModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionGetTransactionRecord() {
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!empty($_POST)) {
            $model = new TblComplaintTransaction();
            $model->complaint_transaction_code = $_POST['complaint_transaction_code'];
            $modelData = $model->findOne($model->complaint_transaction_code);
            if (!empty($modelData)) {
                $data['status'] = 'success';
                $data['complaint_transaction_data'] = $modelData;
                $data['machine_code'] = $modelData->complaintDetail->machine_code;
                $data['user_code'] = !empty($_POST['user_code']) ? $_POST['user_code'] : $modelData->complaintDetail->user_code;
            }
        }
        return $data;
    }

    public function actionDeleteTransactionRecord($id) {
        $model = new TblComplaintTransaction();
        $historyModel = new TblComplaintTransactionHistory();
        $modelData = $model->findOne($id);
        Yii::$app->response->format = Response::FORMAT_JSON;
        $data = [];
        $data['status'] = 'error';

        if (!empty($modelData)) {
            Yii::$app->operation->history($modelData, $historyModel, 'DELETE');
            $childModel[] = $historyModel;
            $transaction = $this->generalModel->saveDeleteTransaction([], $childModel, [$modelData], ['Complaint Transaction', 'edit']);
            // var_dump($transaction);die;
            if ($transaction == 'customRedirect') {
                $data['status'] = 'success';
                $data['message'] = Yii::t('app', 'Spare detail deleted Successfuly');
            }
        }
        return $data;
    }

    public function actionComplaintStatus($complaint_code = '') {
        $model = new TblComplaint();
        $model->scenario = 'approve_complaint';
        $model->complaint_code = $complaint_code;

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $modelExpData = $model->findOne($model->complaint_code);
            $modelExpData->scenario = 'approve_complaint';
            $historyModel = new TblComplaintHistory();
            Yii::$app->operation->history($modelExpData, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $modelExpData->approval_status = $model->approval_status;
            $modelExpData->approval_remarks = $model->approval_remarks;

            $complaint_status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Rejected');
            $deleteModel = [];
            if ($modelExpData->approval_status == $complaint_status) {
                $trModel = TblComplaintTransaction::find()->where(['complaint_code' => $model->complaint_code])->all();
                foreach ($trModel as $detailData) {
                    $historyModel = new TblComplaintTransactionHistory();
                    Yii::$app->operation->history($detailData, $historyModel, 'UPDATE');
                    $childModel[] = $historyModel;
                    $deleteModel[] = $detailData;
                }
            }
            $transaction = $this->generalModel->saveDeleteTransaction([$modelExpData], $childModel, $deleteModel, ['Complaint Approval', 'edit']);
//            $transaction = $this->generalModel->saveTransaction([$modelExpData], [], $childModel, ['Complaint Approval', 'edit']);
            $this->redirect(Url::to(['/complaint/tbl-complaint/view', 'id' => $model->complaint_code]));
            return;
        }
        return $this->renderAjax('complaint_status', [
                    'model' => $model,
        ]);
    }

    public function actionGetWarrantyPeriod() {
        $sr_no = Yii::$app->request->post('machine_sr_no');
        $product = Yii::$app->request->post('machine_code');
        $comCode = Yii::$app->request->post('complaint_code');
        $model = new TblComplaintDetail();
        $model->complaint_code = $comCode;
        $model->machine_code = $product;
        $model->machine_sr_no = $sr_no;
        $data = $model->getWarrantyPeriod();
        $tilldata = $model->getWarrantyRemain();
        if (!empty($data)) {
            return Json::encode(['status' => 'success', 'data' => $data, 'tilldata' => $tilldata]);
        } else {
            return Json::encode(['status' => 'error']);
        }
    }

    public function actionPastUpdate($id) {
        $past_update = TRUE;
        $editable = false;
        $detailModel = [];
        $dataProvider = [];
        $model = [];
        $updateData = $this->UpdateComaplaint($id, $detailModel, $model, $dataProvider);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'editable' => $editable,
                    'past_update' => $past_update,
                    'detailModel' => $detailModel,
        ]);
    }

    public function UpdateComaplaint($id, &$detailModel, &$model, &$dataProvider) {
        $model = $this->findModel($id);
        $model->scenario = 'portalupdate';
        $model->email = $model->setEmail();
        $detailModel = TblComplaintDetail::find()->where(['complaint_code' => $id])->orderBy('CAST(complaint_detail_code as decimal(38)) asc')->all();
        $org_model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $model->org_master_code;
        $data = $org_model->getOrgData($child_type, $child_code);
        $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
        $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        $model->plant_code = !empty($data['PLANT']) ? $data['PLANT'] : NULL;
        $model->mcc_code = !empty($data['MCC']) ? $data['MCC'] : NULL;
        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblComplaintHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            foreach ($detailModel as $dh) {
                $historyModel = new TblComplaintDetailHistory();
                Yii::$app->operation->history($dh, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $dh->scenario = 'portalupdate';
                $dh->machine_sr_no = '';
            }
            $postData = Yii::$app->request->post()['TblComplaint'];
            $model->mcc_code = !empty($postData['mcc_code']) ? $postData['mcc_code'] : NULL;
            $model->plant_code = !empty($postData['plant_code']) ? $postData['plant_code'] : NULL;

            $model->load(Yii::$app->request->post());
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }
            Model::loadMultiple($detailModel, Yii::$app->request->post());
            if ($model->validate() && Model::validateMultiple($detailModel)) {
                $modelData = [];
                $model->email = trim($model->email, ',');
                if (Yii::$app->request->post()['update'] == 'update_and_mail') {
                    $model->update_status = 2;
                }
                $model->update_status = ($model->update_status == 2) ? 2 : 1;
                $model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved');
                $model->final_status = '';
                $model->final_status_from = '';
                $model->final_status_by = '';
                $model->final_status_at = '';
                $model->final_status_remarks = '';
                $modelData[] = $model;
                $auto_inc = 1;
                foreach ($detailModel as $dh) {

                    $assign_model = new TblComplaintAssignment();
                    $assign_model = $assign_model->getComplaintAssignment($dh->complaint_detail_code);
                    $reassign = false;
                    $activity = false;
                    if (!empty($assign_model) && $assign_model->user_code != $dh->user_code) {
                        $reassign = true;
                        $assign_model->user_code = $dh->user_code;
                        $modelData[] = $assign_model;
                        $activity = true;
                    }
                    if (empty($assign_model)) {
                        $reassign = false;
                        $assign_model = new TblComplaintAssignment();
                        $assign_model->complaint_code = $dh->complaint_code;
                        $assign_model->complaint_detail_code = $dh->complaint_detail_code;
                        $assign_model->complaint_assignmnet_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                        $assign_model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved');
                        $assign_model->time = $dh->resolve_time;
                        $assign_model->status_datetime = date('Y-m-d', strtotime($dh->status_datetime)) . ' ' . $dh->resolve_time;
                        $assign_model->user_code = $dh->user_code;
                        $modelData[] = $assign_model;
                        $activity = true;
                    }

                    if ($activity) {
                        $assign_activity_model = new TblComplaintActivity();
                        $assign_activity_model->complaint_activity_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                        $assign_activity_model->complaint_code = $dh->complaint_code;
                        $assign_activity_model->complaint_detail_code = $dh->complaint_detail_code;
                        $assign_activity_model->remarks = $dh->remarks;
                        $assign_activity_model->user_code = $dh->user_code;
                        $assign_activity_model->activity_type = 'Complaint Assign';
                        $assign_activity_model->entry_type = 'PORTAL';
                        if ($reassign) {
                            $assign_activity_model->activity_type = 'Complaint Re-assign';
                        }
                        $modelData[] = $assign_activity_model;
                    }

                    $transactionDetail = new TblComplaintTransaction();
                    $transactionDetail = $transactionDetail->getTransactionDetail($dh->complaint_detail_code);
                    if ($transactionDetail == 0) {
                        $dh->status_datetime = date('Y-m-d', strtotime($dh->status_datetime)) . ' ' . $dh->resolve_time;
                    }
                    $dh->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved');
                    $activity_model = new TblComplaintActivity();
                    $activity_model->complaint_activity_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                    $activity_model->complaint_code = $dh->complaint_code;
                    $activity_model->complaint_detail_code = $dh->complaint_detail_code;
                    $activity_model->remarks = $dh->remarks;
                    $activity_model->user_code = $dh->user_code;
                    $activity_model->activity_type = Yii::$app->general->getGeneralMasterName($dh->complaint_resolved_type);
                    $activity_model->entry_type = 'PORTAL';
                    $modelData[] = $activity_model;
                    $modelData[] = $dh;
                    $auto_inc++;
                }
                $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['Complaint', 'edit']);
                if ($transaction == 'customRedirect') {
                    if (Yii::$app->request->post()['update'] == 'update_and_mail') {
                        $notificationModel = new TblAlertNotification();
                        $notificationModel->updateRecords($model->complaint_code, 'EMAIL', 0, 'complaint_resolve');
                    }
                    return true;
                }
            }
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);
        return false;
    }

    public function actionUpdateAll($id) {
        $editable = TRUE;
        $past_update = TRUE;
        $detailModel = [];
        $dataProvider = [];
        $model = [];
        $updateData = $this->UpdateComaplaint($id, $detailModel, $model, $dataProvider);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'editable' => $editable,
                    'past_update' => $past_update,
                    'detailModel' => $detailModel,
        ]);
    }

    public function actionCheckSrNo() {
        $machine = Yii::$app->request->post('machine_code');
        $model = new TblComplaintDetail();
        $model->machine_code = $machine;
        $data = Yii::$app->general->getforeignkey($model->machineType, 'is_serial_no');
        $complaint_type = Yii::$app->general->getforeignkey($model->machineType, 'parent_id');
        $complaint_type = !empty($complaint_type) && $complaint_type != 'N/A' ? $complaint_type : '';
        $srNo = !empty($data) && $data != 'N/A' ? $data : 0;
        return Json::encode(['status' => 'success', 'sr_no' => $srNo, 'complaint_type' => $complaint_type]);
    }

    public function actionGetGrepNo() {
        $srNo = Yii::$app->request->post('sr_no');
        $product = Yii::$app->request->post('product');
        $user = Yii::$app->request->post('user');
        $model = new TblMaterialStock();
        $list = $model->getGrepNo($product, $user, $srNo);
        $grepNo = !empty($list) ? $list->grep_no : '';
        return Json::encode(['status' => 'success', 'grep_no' => $grepNo]);
    }

    public function actionGetGrepNoList() {
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            $product = !empty($value[0]) ? $value[0] : '';
            $srNo = !empty($value[1]) ? $value[1] : '';
            $user = !empty($value[2]) ? $value[2] : '';
            $model = new TblMaterialStock();
            $list = $model->getGrepNoList($product, $user, $srNo);
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionCheckWarrantyPeriod() {
        $machine = Yii::$app->request->post('machine_code');
        $sr_no = Yii::$app->request->post('sr_no');
        $org_master_code = Yii::$app->request->post('org_master_code');
        $model = new TblDispatchDetail();
        if ($machine != '' && $sr_no != '' && $org_master_code != '' && $machine != null && $sr_no != null && $org_master_code != null)
            $data = $model->fetchWarrantyDetail($machine, $sr_no, $org_master_code);
        else
            $data = null;
        if ($data != '' && $data != null) {
            $tillDate = date_create(date('Y-m-d', strtotime($data->warranty_till_date)));
            $todayDate = date_create(date('Y-m-d'));
            if ($tillDate < $todayDate) {
                return Json::encode(['status' => 'success', 'warranty_till_date' => $data->warranty_till_date, 'remaining_days' => '0 Months 0 Days']);
            } else {
                $diff = date_diff($tillDate, $todayDate);
                $remaining_period = ($diff->m + ($diff->y * 12)) . ' Months ' . $diff->d . ' Days';
            }
            return Json::encode(['status' => 'success', 'warranty_till_date' => $data->warranty_till_date, 'remaining_days' => $remaining_period]);
        } else {
            return Json::encode(['status' => 'error', 'warranty_till_date' => '', 'remaining_days' => '']);
        }
    }

    public function actionTransactionDetail() {
        $complaint_detail_code = Yii::$app->request->post('complaint_detail_code');
        $transactions = new TblComplaintTransaction();
        $transactions = $transactions->getTransactionDetail($complaint_detail_code);
        $complaintDetail = TblComplaintDetail::findOne($complaint_detail_code);
        $resolvedStatus = false;
        if ($complaintDetail->complaint_status == Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved') || $transactions > 0) {
            $resolvedStatus = true;
        }
        return Json::encode(['status' => 'success', 'disableStatus' => $resolvedStatus]);
    }

    public function actionUpdateComplaintInvoice() {
        $transaction_model = new TblComplaintTransaction();
        $transaction_model->scenario = 'invoiceScreen';
        $transaction_model->invoice_date = date('Y-m-d');
        $master_model = [];
        $detail_data = [];
        if (Yii::$app->request->post()) {
            $cmp_transaction = new TblComplaintTransaction();
            $cmp_transaction->load(Yii::$app->request->post());
            $model = $cmp_transaction->getDataSrnoWise($cmp_transaction->new_sr_no);
            if (empty($model)) {
                $model = $cmp_transaction->getTransaction($cmp_transaction->non_sr_product_code);
            }
            if (empty($model->invoice_no)) {
                $model->invoice_no = $cmp_transaction->invoice_no;
                $model->invoice_date = date('Y-m-d H:i:s', strtotime($cmp_transaction->invoice_date));
                $model->invoice_update_by = isset(\Yii::$app->user->identity->user_code) ? \Yii::$app->user->identity->user_code : null;
                $model->scenario = 'invoiceUpdate';
                $master_model[] = $model;
                if ($model->validate()) {
                    $transaction = $this->generalModel->saveTransaction($master_model, [], [], ['Complaint Transaction Invoice', 'edit']);
                }
            } else {
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => Yii::t('app', 'Invoice No. already updated')]);
            }
        }
        return $this->render('update_complaint_invoice', [
                    'model' => $transaction_model,
                    'type' => 'update',
        ]);
    }

    public function actionGetProductName() {
        $machine_sr_no = Yii::$app->request->post('machine_sr_no');
        $post_transaction_code = Yii::$app->request->post('transaction_code');
        $transactions = new TblComplaintTransaction();
        if (empty($post_transaction_code)) {
            $transaction_detail = $transactions->getDataSrnoWise($machine_sr_no);
        } else {
            $transaction_detail = $transactions->getTransaction($post_transaction_code);
        }
        if (!empty($transaction_detail)) {
            if (empty($transaction_detail->invoice_no)) {
                // $transactions->product_code = $transaction_detail->product_code;
                $tblComplaint = new TblComplaint();
                $tblComplaint->complaint_code = $transaction_detail->complaint_code;
                $tblComplaint = $tblComplaint->getComplaint();
                $tblProject = new TblProject();
                $tblOrganisationMaster = new TblOrganisationMaster();
                $tblProject->project_code = $tblComplaint->project_code;
                $tblProject = $tblProject->getProject();
                $party_code = $tblOrganisationMaster->getOrgData('PARTY', $tblProject->org_master_code);
                $tblOrganisationMaster->org_master_code = $party_code['PARTY'];
                $party_name = Yii::$app->general->getforeignkey($tblOrganisationMaster->organisationCode, 'organisation_name');

                $project_name = Yii::$app->general->getforeignkey($tblComplaint->projectCode, 'project_name');
                $product_name = Yii::$app->general->getforeignkey($transaction_detail->productName, 'field_value');
                $transaction_detail->user_code = Yii::$app->general->getforeignkey($transaction_detail->compDetailCode, 'user_code');
                $user = Yii::$app->general->getforeignkey($transaction_detail->userCode, 'name');
                $complaint_date = Yii::$app->controls->view_date($tblComplaint->complaint_datetime);

                return Json::encode(['status' => 'success', 'product_name' => $product_name, 'user' => $user, 'project_name' => $project_name, 'complaint_date' => $complaint_date, 'party_name' => $party_name]);
            } else {
                return Json::encode(['status' => 'error', 'msg' => Yii::t('app', 'Invoice No. already updated')]);
            }
        }
        return Json::encode(['status' => 'error', 'msg' => Yii::t('app', 'Serial No. is not correct')]);
    }

    public function actionGetTransactionSpare() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $complaint_code = $_POST['depdrop_parents'][0];
            $transactions = new TblComplaintTransaction();
            $transactions = $transactions->find()->where(['complaint_code' => $complaint_code])->andWhere(['or', ['new_sr_no' => null], ['new_sr_no' => '']])->andWhere(['or', ['invoice_no' => null], ['invoice_no' => '']])->all();
            // echo $transactions->createCommand()->getRawSql();die;
            if (!empty($transactions)) {
                $value = ArrayHelper::map($transactions, 'complaint_transaction_code', function($data) {
                            return $data->product_code;
                        });

                $general_master = new TblGeneralMaster();
                foreach ($value as $key => $r) {
                    $general_master->master_code = $r;
                    $out[] = array('id' => $key, 'name' => Yii::$app->general->getforeignkey($general_master->master, 'field_value'));
                }
            }
        }
        return Json::encode(['output' => $out, 'selected' => '']);
    }

    public function actionComplaintClose($complaint_code = '') {
        $model = new TblComplaint();
        $model->complaint_code = $complaint_code;
        $saveModel = [];
        $historyModel = [];
        $msg = '';
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $action = Yii::$app->request->post('action');
            $modelCompalint = $this->findModel($model->complaint_code);
            $complaintHistory = new TblComplaintHistory();
            Yii::$app->operation->history($modelCompalint, $complaintHistory, 'UPDATE');
            $historyModel[] = $complaintHistory;
            $modelCompalint->final_status_remarks = $model->final_status_remarks;
            $modelCompalint->final_status_at = date('Y-m-d H:i:s');
            $modelCompalint->final_status_by = Yii::$app->user->identity->id;
            $modelCompalint->final_status_from = 'PORTAL';

            if ($action == 'close') {
                $modelCompalint->final_status = 1;
                $msg = 'Complaint Close';
            } elseif ($action == 'reopen') {
                $modelCompalint->final_status = 2;
                $modelCompalint->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                $msg = 'Complaint Re-Open';
            }
            $saveModel[] = $modelCompalint;

            $complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
            if ($modelCompalint->complaint_status == $complaint_status) {
                $detailModel = TblComplaintDetail::find()->where(['complaint_code' => $model->complaint_code])->all();
                foreach ($detailModel as $detailData) {
                    $detailHistoryModel = new TblComplaintDetailHistory();
                    Yii::$app->operation->history($detailData, $detailHistoryModel, 'UPDATE');
                    $historyModel[] = $detailHistoryModel;
                    $detailData->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                    $saveModel[] = $detailData;
                }
            }

            $transaction = $this->generalModel->saveTransaction($saveModel, $historyModel, [$msg, 'edit']);
            $this->redirect(Url::previous());
            return;
        }
        return $this->renderAjax('close_complaint', [
                    'model' => $model,
        ]);
    }

    public function actionViewCloseComplaint($id) {
        $model = new TblComplaint();
        $model = $model->findOne($id);
        $searchModel = new TblComplaintDetailSearch();
        $searchModel->complaint_code = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $fsearchModel = new TblFeedbackSearch();
        $fsearchModel->refference_code = $id;
        $fsearchModel->refference_type = $model->tableSchema->name;
        $fdataProvider = $fsearchModel->search(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel, 'fsearchModel' => $fsearchModel,
                    'dataProvider' => $dataProvider, 'fdataProvider' => $fdataProvider,
                    'callingAction' => 'close',
        ]);
    }

}
