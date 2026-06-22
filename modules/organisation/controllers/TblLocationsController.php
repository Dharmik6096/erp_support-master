<?php

namespace app\modules\organisation\controllers;

use Yii;
use app\modules\organisation\models\TblLocations;
use app\modules\organisation\models\TblLocationsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\geo\models\TblDistricts;
use app\modules\geo\models\TblStates;
use app\modules\organisation\models\TblLocationsHistory;

/**
 * TblLocationsController implements the CRUD actions for TblLocations model.
 */
class TblLocationsController extends \app\controllers\ChildController {

    /**
     * Lists all TblLocations models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblLocationsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblLocations model.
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
     * Creates a new TblLocations model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblLocations();

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->location_code = Yii::$app->general->getCodeAutoIncrement($model);
            $model->state_code = Yii::$app->general->getforeignkey($model->regionCode, 'state_code') != 'N/A' ? Yii::$app->general->getforeignkey($model->regionCode, 'state_code') : NULL;
            $model->district_code = Yii::$app->general->getforeignkey($model->regionCode, 'district_code') != 'N/A' ? Yii::$app->general->getforeignkey($model->regionCode, 'district_code') : NULL;
            $model->location_type = 'BASE';
            $transaction = $this->generalModel->saveTransaction([$model], ['Location', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblLocations model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblLocationsHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $model->load(Yii::$app->request->post());
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Location', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblLocations model.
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
     * Finds the TblLocations model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblLocations the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblLocations::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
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

}
