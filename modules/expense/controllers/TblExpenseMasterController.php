<?php

namespace app\modules\expense\controllers;

use Yii;
use app\modules\expense\models\TblExpenseMaster;
use app\modules\expense\models\TblExpenseMasterHistory;
use app\modules\expense\models\TblExpenseMasterSearch;
use app\modules\expense\models\TblExpenseQuery;
use app\modules\expense\models\TblExpenseQuerySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Url;
use app\modules\expense\models\TblExpenseDetail;
use app\modules\expense\models\TblExpenseDetailHistory;
use yii\helpers\Json;
use app\modules\expense\models\TblExpenseDetailSearch;
use yii\widgets\ActiveForm;
use yii\web\Response;
use app\modules\expense\models\TblExpenseFor;
use app\modules\complaint\models\TblAttachment;
use yii\imagine\Image;
use app\modules\trip\models\TblTripRequest;
use yii\data\ArrayDataProvider;
use app\modules\trip\models\TblTripRequestHistory;
use app\modules\usermanagement\models\TblUserHirarchyLevel;
use yii\web\Session;
use app\modules\expense\models\TblUserExpenseApprovalDetail;

/**
 * TblExpenseMasterController implements the CRUD actions for TblExpenseMaster model.
 */
class TblExpenseMasterController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-expense-details', 'update-expense', 'save-attachement'];

    /**
     * Lists all TblExpenseMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $model = new TblExpenseMaster();
        $searchModel = new TblExpenseMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single TblExpenseMaster model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $dsearchModel = new \app\modules\expense\models\TblExpenseDetailSearch();
        $dsearchModel->expense_master_code = $id;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        $fsearchModel = new \app\modules\expense\models\TblExpenseForSearch();
        $fsearchModel->expense_master_code = $id;
        $fdataProvider = $fsearchModel->search(Yii::$app->request->queryParams);



        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
                    'fdataProvider' => $fdataProvider, 'fsearchModel' => $fsearchModel,
        ]);
    }

    /**
     * Creates a new TblExpenseMaster model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id = '', $ref_type = '', $ref_code = '') {
        $id = empty(Yii::$app->request->post()['TblExpenseMaster']['expense_master_code']) ? $id : Yii::$app->request->post()['TblExpenseMaster']['expense_master_code'];
        $modelTrip = new TblTripRequest();
        $modelTrip->trip_code = $ref_code;
        if (empty($id)) {
            $id = $modelTrip->getExpenseMasterCode();
        }
        if (empty($id)) {
            $model = new TblExpenseMaster();
            $data = $modelTrip->getTripDates();
            $model->from_date = $data->from_date;
            $model->to_date = $data->to_date;
        } else {
            $model = $this->findModel($id);
        }
        $detailModel = new TblExpenseDetail();
        $detailModel->scenario = 'create_detail';
        $model->scenario = 'create_expense';
        $modelSave = [];
        if (Yii::$app->request->post()) {
            $update = FALSE;
            $historyModel = new TblExpenseMasterHistory();
            Yii::$app->operation->history($model, $historyModel, UPDATE);
            $modelSave[] = $historyModel;
            $model->load(Yii::$app->request->post());
            if (empty($id)) {
                $model->expense_master_code = (string) Yii::$app->general->getUniqueKey();
                $ExpnFor = new TblExpenseFor();
                $ExpnFor->expense_for_code = (string) Yii::$app->general->getUniqueKey();
                $ExpnFor->expense_master_code = $model->expense_master_code;
                $ExpnFor->refference_type = $ref_type;
                $ExpnFor->refference_code = $ref_code;
                $modelSave[] = $ExpnFor;
            }
            $expense_detail_code = (string) Yii::$app->general->getUniqueKey();
            if (isset(Yii::$app->request->post()['TblExpenseDetail']['expense_detail_code'])) {
                $detail_code = Yii::$app->request->post()['TblExpenseDetail']['expense_detail_code'];
                if (!empty($detail_code)) {
                    $expense_detail_code = $detail_code;
                    $detailModel = TblExpenseDetail::findOne($detail_code);
                    $detailModel->scenario = 'create_detail';
                    $historyModel = new TblExpenseDetailHistory();
                    Yii::$app->operation->history($detailModel, $historyModel, UPDATE);
                    $modelSave[] = $historyModel;
                    $update = TRUE;
                }
            }
            $detailModel->load(Yii::$app->request->post());
            $detailModel->expense_detail_code = $expense_detail_code;
            $detailModel->expense_master_code = $model->expense_master_code;
            $detailModel->expense_date = ($detailModel->expense_date) ? Yii::$app->formatter->asDate($detailModel->expense_date, DATE_FORMAT) : '';
            $model->from_date = ($model->from_date) ? Yii::$app->formatter->asDate($model->from_date, DATE_FORMAT) : '';
            $model->to_date = ($model->to_date) ? Yii::$app->formatter->asDate($model->to_date, DATE_FORMAT) : '';
            $model->user_code = \Yii::$app->user->identity->user_code;
            $model->expense_datetime = date('Y-m-d H:i:s');
            $model->status = Yii::$app->general->getGeneralMasterCode('leave_status', 'Pending');
            $detailData = Yii::$app->request->post()['TblExpenseDetail'];
            if (!empty($detailData['from_date']) && !empty($detailData['to_date'])) {
                $detailModel->value1 = date('Y-m-d', strtotime($detailData['from_date'])) . ' ' . $detailData['in_time'];
                $detailModel->value2 = date('Y-m-d', strtotime($detailData['to_date'])) . ' ' . $detailData['out_time'];
            }
            if (!empty(Yii::$app->request->post('file_name'))) {
                $modelAttachment = new TblAttachment();
                $modelAttachment->scenario = 'create_expense';
                $this->setAttachment($modelAttachment, $detailModel);
                $modelSave[] = $modelAttachment;
            }

            if ($model->validate() && $detailModel->validate()) {
                $modelSave[] = $detailModel;
                $modelSave[] = $model;
                $transaction = $this->generalModel->saveTransaction($modelSave, ['Expense Detail', ($update) ? 'edit' : 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = Yii::$app->getSession()->getFlash('success')['message'];
                    $record = ['status' => 'success', 'msg' => $msg, 'expense_master_code' => $model->expense_master_code];
                } else {
                    $msg = Yii::$app->getSession()->getFlash('success')['message'];
                    $record = ['status' => 'error', 'msg' => $msg];
                }
            } else {
                $record = array_merge(ActiveForm::validate($model), ActiveForm::validate($detailModel));
            }
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        }

        $searchModel = new TblExpenseDetailSearch();
        $searchModel->expense_master_code = empty($id) ? '0' : $id;
        $dataProvider = $searchModel->search([]);
        return $this->render('create', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel, 'dataProvider' => $dataProvider,
                    'ref_type' => $ref_type, 'ref_code' => $ref_code, 'allow_other' => FALSE
        ]);
    }

    /**
     * Updates an existing TblExpenseMaster model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->expense_master_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblExpenseMaster model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteDetail() {
        if (isset($_POST['expense_detail_code'])) {

            Yii::$app->response->format = Response::FORMAT_JSON;
            $data = [];
            $data['status'] = 'error';
            $saveModel = [];
            $deleteModel = [];
            $model = new TblExpenseDetail();
            $modelData = $model->findOne($_POST['expense_detail_code']);
            $deleteModel[] = $modelData;
            $historyModel = new TblExpenseDetailHistory();
            Yii::$app->operation->history($modelData, $historyModel, DELETE);
            $saveModel[] = $historyModel;

            $transaction = $this->generalModel->saveDeleteTransaction([], $saveModel, $deleteModel, ['Expense Detail', 'delete']);
            if ($transaction == 'customRedirect') {
                $data['status'] = 'success';
                $data['message'] = Yii::t('app', 'Expense Detail deleted Successfuly');
            }
        }
        return $data;
    }

    /**
     * Finds the TblExpenseMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblExpenseMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblExpenseMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionExpenseApprove($expense_master_code = '') {
        $model = new TblExpenseQuery();
        $model->expense_master_code = $expense_master_code;
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->expense_query_code = (string) Yii::$app->general->getUniqueKey();
            $modelExp = new TblExpenseMaster();
            $modelExpData = $modelExp->findOne($model->expense_master_code);
            $historyModel = new TblExpenseMasterHistory();
            Yii::$app->operation->history($modelExpData, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $modelExpData->status = $model->status;
            $modelExpData->remarks = $model->remarks;
            $childModel[] = $modelExpData;
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Expense Approval', 'edit']);
            $this->redirect(Url::to(['/expense/tbl-expense-master/view', 'id' => $model->expense_master_code]));
            return;
        }
        $expense_detail = new TblExpenseDetail();
        $expense_detail->expense_master_code = $expense_master_code;
        $expense_detail = $expense_detail->getExpenseAmount();
        return $this->renderAjax('expense_approve', [
                    'model' => $model,
                    'expense_detail' => $expense_detail
        ]);
    }

    public function actionApprovedDetail() {
        if (Yii::$app->request->post()) {
            $ouput = '';
            $message = 'Unable to save!';
            $saveModel = [];
            $modelExp = new TblExpenseDetail();
            $id = Yii::$app->request->post('editableKey');
            $index = Yii::$app->request->post('editableIndex');
            $modelExpData = $modelExp->findOne($id);
            $historyModel = new TblExpenseDetailHistory();
            Yii::$app->operation->history($modelExpData, $historyModel, 'UPDATE');
            $saveModel[] = $historyModel;
            $data = Yii::$app->request->post('TblExpenseDetail');
            $post_att = Yii::$app->request->post('editableAttribute');
            $post_input = $data[$index][$post_att];
            $modelExpData->{$post_att} = $post_input;
            $saveModel[] = $modelExpData;
            $transaction = $this->generalModel->saveTransaction($saveModel, ['Expense Approved Detail', 'edit']);
            if ($transaction == 'customRedirect') {
                $ouput = $post_input;
                $message = '';
            }
            echo Json::encode(['output' => $ouput, 'message' => $message]);
            return;
        }
    }

    public function actionListGrid() {
        $searchModel = new TblExpenseDetailSearch();
        $searchModel->attributes = Yii::$app->request->get('TblExpenseMaster');
        $dataProvider = $searchModel->search([]);
        return $this->renderAjax('_list_grid', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    }

//    public function actionUpdateDetail() {
//        $detailModel = TblExpenseDetail::findOne($_POST['expense_detail_code']);
//        echo "<pre>";
//        print_r($detailModel);
//        echo "</pre>";
//        die;
//        $model = $this->findModel($detailModel->expense_master_code);
//        if (!empty($model)) {
//            $model->from_date = date('Y-m-d', strtotime($model->from_date));
//            $model->to_date = date('Y-m-d', strtotime($model->to_date));
//        }
//        return $this->renderAjax('_form', ['model' => $model, 'detailModel' => $detailModel, 'type' => 'edit']);
//    }
    public function actionUpdateDetail() {
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!empty($_POST)) {
            $model = new TblExpenseDetail();
            $model->expense_detail_code = $_POST['expense_detail_code'];
            $modelData = $model->findOne($model->expense_detail_code);

            if (!empty($modelData)) {
                $modelData->expense_date = !empty($modelData->expense_date) ? date('d-m-Y', strtotime($modelData->expense_date)) : NULL;

                if (Yii::$app->general->getforeignkey($modelData->expenseType, 'field_value') == 'Boarding') {
                    $modelData->value1 = !empty($modelData->value1) ? date('d-m-Y', strtotime($modelData->value1)) : NULL;
                    $modelData->value2 = !empty($modelData->value2) ? date('d-m-Y', strtotime($modelData->value2)) : NULL;
                    $in_time = !empty($modelData->value1) ? date('H:i', strtotime($modelData->in_time)) : '';
                    $out_time = !empty($modelData->value2) ? date('H:i', strtotime($modelData->out_time)) : '';
                }
                $data['status'] = 'success';
                $data['expense_detail_data'] = $modelData;
                $data['in_time'] = !empty($in_time) ? $in_time : '';
                $data['out_time'] = !empty($out_time) ? $out_time : '';
            }
        }
        return $data;
    }

    public function actionSaveAttachement() {
        $basePath = $path = Yii::$app->basePath . '/' . Yii::$app->params['import_image_path'];
        if (!is_dir($basePath)) {
            mkdir($basePath);
            chmod($basePath, 0777);
        }
        try {
            $file = \yii\web\UploadedFile::getInstanceByName('file');
            $name = 'image_' . time() . '.' . $file->extension;
            if ($file->saveAs($basePath . $name)) {
                $record = ['status' => 'success', 'msg' => $name];
            } else {
                $record = ['status' => 'error', 'msg' => 'File Not Uploaded Due to Error'];
            }
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        } catch (\Exception $e) {
            $record = ['status' => 'error', 'msg' => 'File Not Uploaded Due to Error'];
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        }
    }

    private function setAttachment(&$modelAttachment, $detailModel, $file_name = '') {
        $file_name = !empty($file_name) ? $file_name : Yii::$app->request->post('file_name');
        $modelAttachment->attachment_code = (string) Yii::$app->general->getUniqueKey();
        $file = Yii::$app->urlManager->createAbsoluteUrl('') . 'web/images/' . $file_name;
        $modelAttachment->attachment = $file;
        $modelAttachment->module_name = $detailModel->tableSchema->name;
        $modelAttachment->module_code = $detailModel->expense_detail_code;
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $modelAttachment->remarks = 'Portal';
        $modelAttachment->attachment_type = $ext;
        // save thumbnail
        $imagePath = Yii::getAlias('@webroot') . '/' . Yii::$app->params['import_image_path'];
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $thumbnail_path = $imagePath . 'thumbnail';
            $thumbnail_base_path = Yii::$app->urlManager->createAbsoluteUrl('') . Yii::$app->params['import_image_path'] . 'thumbnail';
            if (Yii::$app->general->checkDirectory($thumbnail_path)) {
                $file = Yii::getAlias('@webroot') . '/' . Yii::$app->params['import_image_path'] . $file_name;
                list($width, $height) = getimagesize($file);
                $data = Image::thumbnail($file, 60, 60)->save($thumbnail_path . '/' . $file_name, ['quality' => 100]);
                $modelAttachment->thumbnail = $thumbnail_base_path . '/' . $file_name;
            }
        }
    }

    public function actionUpdateExpenseDetail($org_master_code = '', $user_code, $from_date = '', $to_date = '', $status = '', $exp_type = '') {
        $model = new TblExpenseMaster();
        $detailModel = new TblExpenseDetail();
        $searchModel = new TblExpenseMasterSearch();
        $userHirarchyModel = new TblUserHirarchyLevel();
        $backUrl = [];
        $backUrl[] = '/misreports/default/expense-summary';
        $reportsModelArray = [];
        $reportsModelArray['org_master_code'] = $org_master_code;
        $reportsModelArray['user_code'] = $user_code;
        $reportsModelArray['from_date'] = $from_date;
        $reportsModelArray['to_date'] = $to_date;
        $reportsModelArray['status'] = $status;
        $reportsModelArray['exp_type'] = $exp_type;
        $reportsModelArray['output_type'] = 'VIEW';
        $backUrl['ReportsModel'] = $reportsModelArray;

        $userHirarchyLevel = [];
        $findLevel = $userHirarchyModel->findModel($user_code);
        $role = [];
        if (sizeof($findLevel) == 0 || $findLevel == null) {
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', 'User levels are not added')]);
            return $this->redirect($backUrl);
        }
        foreach ($findLevel as $level) {
            $role[] = $level->role_id;
        }
        $currentUserRole = array_intersect($role, Yii::$app->session['__userRoles']);
        $userHirarchyLevel['maxHirarchyLevel'] = $userHirarchyModel->findMaxLevel($user_code);
        $userHirarchyLevel['currentUserLevel'] = $userHirarchyModel->findLevel($user_code, $currentUserRole);
        $level = [];
        foreach ($userHirarchyLevel['currentUserLevel'] as $userHirarchy) {
            $level[] = $userHirarchy->level;
        }
        if (sizeof($level) == 0 || $level == null) {
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', 'You don\'t have access for this.')]);
            return $this->redirect($backUrl);
        }
        $userHirarchyLevel['mainUserLevel'] = max($level);
        $userHirarchyLevel['isLastLevel'] = 0;
        if ($userHirarchyLevel['maxHirarchyLevel'] == $userHirarchyLevel['mainUserLevel']) {
            $userHirarchyLevel['isLastLevel'] = 1;
        }
        $expenseApprovalDetail = new TblUserExpenseApprovalDetail();
        if (!empty(Yii::$app->request->get('TblExpenseMasterSearch'))) {
            $searchModel->attributes = Yii::$app->request->get('TblExpenseMasterSearch');
        } else {
            $searchModel->user_code = $user_code;
            $searchModel->f_from_date = $from_date;
            $searchModel->f_to_date = $to_date;
            $searchModel->status = $status;
        }
        $searchModel->scenario = 'update_expense_search';
        $dataProvider = $searchModel->searchDetails(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
        $sp_param = [];
        $sp_param[] = $searchModel->user_code;
        $sp_param[] = !empty($searchModel->f_from_date) ? date('Y-m-d', strtotime($searchModel->f_from_date)) : date('Y-m-d');
        $sp_param[] = !empty($searchModel->f_to_date) ? date('Y-m-d', strtotime($searchModel->f_to_date)) : date('Y-m-d');
        $sp_param[] = $searchModel->status;
        $sp_name = 'sp_portal_user_expense';
        $summarize_data = \Yii::$app->general->getSpData($sp_name, $sp_param);
        $summaryDataProvider = new ArrayDataProvider([
            'allModels' => $summarize_data,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [],
                'attributes' => [
                    'user_name',
                    'branch',
                    'total_complaint',
                    'total_installation',
                    'total_trip',
                    'other',
                    'total_advance',
                    'expense_amount',
                    'total_reviewed',
                    'total_approved',
                    'total_rejected',
                    'pending_amount'
                ],
            ],
        ]);
        $has_expense_for_data = false;
        foreach ($summarize_data as $summary) {
            if (!empty($summary['total_complaint']) || !empty($summary['total_installation']) || !empty($summary['total_trip']) || !empty($summary['other'])) {
                $has_expense_for_data = true;
                break;
            }
        }

        // var_dump($summaryDataProvider);
        // die();
        return $this->render('update_detail', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'summarize_data' => $summarize_data,
                    'summaryDataProvider' => $summaryDataProvider,
                    'backUrl' => $backUrl,
                    'userHirarchyLevel' => $userHirarchyLevel,
                    'expenseApprovalDetail' => $expenseApprovalDetail,
                    'has_expense_for_data' => $has_expense_for_data,
        ]);
    }

    public function actionUpdateExpense() {
        if (Yii::$app->request->post()) {
            $post_data = Yii::$app->request->post();
            $user_code = $post_data['user_code'];
            $level = $post_data['level'];
            // $userHirarchyModel = new TblUserHirarchyLevel();
            // $userHirarchyLevel['currentUserLevel']=$userHirarchyModel->findLevel($user_code,Yii::$app->session['__userRoles'][0]);
            if (!empty($post_data['expense_records'])) {
                $postData = $post_data['expense_records'];
                $status_code = $post_data['expense_master_status'];
                $records = [];
                parse_str($postData, $records);
                $masterData = !empty($records['expense_master']) ? $records['expense_master'] : [];
                $detailData = !empty($records['expense_detail']) ? $records['expense_detail'] : [];
                $master = [];
                $child = [];
                $errors = [];
                $master_error = [];
                $query_error = [];
                $status = Yii::$app->general->getGeneralMasterName($status_code);
                if (!empty($masterData)) {
                    foreach ($masterData as $master_record) {
                        $model = new TblExpenseMaster();
                        $model->setAttributes($master_record);
                        $modelData = $model->findOne($model->expense_master_code);
                        if (!empty($modelData)) {
                            $historyModel = new TblExpenseMasterHistory();
                            Yii::$app->operation->history($modelData, $historyModel, UPDATE);
                            $child[] = $historyModel;
                            $model = $modelData;
                            $model->setAttributes($master_record);
                            $model->status = $status_code;
                            if ($model->validate()) {
                                $master[] = $model;
                            } else {
                                $master_error[$model->expense_master_code] = $model->getErrors();
                            }
                        }
                        $qryModel = new TblExpenseQuery();
                        $qryModel->expense_master_code = $model->expense_master_code;
                        $qryModel->expense_query_code = (string) Yii::$app->general->getUniqueKey();
                        $qryModel->setAttributes($master_record);
                        $qryModel->status = $status_code;
                        if ($qryModel->validate()) {
                            $master[] = $qryModel;
                        } else {
                            $query_error[$qryModel->expense_query_code] = $qryModel->getErrors();
                        }
                    }
                }
                $error = false;
                if (!empty($master_error) || !empty($query_error)) {
                    $error = true;
                }
                $errors['master_model_error'] = $master_error;
                $errors['query_model_error'] = $query_error;
                $detail_error = [];
                if (!empty($detailData)) {
                    foreach ($detailData as $detailRecord) {
                        $detailModel = new TblExpenseDetail();
                        $detailModel->setAttributes($detailRecord);
                        $detailModelData = $detailModel->findOne($detailModel->expense_detail_code);
                        if (!empty($detailModelData)) {
                            $historyModel = new TblExpenseDetailHistory();
                            Yii::$app->operation->history($detailModelData, $historyModel, UPDATE);
                            $child[] = $historyModel;
                            $detailModel = $detailModelData;
                            $detailModel->setAttributes($detailRecord);
                            $detailModel->update_amount = false;
                            if (strtolower($status) != 'rejected') {
                                if (Yii::$app->general->getforeignkey($detailModel->expenseFor, 'refference_type') == 'TRIP' && strtolower($status) == 'approved') {
                                    $tripModel = new TblTripRequest();
                                    $tripCode = Yii::$app->general->getforeignkey($detailModel->expenseFor, 'refference_code');
                                    $tripTrModel = $tripModel->findOne($tripCode);
                                    if (!empty($tripTrModel)) {
                                        $historyModel = new TblTripRequestHistory();
                                        Yii::$app->operation->history($tripTrModel, $historyModel, UPDATE);
                                        $child[] = $historyModel;
                                        $tripTrModel->status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Closed');
                                        $master[] = $tripTrModel;
                                    }
                                }
                                $detailModel->scenario = strtolower($status) . 'updateStatus';

                                if (is_array($detailRecord)) {
                                    if (isset($detailRecord['reviewed_amount']) && isset($detailRecord['reviewed_remarks'])) {
                                        $amount = $detailRecord['reviewed_amount'];
                                        $remarks = $detailRecord['reviewed_remarks'];
                                    }
                                    if (isset($detailRecord['approved_amount']) && isset($detailRecord['approved_remarks'])) {
                                        $amount = $detailRecord['approved_amount'];
                                        $remarks = $detailRecord['approved_remarks'];
                                    }
                                    $expenseApprovalDetail = new TblUserExpenseApprovalDetail();
                                    $expenseApprovalDetail->setAttributes($detailRecord);
                                    $expenseApprovalDetail->user_code = $user_code;
                                    $expenseApprovalDetail->level = $level;
                                    $expenseApprovalDetail->expense_detail_code = $detailRecord['expense_detail_code'];
                                    $expenseApprovalDetail->reviewed_date = date('Y-m-d H:i:s');
                                    $expenseApprovalDetail->reviewed_amount = $amount;
                                    $expenseApprovalDetail->reviewed_remarks = $remarks;
                                    $expenseApprovalDetail->reviewed_by = Yii::$app->session['UserCode'];
                                    $child[] = $expenseApprovalDetail;
                                }
                            }
                            if ($detailModel->validate()) {
                                $detailModel->setAttributes($detailRecord);
                                if (strtolower($status) == 'rejected') {
                                    $detailModel->approved_amount = 0;
                                    $detailModel->reviewed_amount = 0;
                                }
                                if (strtolower($status) == 'approved') {
                                    $detailModel->approved_date = date('Y-m-d H:i:s');
                                } else if (strtolower($status) == 'reviewed') {
                                    $detailModel->reviewed_date = date('Y-m-d H:i:s');
                                }
//                                $detailModel->approved_amount = $status == 'Reviewed' ? $detailModel->reviewed_amount : $detailModel->approved_amount;
                                $master[] = $detailModel;

                                if (!empty($detailRecord['file_name'])) {
                                    $modelAttachment = new TblAttachment();
                                    $modelAttachment->scenario = 'create_expense';
                                    $this->setAttachment($modelAttachment, $detailModel, $detailRecord['file_name']);
                                    $master[] = $modelAttachment;
                                }
                            } else {
                                $detail_error[$detailModel->expense_detail_code] = $detailModel->getErrors();
                            }
                        }
                    }
                }
                if (!empty($detail_error)) {
                    $error = true;
                }
                $errors['detail_model_error'] = $detail_error;
                Yii::$app->response->format = Response::FORMAT_JSON;
                $msg = '';
                if (!$error) {
                    $transaction = $this->generalModel->saveTransaction($master, [], $child, ['Expense', 'edit']);
//                if ($transaction == 'customRedirect') {
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    return ['status' => 'success', 'message' => $msg, 'expense_master_code' => $model->expense_master_code];
                } else {
                    return ['status' => 'error', 'message' => $msg, 'error' => $errors, 'expense_master_code' => $model->expense_master_code];
                }
//                }
            }
        }
    }

    public function actionGetExpenseDetails() {
        $postData = Yii::$app->request->post();
        $selectRecords = [];
        if (!empty($postData['expense_detail_view_record'])) {
            $selectRecords = $postData['expense_detail_view_record'];
        }
//        $selectRecords[] = '00012019050719120242';
        $expense_code = implode(',', $selectRecords);
        $sp_param = [];
        $sp_param[] = !empty($expense_code) ? "," . $expense_code . "," : '';
        $sp_name = 'sp_portal_expense_for_detail';
        $expense_detail_data = \Yii::$app->general->getSpData($sp_name, $sp_param);
        $result = Yii::t('app', 'No Data Available.');
        $expenseDetailDataProvider = [];
        if (!empty($expense_detail_data)) {
            $result = $expense_detail_data;
            $attr = '';
            foreach ($expense_detail_data[0] as $att => $value) {
                $attr .= "'" . $att . "',";
            }
            $expenseDetailDataProvider = new ArrayDataProvider([
                'allModels' => $expense_detail_data,
                'pagination' => false,
                'sort' => [
                    'defaultOrder' => [],
                    'attributes' => [
                        $attr
                    ],
                ],
            ]);
        }
        $searchModel = new TblExpenseMasterSearch();
        return $this->renderAjax('expense_for_details', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $expenseDetailDataProvider,
                    'result' => $result
        ]);
    }

    public function actionApproveExpense() {
        
    }

    public function actionReviewExpense() {
        
    }

    public function actionUpdateExpenseKm() {
        if (Yii::$app->request->post()) {
            $post_data = Yii::$app->request->post();
            if (!empty($post_data['expense_detail_code'])) {
                $actual_km = $post_data['actual_km'];
                $model = new TblExpenseDetail();
                $modelData = $model->findOne($post_data['expense_detail_code']);
                $master = [];
                $child = [];
                $error = [];
                $detail_error = [];
                if (!empty($modelData)) {
                    $historyModel = new TblExpenseDetailHistory();
                    Yii::$app->operation->history($modelData, $historyModel, UPDATE);
                    $child[] = $historyModel;
                    $model = $modelData;
                    $model->actual_km = $actual_km;
                    if ($model->validate()) {
                        $master[] = $model;
                    } else {
                        $detail_error[$model->expense_detail_code] = $model->getErrors();
                    }
                }
                if (!empty($detail_error)) {
                    $error = true;
                }
                $errors['detail_model_error'] = $detail_error;
                Yii::$app->response->format = Response::FORMAT_JSON;
                $msg = '';
                if (!$error) {
                    $transaction = $this->generalModel->saveTransaction($master, [], $child, ['Expense', 'edit']);
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    return ['status' => 'success', 'message' => $msg, 'expense_master_code' => $model->expense_master_code];
                } else {
                    return ['status' => 'error', 'message' => $msg, 'error' => $errors, 'expense_master_code' => $model->expense_master_code];
                }
            }
        }
    }

    public function actionCreatePortal($id = '', $ref_type = 'OTHER', $ref_code = '99999') {
        $id = empty(Yii::$app->request->post()['TblExpenseMaster']['expense_master_code']) ? $id : Yii::$app->request->post()['TblExpenseMaster']['expense_master_code'];
        if (empty($id)) {
            $model = new TblExpenseMaster();
        } else {
            $model = $this->findModel($id);
        }
        $detailModel = new TblExpenseDetail();
        $detailModel->scenario = 'create_detail';
        $model->scenario = 'create_expense';
        $modelSave = [];
        if (Yii::$app->request->post()) {
            $update = FALSE;
            $historyModel = new TblExpenseMasterHistory();
            Yii::$app->operation->history($model, $historyModel, UPDATE);
            $modelSave[] = $historyModel;
            $model->load(Yii::$app->request->post());
            if (empty($id)) {
                $model->expense_master_code = (string) Yii::$app->general->getUniqueKey();
                $ExpnFor = new TblExpenseFor();
                $ExpnFor->expense_for_code = (string) Yii::$app->general->getUniqueKey();
                $ExpnFor->expense_master_code = $model->expense_master_code;
                $ExpnFor->refference_type = $ref_type;
                $ExpnFor->refference_code = $ref_code;
                $modelSave[] = $ExpnFor;
            }
            $expense_detail_code = (string) Yii::$app->general->getUniqueKey();
            if (isset(Yii::$app->request->post()['TblExpenseDetail']['expense_detail_code'])) {
                $detail_code = Yii::$app->request->post()['TblExpenseDetail']['expense_detail_code'];
                if (!empty($detail_code)) {
                    $expense_detail_code = $detail_code;
                    $detailModel = TblExpenseDetail::findOne($detail_code);
                    $detailModel->scenario = 'create_detail';
                    $historyModel = new TblExpenseDetailHistory();
                    Yii::$app->operation->history($detailModel, $historyModel, UPDATE);
                    $modelSave[] = $historyModel;
                    $update = TRUE;
                }
            }
            $detailModel->load(Yii::$app->request->post());
            $detailModel->expense_detail_code = $expense_detail_code;
            $detailModel->expense_master_code = $model->expense_master_code;
            $detailModel->expense_date = ($detailModel->expense_date) ? Yii::$app->formatter->asDate($detailModel->expense_date, DATE_FORMAT) : '';
            $model->from_date = ($model->from_date) ? Yii::$app->formatter->asDate($model->from_date, DATE_FORMAT) : '';
            $model->to_date = ($model->to_date) ? Yii::$app->formatter->asDate($model->to_date, DATE_FORMAT) : '';
            //$model->user_code = \Yii::$app->user->identity->user_code;
            $model->expense_datetime = date('Y-m-d H:i:s');
            $model->status = Yii::$app->general->getGeneralMasterCode('leave_status', 'Pending');
            $model->entry_type = 'PORTAL';
            $detailData = Yii::$app->request->post()['TblExpenseDetail'];
            if (!empty($detailData['from_date']) && !empty($detailData['to_date'])) {
                $detailModel->value1 = date('Y-m-d', strtotime($detailData['from_date'])) . ' ' . $detailData['in_time'];
                $detailModel->value2 = date('Y-m-d', strtotime($detailData['to_date'])) . ' ' . $detailData['out_time'];
            }
            if (!empty(Yii::$app->request->post('file_name'))) {
                $modelAttachment = new TblAttachment();
                $modelAttachment->scenario = 'create_expense';
                $this->setAttachment($modelAttachment, $detailModel);
                $modelSave[] = $modelAttachment;
            }

            if ($model->validate() && $detailModel->validate()) {
                $modelSave[] = $detailModel;
                $modelSave[] = $model;
                $transaction = $this->generalModel->saveTransaction($modelSave, ['Expense Detail', ($update) ? 'edit' : 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = Yii::$app->getSession()->getFlash('success')['message'];
                    $record = ['status' => 'success', 'msg' => $msg, 'expense_master_code' => $model->expense_master_code];
                } else {
                    $msg = Yii::$app->getSession()->getFlash('success')['message'];
                    $record = ['status' => 'error', 'msg' => $msg];
                }
            } else {
                $record = array_merge(ActiveForm::validate($model), ActiveForm::validate($detailModel));
            }
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        }

        $searchModel = new TblExpenseDetailSearch();
        $searchModel->expense_master_code = empty($id) ? '0' : $id;
        $dataProvider = $searchModel->search([]);
        $model->org_master_code = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'org_master_code');
        return $this->render('create', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel, 'dataProvider' => $dataProvider,
                    'ref_type' => $ref_type, 'ref_code' => $ref_code, 'allow_other' => TRUE
        ]);
    }

}
