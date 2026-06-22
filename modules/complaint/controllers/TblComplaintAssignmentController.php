<?php

namespace app\modules\complaint\controllers;

use Yii;
use app\modules\complaint\models\TblComplaintAssignment;
use app\modules\complaint\models\TblComplaintAssignmentSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\complaint\models\TblComplaint;
use app\modules\complaint\models\TblComplaintDetail;
use yii\helpers\Url;
use app\modules\complaint\models\TblComplaintSearch;
use app\modules\complaint\models\TblComplaintActivity;
use app\modules\complaint\models\TblComplaintDetailHistory;

/**
 * TblComplaintAssignmentController implements the CRUD actions for TblComplaintAssignment model.
 */
class TblComplaintAssignmentController extends \app\controllers\ChildController {

    /**
     * Lists all TblComplaintAssignment models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblComplaintAssignmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblComplaintAssignment model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TblComplaintAssignment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblComplaintAssignment();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->complaint_assignmnet_code]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblComplaintAssignment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->complaint_assignmnet_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblComplaintAssignment model.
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
     * Finds the TblComplaintAssignment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblComplaintAssignment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblComplaintAssignment::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionAssignComplaint($complaint_code = '') {
        $model = new TblComplaintAssignment();
        $searchModel = new TblComplaintSearch();
        $searchModel->complaint_code = $complaint_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $comp_detail_model = new TblComplaintDetail();
        $comp_detail_model->complaint_code = $complaint_code;
        $comp_detail_data = $comp_detail_model->getComplaintDetailData();
        $activity_model = new TblComplaintAssignment();
        $activity_model->scenario = 'asssignComplaint';
        $activity_model->complaint_code = $complaint_code;

        if (Yii::$app->request->post() && $model->load(Yii::$app->request->post())) {
            $complaint_detail_codes = $model->complaint_detail_code;
            $data = $model->attributes;
            $master = [];
            $auto_inc = 1;
            $child_model = [];
            foreach ($complaint_detail_codes as $complaint_detail_code) {
                if ($complaint_detail_code != 0) {
                    $assign_model = new TblComplaintAssignment();
                    $assign_model->setAttributes($data);
                    $assign_model->complaint_assignmnet_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                    $assign_model->complaint_detail_code = $complaint_detail_code;
                    $assign_model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Processing');
                    $assign_model->time = $model->time;
                    $assign_model->status_datetime = date('Y-m-d', strtotime($assign_model->status_datetime)) . ' ' . $model->time;
                    $master[] = $assign_model;
                    $reassign = false;

                    $comp_detail_model = new TblComplaintDetail();
                    $comp_detail_model->complaint_detail_code = $complaint_detail_code;
                    $comp_detail_data = $comp_detail_model->findOne($complaint_detail_code);
                    $reassign = empty($comp_detail_data->user_code) ? false : true;
                    $historyModel = new TblComplaintDetailHistory();
                    Yii::$app->operation->history($comp_detail_data, $historyModel, 'UPDATE');
                    $child_model[] = $historyModel;
                    $comp_detail_data->old_user_code = $comp_detail_data->user_code;
                    $comp_detail_data->user_code = $assign_model->user_code;
                    $comp_detail_data->status_datetime = $assign_model->status_datetime;
                    $comp_detail_data->complaint_status = $assign_model->complaint_status;
                    $master[] = $comp_detail_data;

                    $activity_model = new TblComplaintActivity();
                    $activity_model->complaint_activity_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                    $activity_model->complaint_code = $assign_model->complaint_code;
                    $activity_model->complaint_detail_code = $assign_model->complaint_detail_code;
                    $activity_model->remarks = $assign_model->remarks;
                    $activity_model->user_code = $assign_model->user_code;
                    $activity_model->activity_type = 'Complaint Assign';
                    $activity_model->entry_type = 'PORTAL';
                    if ($reassign) {
                        $activity_model->activity_type = 'Complaint Re-assign';
                    }
                    $master[] = $activity_model;
                    $auto_inc++;
                }
            }
            if ($auto_inc > 1) {
                $comp_model = new TblComplaint();
                $comp_model->complaint_code = $model->complaint_code;
                $comp_data = $comp_model->getComplaint();
                if (!empty($comp_data)) {
                    $comp_data->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Processing');
                    $child_model[] = $comp_data;
                }
            }

            $transaction = $this->generalModel->saveTransaction($master, [], $child_model, ['Complaint Assignment', 'create']);
            $this->redirect(Yii::$app->request->referrer);
            return;
        }

        return $this->renderAjax('assign_complaint', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'activity_model' => $activity_model,
                    'comp_detail_data' => $comp_detail_data
        ]);
    }

}
