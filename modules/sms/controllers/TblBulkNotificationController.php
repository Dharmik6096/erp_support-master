<?php

namespace app\modules\sms\controllers;

use Yii;
use app\modules\sms\models\TblBulkNotification;
use app\modules\sms\models\TblBulkNotificationSearch;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\sms\models\TblBulkNotificationHistory;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\web\Response;
use yii\helpers\Json;

/**
 * TblBulkNotificationController implements the CRUD actions for TblBulkNotification model.
 */
class TblBulkNotificationController extends \app\controllers\ChildController {

    /**
     * Lists all TblBulkNotification models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblBulkNotificationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblBulkNotification model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TblBulkNotification model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblBulkNotification();
        if ($model->load(Yii::$app->request->post())) {
            $this->setModel($model);
            $transaction = $this->generalModel->saveTransaction([$model], ['Bulk Notification', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblBulkNotification model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);
        if (Yii::$app->request->post()) {
            $historyModel = new TblBulkNotificationHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $model->load(Yii::$app->request->post());
            $this->setModel($model);
            $transaction = $this->generalModel->saveTransaction([$model, $historyModel], ['Bulk Notification', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        if (($model->app_type == 1 && $model->user_type == 'OTHER') || $model->app_type == 2) {
            $org_model = new TblOrganisationMaster();
            $child_type = Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value');
            $child_code = $model->org_master_code;
            $data = $org_model->getOrgData($child_type, $child_code);
            $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
            $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        }
        if (($model->app_type == 1 && $model->user_type != 'OTHER')) {
            $model->branch_code = $model->org_master_code;
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblBulkNotification model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete() {
        $model = $this->findModel(Yii::$app->request->post('id'));
        $historyModel = new TblBulkNotificationHistory();
        Yii::$app->operation->history($model, $historyModel, 'DELETE');
        $record = $this->generalModel->deleteTransaction([$model, $historyModel]);
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    /**
     * Finds the TblBulkNotification model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblBulkNotification the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblBulkNotification::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function setModel(&$model) {
        if (($model->app_type == 1 && $model->user_type == 'OTHER') || $model->app_type == 2) {
            if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            } else if (!empty($model->company_code)) {
                $model->org_master_code = $model->company_code;
            }
            $model->department_code = NULL;
            $model->branch_code = NULL;
            $model->user_type = $model->app_type == 1 ? $model->user_type : NULL;
            $model->user_code = $model->app_type == 1 ? $model->user_code : NULL;
        } else if ($model->app_type == 1 && $model->user_type != 'OTHER') {
            if (!empty($model->branch_code)) {
                $model->org_master_code = $model->branch_code;
            } else if (!empty($model->eipl_code)) {
                $model->org_master_code = $model->eipl_code;
            }
            $model->project_code = NULL;
        }
        $model->receiver_type = 'APP_NOTIFICATION';
        $model->content_id = Yii::$app->general->getforeignkey($model->apiMaster, 'api_master_id');
        $model->wef_date = !empty($model->wef_date) ? date('Y-m-d', strtotime($model->wef_date)) : '';
        $model->entry_datetime = date('Y-m-d H:i:s');
    }

}
