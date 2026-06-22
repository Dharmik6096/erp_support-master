<?php

namespace app\modules\installation\controllers;

use Yii;
use app\modules\installation\models\TblInstallation;
use app\modules\installation\models\TblInstallationDeletedTransaction;
use app\modules\installation\models\TblInstallationSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\widgets\ActiveForm;
use yii\web\Response;
use app\modules\installation\models\TblInstallationDetailSearch;
use app\modules\installation\models\TblInstallationMiscSearch;
use yii\helpers\Json;
use app\modules\installation\models\TblInstallationDetail;
use app\modules\installation\models\TblInstallationDetailHistory;
use app\modules\installation\models\TblInstallationHistory;
use app\modules\installation\models\TblInstallationMiscHistory;
use app\modules\installation\models\TblInstallationMisc;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\data\ArrayDataProvider;
use yii\base\Model;
use yii\helpers\Url;
use app\modules\sms\models\TblAlertNotification;
use app\modules\inventory\models\TblDispatchVlcc;
use app\modules\inventory\models\TblDispatchVlccHistory;

/**
 * TblInstallationController implements the CRUD actions for TblInstallation model.
 */
class TblInstallationController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-warranty-data'];

    /**
     * Lists all TblInstallation models.
     * @return mixed
     */
    public function actionIndex() {
        $model = new TblInstallation();
        $searchModel = new TblInstallationSearch();
        $searchModel->scenario = 'searchDate';
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single TblInstallation model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $ajax = false) {

        $dsearchModel = new TblInstallationDetailSearch();
        $dsearchModel->installation_code = $id;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        $msearchModel = new TblInstallationMiscSearch();
        $msearchModel->installation_code = $id;
        $mdataProvider = $msearchModel->search(Yii::$app->request->queryParams);
        if ($ajax) {
            return $this->renderAjax('view', [
                        'model' => $this->findModel($id),
                        'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
                        'mdataProvider' => $mdataProvider, 'msearchModel' => $msearchModel,
            ]);
        } else {
            return $this->render('view', [
                        'model' => $this->findModel($id),
                        'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
                        'mdataProvider' => $mdataProvider, 'msearchModel' => $msearchModel,
            ]);
        }
    }

    /**
     * Creates a new TblInstallation model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblInstallation();
        $model->scenario = 'create_inst';
        $detail_model = new TblInstallationDetail();
        $detail_model->scenario = 'create_inst';
        $miscModel = new TblInstallationMisc();
        $miscModel->scenario = 'create_inst';

        $master_model = [];
        $detail_data = [];
        $misc_data = [];
        $count = $miscModel->getInstallationMisc();
        $miscModels = [];
        for ($i = 0; $i < $count; $i++) {
            $miscModel = new TblInstallationMisc();
            $miscModels[] = $miscModel;
        }
        if (Yii::$app->request->post()) {
            $model->setAttributes(Yii::$app->request->post()['TblInstallation']);
            $model->installation_code = (string) Yii::$app->general->getUniqueKey();
            $model->installation_datetime = date('Y-m-d', strtotime($model->installation_datetime)) . ' ' . $model->time;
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
            $model->state_code = (Yii::$app->general->getforeignkey($model->organisationMasterCode, 'state_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->organisationMasterCode, 'state_code') : NULL;
            $model->district_code = (Yii::$app->general->getforeignkey($model->organisationMasterCode, 'district_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->organisationMasterCode, 'district_code') : NULL;
            $model->email = trim($model->email, ',');
            if (Yii::$app->request->post()['insert'] == 'insert_and_mail') {
                $model->update_status = 2;
            }
            $model->entry_type = 'PORTAL';
            $model->status = 1;
            $master_model[] = $model;

            $detail_data = Yii::$app->request->post()['TblInstallationDetail'];
            $i = 0;
            foreach ($detail_data as $details) {
                if (is_array($details)) {
                    $detail_model = new TblInstallationDetail();
                    $detail_model->scenario = 'create_inst';
                    $detail_model->setAttributes($details);
                    $detail_model->installation_code = $model->installation_code;
                    $detail_model->inst_detail_code = Yii::$app->general->getUniqueKey($i);
                    $master_model[] = $detail_model;
                    $i++;
                }
            }
            $misc_data = Yii::$app->request->post()['TblInstallationMisc'];
            $miscModels = [];
            foreach ($misc_data as $details) {
                if (is_array($details)) {
                    $misc_model = new TblInstallationMisc();
                    $misc_model->scenario = 'create_inst';
                    $misc_model->setAttributes($details);
                    $misc_model->installation_code = $model->installation_code;
                    $misc_model->inst_misc_code = Yii::$app->general->getUniqueKey($i);
                    $master_model[] = $misc_model;
                    $misc_model->validate();
                    $miscModels[] = $misc_model;
                    $i++;
                }
            }
            if ($model->validate() && $detail_model->validate() && $misc_model->validate()) {
                $transaction = $this->generalModel->saveTransaction($master_model, ['Installation', 'create']);
                if ($transaction == 'customRedirect') {
                    if (Yii::$app->request->post()['insert'] == 'insert_and_mail') {
                        $notificationModel = new TblAlertNotification();
                        $notificationModel->updateRecords($model->installation_code, 'EMAIL', 0, 'new_installation');
                    }
                    return $this->redirect(['index']);
                } else {
                    $model->company_code = $company_code;
                    $model->party_code = $party_code;
                    $model->plant_code = $plant_code;
                    $model->mcc_code = $mcc_code;
                    $model->org_master_code = $mcc_code;
                    $model->installation_datetime = date('d-m-Y', strtotime($model->installation_datetime));
                }
            }
        }
        return $this->render('create', [
                    'model' => $model, 'detail_model' => $detail_model, 'detail_data' => $detail_data,
                    'miscModel' => $miscModel, 'miscModels' => $miscModels
        ]);
    }

    /**
     * Updates an existing TblInstallation model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $editable = FALSE;
        $detailModel = [];
        $dataProvider = [];
        $miscdataProvider = [];
        $instDetailModel = [];
        $model = [];
        $updateData = $this->UpdateInstallation($id, $detailModel, $model, $dataProvider, $miscdataProvider, $instDetailModel);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'editable' => $editable,
                    'detailModel' => $detailModel,
                    'miscdataProvider' => $miscdataProvider,
                    'instDetailModel' => $instDetailModel,
        ]);
    }

    public function actionUpdateAll($id) {
        $editable = TRUE;
        $detailModel = [];
        $dataProvider = [];
        $miscdataProvider = [];
        $instDetailModel = [];
        $model = [];
        $updateData = $this->UpdateInstallation($id, $detailModel, $model, $dataProvider, $miscdataProvider, $instDetailModel);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'editable' => $editable,
                    'detailModel' => $detailModel,
                    'miscdataProvider' => $miscdataProvider,
                    'instDetailModel' => $instDetailModel,
        ]);
    }

    public function UpdateInstallation($id, &$detailModel, &$model, &$dataProvider, &$miscdataProvider, &$instDetailModel) {
        $model = $this->findModel($id);
        $model->scenario = 'portalupdate';
        $instDetailModel = new TblInstallationDetail();
        $instDetailModel->installation_code = $id;
        $detailModel = TblInstallationDetail::find()->where(['installation_code' => $id])->all();
        $miscModel = TblInstallationMisc::find()->where(['installation_code' => $id])->all();
        $org_model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($model->organisationMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $model->org_master_code;
        $data = $org_model->getOrgData($child_type, $child_code);
        $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
        $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        $model->plant_code = !empty($data['PLANT']) ? $data['PLANT'] : NULL;
        $model->mcc_code = !empty($data['MCC']) ? $data['MCC'] : NULL;
        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblInstallationHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;

            foreach ($detailModel as $detailData) {
                $historyModel = new TblInstallationDetailHistory();
                Yii::$app->operation->history($detailData, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $detailData->scenario = 'portalupdate';
                $detailData->sr_no = '';
            }
            foreach ($miscModel as $miscData) {
                $historyMisc = new TblInstallationMiscHistory();
                Yii::$app->operation->history($miscData, $historyMisc, 'UPDATE');
                $childModel[] = $historyMisc;
                $miscData->scenario = 'portalupdate';
            }
            $postData = Yii::$app->request->post()['TblInstallation'];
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
            Model::loadMultiple($miscModel, Yii::$app->request->post());
            if ($model->validate() && Model::validateMultiple($detailModel) && Model::validateMultiple($miscModel)) {
                $modelData = [];
                $model->installation_datetime = date('Y-m-d', strtotime($model->installation_datetime)) . ' ' . $model->time;
                ;
                $model->email = trim($model->email, ',');
                if (Yii::$app->request->post()['update'] == 'update_and_mail') {
                    $model->update_status = 2;
                }
                $model->update_status = ($model->update_status == 2) ? 2 : 1;
//                $model->update_status = 1;
//                $model->entry_type = empty($model->entry_type) ? 'PORTAL' : $model->entry_type;
                $modelData[] = $model;
                foreach ($detailModel as $detailData) {
                    $detailData->warranty_start_date = date('Y-m-d', strtotime($detailData->warranty_start_date));
                    $modelData[] = $detailData;
                }
                $misc_master_code = [];
                $err = '';
                foreach ($miscModel as $miscData) {
                    if (!empty($miscData->master_code)) {
                        if (!empty($misc_master_code)) {
                            if (in_array($miscData->master_code, $misc_master_code)) {
                                $err .= 'Same master code found';
                                $miscData->addError('master_code', Yii::t('app/validation', 'Misc. type must be different.'));
                            }
                        }
                    }
                    $misc_master_code[] = $miscData->master_code;
                    $modelData[] = $miscData;
                }
                if (empty($err)) {
                    $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['Installation', 'edit']);
                    if ($transaction == 'customRedirect') {
                        if (Yii::$app->request->post()['update'] == 'update_and_mail') {
                            $notificationModel = new TblAlertNotification();
                            $notificationModel->updateRecords($model->installation_code, 'EMAIL', 0, 'new_installation');
                        }
                        return TRUE;
                    }
                }
            }
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);
        $miscdataProvider = new ArrayDataProvider([
            'allModels' => $miscModel,
            'pagination' => FALSE,
        ]);
        return false;
    }

    /**
     * Deletes an existing TblInstallation model.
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
     * Finds the TblInstallation model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblInstallation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblInstallation::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionUpdateStatus($id) {
        $model = new TblInstallation();
        $model = $model->findOne($id);
        $historyModel = new TblInstallationHistory();
        Yii::$app->operation->history($model, $historyModel, 'UPDATE');
        $model->status = '2';
        $transaction = $this->generalModel->saveTransaction([$model, $historyModel], ['Installation Status', 'edit']);
        if ($transaction == 'customRedirect') {
            $record = ['status' => 'success', 'msg' => Yii::t('app', 'Installation Status successfully Updated.')];
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'Installation Status not Updated.')];
        }
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    public function actionPrintInstallation($id) {
        $controls = [];
        $controls['p_installation_id'] = $id;
        $this->printDocument($controls, '/InstallmentReport', 'InstallmentReport', 'pdf');
    }

    public function actionInstallationStatus($installation_code = '') {
        $model = new TblInstallation();
        $model->scenario = 'approve_installation';
        $model->installation_code = $installation_code;

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $modelExpData = $model->findOne($model->installation_code);
            $modelExpData->scenario = 'approve_installation';
            $historyModel = new TblInstallationHistory();
            Yii::$app->operation->history($modelExpData, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $master = [];
            $modelExpData->approval_status = $model->approval_status;
            $modelExpData->approval_remarks = $model->approval_remarks;
            if (Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') == 'Approved') {
                $this->UpdateDispatchVlcc($modelExpData, $childModel, $master);
            }
            $master[] = $modelExpData;
            $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Installation Approval', 'edit']);
            $this->redirect(Url::to(['/installation/tbl-installation/view', 'id' => $model->installation_code]));
            return;
        }
        return $this->renderAjax('installation_status', [
                    'model' => $model,
        ]);
    }

    public function actionAddProductDetail() {
        $model = new TblInstallationDetail();
        $model->scenario = 'portalupdate';
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->inst_detail_code = Yii::$app->general->getUniqueKey();
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], ['Product Detail', 'create']);
                if ($transaction == 'customRedirect') {
                    $data['status'] = 'success';
                }
            } else {
                $data['errors'] = ActiveForm::validate($model);
            }
        }
        return $data;
    }

    public function actionDeleteProductDetail($id) {
        $record = $this->DeleteInstallationProducts($id);
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    public function actionGetWarrantyPeriod() {
        $sr_no = Yii::$app->request->post('sr_no');
        $product = Yii::$app->request->post('Product_code');
        $instCode = Yii::$app->request->post('installation_code');
        $date = Yii::$app->request->post('installation_date');
        $model = new TblInstallationDetail();
        // $model->installation_code = $instCode;

        $fetchData = $model->getInstallationWarranty($product, $sr_no, $date);
        // $model->product_code = $product;
        // $model->sr_no = $sr_no;
        // $tilldata = $model->getWarrantyTill();
        if (!empty($fetchData)) {
            $data = $fetchData['days'];
            $tilldata = Yii::$app->controls->view_date($fetchData['warranty_till_date']);
            return Json::encode(['status' => 'success', 'data' => $data, 'tilldata' => $tilldata]);
        } else {
            return Json::encode(['status' => 'error']);
        }
    }

    public function UpdateDispatchVlcc($modelExpData, &$history, &$master) {
        $id = Yii::$app->general->getforeignkey($modelExpData->dispDetail, 'dispatch_vlcc_code');
        if (!empty($id) && $id != 'N/A') {
            $dispatchModel = new TblDispatchVlcc();
            $dispatchData = $dispatchModel->findOne($id);
            if (!empty($dispatchData)) {
                $historyModel = new TblDispatchVlccHistory();
                Yii::$app->operation->history($dispatchData, $historyModel, 'UPDATE');
                $history[] = $historyModel;
                $dispatchData->installation_datetime = date('Y-m-d', strtotime($modelExpData->installation_datetime));
                $dispatchData->installed_by = $modelExpData->user_code;
                $master[] = $dispatchData;
            }
        }
    }

    public function actionGetWarrantyData() {
        $sr_no = Yii::$app->request->post('sr_no');
        $product = Yii::$app->request->post('Product_code');
        $date = Yii::$app->request->post('installation_datetime');
        $model = new TblInstallationDetail();
        $fetchData = $model->getInstallationWarranty($product, $sr_no, $date);
        if (!empty($fetchData)) {
            $data = $fetchData['days'];
            $tilldata = Yii::$app->controls->view_date($fetchData['warranty_till_date']);
            return Json::encode(['status' => 'success', 'data' => $data, 'tilldata' => $tilldata]);
        } else {
            return Json::encode(['status' => 'error']);
        }
    }

    public function DeleteInstallationProducts($id, $delete_from_product_search = '') {
        $model = new TblInstallationDetail();
        $delete_model = [];
        $insert_model = [];
        $model = $model->findOne($id);
        $inst_model = $model->find()->where(['installation_code' => $model->installation_code])->count();
        $history = [];
        if (!empty($model)) {
            $historyModel = new TblInstallationDetailHistory();
            Yii::$app->operation->history($model, $historyModel, 'DELETE');
            $history[] = $historyModel;
            $delete_model[] = $model;
        }
        if (!empty($delete_from_product_search)) {
            $master_model = new TblInstallationDeletedTransaction();
            $inst_master_model = new TblInstallation();
            $inst_master_model = $inst_master_model->findOne($model->installation_code);
            $master_model->attributes = $inst_master_model->attributes;
            $master_model->attributes = $historyModel->attributes;
            $insert_model[] = $master_model;
            if ($inst_model == 1) {
                $instHistoryModel = new TblInstallationHistory();
                Yii::$app->operation->history($inst_master_model, $instHistoryModel, 'DELETE');
                $history[] = $instHistoryModel;
                $delete_model[] = $inst_master_model;
            }
        }
        if ($inst_model > 1 || !empty($delete_from_product_search)) {
            $transaction = $this->generalModel->saveDeleteTransaction($insert_model, $history, $delete_model, ['Product detail', 'delete']);
            if ($transaction == 'customRedirect') {
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Product detail deleted successfully.')];
            } else {
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'Product detail not deleted successfully.')];
            }
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'At least one machine require in installation.')];
        }
        return $record;
    }

    public function actionDeleteFindProductDetail($id) {
        $record = $this->DeleteInstallationProducts($id, 'true');
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

}
