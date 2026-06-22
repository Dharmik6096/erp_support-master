<?php

namespace app\modules\travel\controllers;

use Yii;
use app\modules\travel\models\TblTravel;
use app\modules\travel\models\TblTravelSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use app\modules\travel\models\TblTravelDetails;

/**
 * TblTravelController implements the CRUD actions for TblTravel model.
 */
class TblTravelController extends \app\controllers\ChildController {

    public $freeAccessActions = ['travel-list'];

    /**
     * Lists all TblTravel models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblTravelSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $detailModel = new TblTravelDetails();
        if (!empty(Yii::$app->request->queryParams['TblTravelSearch']['travel_code'])) {
            $detailModel->travel_code = Yii::$app->request->queryParams['TblTravelSearch']['travel_code'];
        }
        $data = $detailModel->getTravelDetails();

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'data' => $data
        ]);
    }

    /**
     * Displays a single TblTravel model.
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
     * Creates a new TblTravel model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblTravel();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->travel_code]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblTravel model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->travel_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblTravel model.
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
     * Finds the TblTravel model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblTravel the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblTravel::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionTravelList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0]) && !empty($value[1]) && !empty($value[2])) {
                $model = new TblTravel();
                $model->user_code = $value[0];
                $list = $model->getTravelCodes($value[1], $value[2]);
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
