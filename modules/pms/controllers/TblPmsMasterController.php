<?php

namespace app\modules\pms\controllers;

use Yii;
use app\modules\pms\models\TblPmsMaster;
use app\modules\pms\models\TblPmsMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\pms\models\TblPmsDetailSearch;
use app\modules\pms\models\TblPmsDetail;
use yii\data\ArrayDataProvider;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\pms\models\TblPmsMasterHistory;
use app\modules\pms\models\TblPmsDetailHistory;
use yii\base\Model;

/**
 * TblPmsMasterController implements the CRUD actions for TblPmsMaster model.
 */
class TblPmsMasterController extends \app\controllers\ChildController {

    /**
     * Lists all TblPmsMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblPmsMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblPmsMaster model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $model = new TblPmsMaster();
        $model = $model->findOne($id);
        $searchModel = new TblPmsMasterSearch();
        $searchModel->pms_master_code = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $fsearchModel = new TblPmsDetailSearch();
        $fsearchModel->pms_master_code = $id;
        $fdataProvider = $fsearchModel->search(Yii::$app->request->queryParams);


        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel, 'fsearchModel' => $fsearchModel,
                    'dataProvider' => $dataProvider, 'fdataProvider' => $fdataProvider,
        ]);
    }

    /**
     * Creates a new TblPmsMaster model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblPmsMaster();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->pms_master_code]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblPmsMaster model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $pmsdataProvider = [];
        $model = [];
        $updateData = $this->UpdatePms($id, $model, $pmsdataProvider);
        if ($updateData) {
            return $this->redirect(['index']);
        }
        return $this->render('update', [
                    'model' => $model,
                    'pmsdataProvider' => $pmsdataProvider,
        ]);
    }

    public function UpdatePms($id, &$model, &$pmsdataProvider) {
        $model = $this->findModel($id);
        $model->scenario = 'portalupdate';
        $detailModel = TblPmsDetail::find()->where(['pms_master_code' => $id])->all();
        $org_model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $model->org_master_code;
        $data = $org_model->getOrgData($child_type, $child_code);
        $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
        $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblPmsMasterHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;

            foreach ($detailModel as $detailData) {
                $historyDetail = new TblPmsDetailHistory();
                Yii::$app->operation->history($detailData, $historyDetail, 'UPDATE');
                $childModel[] = $historyDetail;
                $detailData->scenario = 'portalupdate';
            }
            $postData = Yii::$app->request->post()['TblPmsMaster'];
            $model->mcc_code = !empty($postData['mcc_code']) ? $postData['mcc_code'] : NULL;
            $model->plant_code = !empty($postData['plant_code']) ? $postData['plant_code'] : NULL;

            $model->load(Yii::$app->request->post());
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }
            Model::loadMultiple($detailModel, Yii::$app->request->post());
            if ($model->validate() && Model::validateMultiple($detailModel)) {
                $modelData = [];
                $model->update_status = 1;
                $modelData[] = $model;
                $err = '';
                foreach ($detailModel as $detailData) {
                    if ($detailData->machine_sr_no != $detailData->oldAttributes['machine_sr_no']) {
                        $modelData[] = $detailData;
                    }
                }
                if (empty($err)) {
                    $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['PMS', 'edit']);
                    if ($transaction == 'customRedirect') {
                        return TRUE;
                    }
                }
            }
        }
        $pmsdataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);
        return false;
    }

    /**
     * Deletes an existing TblPmsMaster model.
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
     * Finds the TblPmsMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblPmsMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblPmsMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionActivityView($pms_detail_code) {
        $detailModel = new \app\modules\pms\models\TblPmsDetail();
        $detailModel = $detailModel->findOne($pms_detail_code);
        $searchModel = new \app\modules\pms\models\TblPmsActivitySearch();
        $searchModel->pms_detail_code = $pms_detail_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->renderAjax('pms_detail_view', [
                    'model' => $detailModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionPrintPms($id) {
        $controls = [];
        $controls['p_pms_master_code'] = $id;
        $this->printDocument($controls, '/PreventiveCalibration', 'PreventiveCalibration', 'pdf');
    }

}
