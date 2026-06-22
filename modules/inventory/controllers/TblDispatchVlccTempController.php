<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblDispatchVlccTemp;
use app\modules\inventory\models\TblDispatchVlccTempSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\data\ArrayDataProvider;
use app\modules\inventory\models\TblDispatchDetailVlccTemp;
use yii\web\Response;
use yii\helpers\Json;
use yii\widgets\ActiveForm;
use yii\base\Model;
use app\modules\inventory\models\TblDispatchVlcc;
use app\modules\inventory\models\TblDispatchDetailVlcc;
use app\modules\sms\models\TblAlertNotification;
use app\modules\sms\models\TblAlertTemplate;
use app\modules\sms\models\TblApiMaster;
use app\modules\inventory\models\TblDispatchVlccTempHistory;
use app\modules\inventory\models\TblDispatchDetailVlccTempHistory;
use app\modules\complaint\models\TblAttachment;

/**
 * TblDispatchVlccTempController implements the CRUD actions for TblDispatchVlccTemp model.
 */
class TblDispatchVlccTempController extends \app\controllers\ChildController {

    /**
     * Lists all TblDispatchVlccTemp models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblDispatchVlccTempSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblDispatchVlccTemp model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {

        $dsearchModel = new TblDispatchVlccTempSearch();
        $dsearchModel->dispatch_vlcc_code_temp = $id;
        $ddataProvider = $dsearchModel->detailsearch(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Creates a new TblDispatchVlccTemp model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblDispatchVlccTemp();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->dispatch_vlcc_code_temp]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblDispatchVlccTemp model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);
        $model->scenario = 'portalupdate';
        $dispdetailModel = new TblDispatchDetailVlccTemp();
        $dispdetailModel->dispatch_vlcc_code_temp = $id;
        $detailModel = TblDispatchDetailVlccTemp::find()->where(['dispatch_vlcc_code_temp' => $id])->all();
        $dataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);
        if (Yii::$app->request->post()) {
            $message = '';
            $historySave = [];
            $historyModel = new TblDispatchVlccTempHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $historySave[] = $historyModel;
            foreach ($detailModel as $detailData) {
                $historyModel = new TblDispatchDetailVlccTempHistory();
                Yii::$app->operation->history($detailData, $historyModel, 'UPDATE');
                $historySave[] = $historyModel;
                $detailData->scenario = 'portalupdate';
                $detailData->machine_sr_no = '';
            }
            $model->load(Yii::$app->request->post());
            $postData = Yii::$app->request->post()['TblDispatchVlccTemp'];
            $model->mcc_code = !empty($postData['mcc_code']) ? $postData['mcc_code'] : NULL;
            $model->plant_code = !empty($postData['plant_code']) ? $postData['plant_code'] : NULL;
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }
            $model->state_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') : NULL;
            $model->district_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') : NULL;

            Model::loadMultiple($detailModel, Yii::$app->request->post());
            $auto_inc = 0;
            if ($model->validate() && Model::validateMultiple($detailModel)) {
                $saveModel = [];
                $model->dispatch_datetime = !empty($model->dispatch_datetime) ? date('Y-m-d', strtotime($model->dispatch_datetime)) : $model->dispatch_datetime;
                if (isset(Yii::$app->request->post()['reject']) == 'reject') {
                    $model->status = 2;
                    foreach ($detailModel as $detailData) {
                        $saveModel[] = $detailData;
                    }
                } else {
                    if (count($detailModel) <= 0) {
                        Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                            'message' => Yii::t('app', 'Please add atleast one machine.')]);

                        return $this->render('update', [
                                    'model' => $model,
                                    'dataProvider' => $dataProvider,
                                    'dispdetailModel' => $dispdetailModel,
                        ]);
                    }
                    $model->status = 1;
                    $dispVlccModel = new TblDispatchVlcc();
                    $dispVlccModel->setAttributes($model->attributes);
                    $dispVlccModel->dispatch_vlcc_code = (string) Yii::$app->general->getUniqueKey();
                    $saveModel[] = $dispVlccModel;
                    $i = 0;
                    foreach ($detailModel as $detailData) {
                        $saveModel[] = $detailData;
                        $detail_model = new TblDispatchDetailVlcc();
                        $detail_model->setAttributes($detailData->attributes);
                        $detail_model->dispatch_vlcc_code = $dispVlccModel->dispatch_vlcc_code;
                        $detail_model->dispatch_detail_vlcc_code = Yii::$app->general->getUniqueKey($i);
                        $saveModel[] = $detail_model;
                        $attachModel = new TblAttachment();
                        $attachModel->module_name = 'tbl_dispatch_detail_vlcc_temp';
                        $attachModel->module_code = $detailData->dispatch_detail_vlcc_code_temp;
                        $attachModelData = $attachModel->getRecord();
                        if (!empty($attachModelData)) {
                            $modelAttachment = new TblAttachment();
                            $modelAttachment->scenario = 'register';
                            $modelAttachment->attachment_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                            $modelAttachment->attachment = $attachModelData->attachment;
                            $modelAttachment->module_name = $detail_model->tableSchema->name;
                            $modelAttachment->module_code = $detail_model->dispatch_detail_vlcc_code;
                            $modelAttachment->remarks = 'CUSTOMERAPP';
                            $modelAttachment->attachment_type = $attachModelData->attachment_type;
                            $modelAttachment->thumbnail = $attachModelData->thumbnail;
                            $auto_inc++;
                            $saveModel[] = $modelAttachment;
                        }
                        $i++;
                    }
                    $templateModel = new TblAlertTemplate();
                    $templateData = $templateModel->getMessage('SMS', 'app_register');
                    $apiMasterModel = new TblApiMaster;
                    $apiMasterModel->receiver_type = 'SMS';
                    $masterData = $apiMasterModel->getAPI();
                    $alertModel = new TblAlertNotification();
                    $alertModel->receiver_detail = $model->contact_person_no;
                    $alertModel->receiver_type = 'SMS';
                    $alertModel->message = str_replace('{contact_person_no}', $model->contact_person_no, $templateData->message);
                    $alertModel->send_status = '0';
                    $alertModel->content_id = $masterData->api_master_id;
                    $alertModel->refecence_code = $id;
                    $alertModel->module_type = 'app_register';
                    $alertModel->entry_datetime = date('Y-m-d H:i:s');
                    $alertModel->parent_code = $id;
                    $alertModel->template_id = $templateData->header_info;
                    $alertModel->activity_type = 'App Register';
                    $saveModel[] = $alertModel;
                }
                foreach ($saveModel as $m) {
                    if (!$m->validate()) {
                        $array = $m->getErrors();
                        foreach ($array as $key => $value) {
                            $message .= $array[$key][0] . '</br>';
                        }
                    }
                }
                if (empty($message)) {
                    $saveModel[] = $model;
                    $transaction = $this->generalModel->saveTransaction($saveModel, [], $historySave, ['Registration', 'edit']);
                    if ($transaction == 'customRedirect') {
                        return $this->redirect(['index']);
                    }
                } else {
                    Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                        'message' => Yii::t('app', $message)]);
                }
            }
        }

        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'dispdetailModel' => $dispdetailModel,
        ]);
    }

    /**
     * Deletes an existing TblDispatchVlccTemp model.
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
     * Finds the TblDispatchVlccTemp model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblDispatchVlccTemp the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblDispatchVlccTemp::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionDeleteProductDetail($id) {
        $model = new TblDispatchDetailVlccTemp();
        $model = $model->findOne($id);
        $history = [];
        if (!empty($model)) {
            $historyModel = new TblDispatchDetailVlccTempHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $history[] = $historyModel;
        }
        $transaction = $this->generalModel->saveDeleteTransaction([], $history, [$model], ['Machine detail', 'delete']);
        if ($transaction == 'customRedirect') {
            $record = ['status' => 'success', 'msg' => Yii::t('app', 'Product detail deleted successfully.')];
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'Product detail not deleted successfully.')];
        }
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    public function actionAddProductDetail() {
        $model = new TblDispatchDetailVlccTemp();
        $model->scenario = 'portalupdate';
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->dispatch_detail_vlcc_code_temp = Yii::$app->general->getUniqueKey();
            $model->machine_sr_no = trim(strtoupper($model->machine_sr_no));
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

}
