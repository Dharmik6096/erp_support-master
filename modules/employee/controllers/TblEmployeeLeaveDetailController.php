<?php

namespace app\modules\employee\controllers;

use Yii;
use app\modules\employee\models\TblEmployeeLeaveDetail;
use app\modules\employee\models\TblEmployeeLeaveDetailSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\employee\models\TblEmployeeLeaveDetailHistory;
use yii\helpers\Url;

/**
 * TblEmployeeLeaveDetailController implements the CRUD actions for TblEmployeeLeaveDetail model.
 */
class TblEmployeeLeaveDetailController extends \app\controllers\ChildController {

    /**
     * Lists all TblEmployeeLeaveDetail models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblEmployeeLeaveDetailSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblEmployeeLeaveDetail model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($employee_code) {
        $dsearchModel = new TblEmployeeLeaveDetailSearch();
        $dsearchModel->employee_code = $employee_code;
        $ddataProvider = $dsearchModel->employeeleavesearch(Yii::$app->request->queryParams);

        return $this->renderAjax('view', [
                    'ddataProvider' => $ddataProvider,
                    'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Creates a new TblEmployeeLeaveDetail model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblEmployeeLeaveDetail();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->leave_detail_code]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblEmployeeLeaveDetail model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->leave_detail_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblEmployeeLeaveDetail model.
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
     * Finds the TblEmployeeLeaveDetail model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblEmployeeLeaveDetail the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblEmployeeLeaveDetail::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionUpdateLeaveStatus($leave_detail_code = '') {
        $model = new TblEmployeeLeaveDetail();
        $model->scenario = 'updateStatus';
        $model->leave_detail_code = $leave_detail_code;
        $searchModel = new TblEmployeeLeaveDetailSearch();
        $searchModel->leave_detail_code = $leave_detail_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $master = [];
            $model = $model->findOne($model->leave_detail_code);
            $childModel = [];
            $historyModel = new TblEmployeeLeaveDetailHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $model->load(Yii::$app->request->post());
            $model->scenario = 'LeaveApproval';
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Employee Leave Detail', 'edit']);
            $this->redirect(Url::to(['/employee/tbl-employee-leave-detail/index']));
            return;
        }

        return $this->renderAjax('update_leave_status', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

}
