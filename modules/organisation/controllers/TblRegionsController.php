<?php

namespace app\modules\organisation\controllers;

use Yii;
use app\modules\organisation\models\TblRegions;
use app\modules\organisation\models\TblRegionsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\organisation\models\TblRegionsHistory;

/**
 * TblRegionsController implements the CRUD actions for TblRegions model.
 */
class TblRegionsController extends \app\controllers\ChildController {

    /**
     * Lists all TblRegions models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblRegionsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblRegions model.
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
     * Creates a new TblRegions model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblRegions();

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->region_code = Yii::$app->general->getCodeAutoIncrement($model);
            $transaction = $this->generalModel->saveTransaction([$model], ['Region', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblRegions model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblRegionsHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $model->load(Yii::$app->request->post());
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Region', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblRegions model.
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
     * Finds the TblRegions model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblRegions the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblRegions::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
