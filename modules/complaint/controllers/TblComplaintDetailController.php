<?php

namespace app\modules\complaint\controllers;

use Yii;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\complaint\models\TblComplaintDetailSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\complaint\models\TblComplaintActivity;
use app\modules\complaint\models\TblComplaintActivitySearch;
use app\modules\complaint\models\TblComplaintTransactionSearch;
use app\modules\complaint\models\TblComplaintAssignmentSearch;
use app\modules\complaint\models\TblComplaint;
use yii\helpers\Json;
use yii\web\Response;

/**
 * TblComplaintDetailController implements the CRUD actions for TblComplaintDetail model.
 */
class TblComplaintDetailController extends \app\controllers\ChildController {

    public $freeAccessActions = ['product-srno-list'];

    /**
     * Lists all TblComplaintDetail models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblComplaintDetailSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblComplaintDetail model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $model = new TblComplaint();
        $model = $model->findOne($id);
        $searchModel = new TblComplaintDetailSearch();
        $searchModel->complaint_code = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new TblComplaintDetail model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblComplaintDetail();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->complaint_detail_code]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblComplaintDetail model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->complaint_detail_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblComplaintDetail model.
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
     * Finds the TblComplaintDetail model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblComplaintDetail the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblComplaintDetail::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionExpandComplaintDetail($complaint_code, $complaint_detail_code) {
        $activitySearchModel = new TblComplaintActivitySearch();
        $activitySearchModel->complaint_code = $complaint_code;
        $activitySearchModel->complaint_detail_code = $complaint_detail_code;
        $activityDataProvider = $activitySearchModel->search(Yii::$app->request->queryParams);

        $assignmentSearchModel = new TblComplaintAssignmentSearch();
        $assignmentSearchModel->complaint_code = $complaint_code;
        $assignmentSearchModel->complaint_detail_code = $complaint_detail_code;
        $assignmentDataProvider = $assignmentSearchModel->search(Yii::$app->request->queryParams);

        $transactionSearchModel = new TblComplaintTransactionSearch();
        $transactionSearchModel->complaint_code = $complaint_code;
        $transactionSearchModel->complaint_detail_code = $complaint_detail_code;
        $transactionDataProvider = $transactionSearchModel->search(Yii::$app->request->queryParams);

        return $this->render('_expand_details', [
                    'complaint_code' => $complaint_code, 'complaint_detail_code' => $complaint_detail_code,
                    'activitySearchModel' => $activitySearchModel, 'activityDataProvider' => $activityDataProvider,
                    'assignmentSearchModel' => $assignmentSearchModel, 'assignmentDataProvider' => $assignmentDataProvider,
                    'transactionSearchModel' => $transactionSearchModel, 'transactionDataProvider' => $transactionDataProvider,
        ]);
    }

    public function actionApproveStatus($id) {
        $model = new TblComplaintDetail();
        $model = $model->findOne($id);
        $model->is_approved = '1';
        $transaction = $this->generalModel->saveTransaction([$model], ['Approved', 'edit']);
        if ($transaction == 'customRedirect') {
            $record = ['status' => 'success', 'msg' => Yii::t('app', 'Complaint Approved successfully Updated.')];
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'Complaint Not Approved not Updated.')];
        }
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    public function actionProductSrnoList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $model = new TblComplaintDetail();
                $list = $model->getMachineSrNo($value[0]);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
