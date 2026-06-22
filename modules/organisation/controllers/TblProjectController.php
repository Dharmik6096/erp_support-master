<?php

namespace app\modules\organisation\controllers;

use Yii;
use app\modules\organisation\models\TblProject;
use app\modules\organisation\models\TblProjectSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\organisation\models\TblLocations;
use app\modules\organisation\models\TblProjectLocations;
use app\models\GeneralModel;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblProjectHistory;

/**
 * TblProjectController implements the CRUD actions for TblProject model.
 */
class TblProjectController extends \app\controllers\ChildController {

    /**
     * Lists all TblProject models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblProject model.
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
     * Creates a new TblProject model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblProject();
        $model->scenario = 'create';

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->project_code = Yii::$app->general->getCodeAutoIncrement($model);
            $transaction = $this->generalModel->saveTransaction([$model], ['Project', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblProject model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);
        $model->scenario = 'update';
        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblProjectHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $model->load(Yii::$app->request->post());
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Project', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }


        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblProject model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function actionLocationMap($id, $backUrl = '', $org_master_code = '') {
        $model = new TblProjectLocations();
        $projectModel = new TblProject();
        $project = $projectModel->findOne($id);
        $title = 'Project: ' . $project->project_name;
        $location = new TblLocations();
        $location->scenario = 'locationMapping';
        //$location_data = $location->getTblLocationdata(Yii::$app->request->queryParams);
        $location_data = $location->getTblLocationdata(Yii::$app->request->queryParams, 'PROJECT', $project->org_master_code);
        $prjct_location = new TblProjectLocations();
        $prjct_location->project_code = $id;
        $prjct_location->region_code = $location->region_code;
        $selected_location = $prjct_location->getSelectedLocation();
        $type = empty($selected_location) ? 'create' : 'edit';
        if (!empty($backUrl)) {
            $backUrl = [$backUrl, 'id' => $org_master_code];
        } else {
            $backUrl = ['/organisation/tbl-project/index'];
        }

        if (Yii::$app->request->post() && isset(Yii::$app->request->post()['TblProjectLocations'])) {
            $location_codes = Yii::$app->request->post()['TblProjectLocations']['location_code'];
            $location_codes = array_filter($location_codes);
            $location_codes = Yii::$app->general->array_flatten($location_codes);
            $master = [];
            $auto_inc = 1;

            $newAssignments = [];
            if (!empty($location_codes)) {
                $newAssignments = $location_codes;
            }
            $oldAssignments = [];
            if (!empty($location_data)) {
                $oldAssignments = array_keys($selected_location);
            }

            $toAssign = array_diff($newAssignments, $oldAssignments);
            $toRevoke = array_values(array_diff($oldAssignments, $newAssignments));
            $delete = [];
            if (!empty($toRevoke)) {
                foreach ($toRevoke as $revoke_location_code) {
                    $model = new TblProjectLocations();
                    $model->location_code = (string) $revoke_location_code;
                    $model->project_code = $id;
                    $record = $model->getExistMappedLocation();
                    if (!empty($record)) {
                        $delete[] = $record;
                    }
                }
            }

            if (!empty($toAssign)) {
                foreach ($toAssign as $location_code) {
                    $model = new TblProjectLocations();
                    $model->project_location_code = (string) Yii::$app->general->getCodeAutoIncrement($model, $auto_inc);
                    $model->location_code = (string) $location_code;
                    $model->project_code = $id;
                    $master[] = $model;
                    $auto_inc++;
                }
            }

            $transaction = $this->generalModel->saveDeleteTransaction($master, [], $delete, ['Project Location', $type]);
//            $transaction = $this->generalModel->saveTransaction($master, ['Location', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect($backUrl);
            }
        }

        return $this->render('@app/modules/organisation/views/tbl-locations/location_map', [
                    'model' => $model, 'location_data' => $location_data,
                    'selected_location' => $selected_location, 'backUrl' => $backUrl,
                    'header' => 'Project Location Mapping', 'title' => $title, 'searchModel' => $location, 'action' => \yii\helpers\Url::to(['/organisation/tbl-project/location-map', 'id' => $id])
        ]);
    }

    /**
     * Finds the TblProject model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblProject the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblProject::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
