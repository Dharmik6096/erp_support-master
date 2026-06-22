<?php

namespace app\modules\general\controllers;

use app\modules\employee\models\TblEmployeeMaster;
use app\modules\employee\models\TblEmployeeMasterHistory;
use app\modules\usermanagement\models\User;
use app\modules\usermanagement\models\UserHistory;
use Yii;
use app\modules\webservice\models\TblAppActivation;
use app\modules\webservice\models\TblAppActivationSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\webservice\models\TblAppActivationHistory;

/**
 * TblAppActivationController implements the CRUD actions for TblAppActivation model.
 */
class TblAppActivationController extends \app\controllers\ChildController {

    public $freeAccessActions = ['update-activation'];

    /**
     * {@inheritdoc}
     */

    /**
     * Lists all TblAppActivation models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblAppActivationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblAppActivation model.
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
     * Creates a new TblAppActivation model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblAppActivation();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->activation_id]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblAppActivation model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->activation_id]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblAppActivation model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TblAppActivation model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblAppActivation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblAppActivation::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionUpdateActivation() {
        $model = $this->findModel($_POST['id']);
        $detailHistory = new TblAppActivationHistory();
        Yii::$app->operation->history($model, $detailHistory, 'UPDATE');
        $model->is_active = 0;
        $this->generalModel->saveTransaction([$model, $detailHistory], ['App Acivation', 'edit']);

        return $this->redirect(['index']);
    }

    public function actionBlockUnblock() {
        $model = $this->findModel($_POST['id']);
        $detailHistory = new TblAppActivationHistory();
        Yii::$app->operation->history($model, $detailHistory, 'UPDATE');
        if ($model->is_block == 1) {
            $model->is_block = 0;
        } else {
            $model->is_block = 1;
        }
        $this->generalModel->saveTransaction([$model, $detailHistory], ['App Acivation', 'edit']);
        return $this->redirect(['index']);
    }

    public function actionInactiveUser() {
        $historyDetails = [];
        $master = [];
        $currentDate = date('Y-m-d H:i:s');
        $model = $this->findModel($_POST['id']);
        $detailHistory = new TblAppActivationHistory();
        Yii::$app->operation->history($model, $detailHistory, 'UPDATE');
        $historyDetails[]=$detailHistory;
        $model->is_active = 0;
        $model->inactive_datetime = $currentDate;
        $master[] =$model;
        
        $userModel = new User();
        $userHistory = new UserHistory();
        Yii::$app->operation->history($userModel, $userHistory, 'UPDATE');
        $historyDetails[]=$userHistory;
        $userModel = $userModel->find()->where(['user_code' => $model->code])->one();
        // $userModel->scenario = 'InactiveUser';
        $userModel->is_active = 0;
        $userModel->inactive_datetime = $currentDate;
        $master[] =$userModel;
        

        $employeeModel = new TblEmployeeMaster();
        $employeeHistory = new TblEmployeeMasterHistory();
        Yii::$app->operation->history($employeeModel, $employeeHistory, 'UPDATE');
        $historyDetails[]=$employeeHistory;
        $employeeModel = $employeeModel->find()->where(['employee_code' => $userModel->refference_code])->one();
        $employeeModel->scenario = 'InactiveUser';
        $employeeModel->is_active = 0;
        $employeeModel->leaving_date = $currentDate;
        $employeeModel->inactive_datetime = $currentDate;
        $master[] =$employeeModel;
        $this->generalModel->saveTransaction([$model, $detailHistory, $userHistory, $userModel, $employeeModel, $employeeHistory], ['App Acivation', 'edit']);
        // $transaction = $this->generalModel->saveTransaction($master, $historyDetails, ['App Acivation', 'edit']);
        // var_dump($transaction);
        // die;
        return $this->redirect(['index']);
    }   
}
