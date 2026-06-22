<?php

namespace app\modules\employee\controllers;

use Yii;
use app\modules\employee\models\TblUserBranchMapping;
use app\modules\employee\models\TblUserBranchMappingSearch;
use yii\web\NotFoundHttpException;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\employee\models\TblEmployeeMaster;
use app\modules\employee\models\TblUserBranchMappingHistory;

/**
 * TblUserBranchMappingController implements the CRUD actions for TblUserBranchMapping model.
 */
class TblUserBranchMappingController extends \app\controllers\ChildController {

    /**
     * Lists all TblUserBranchMapping models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblUserBranchMappingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblUserBranchMapping model.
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
     * Creates a new TblUserBranchMapping model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id) {
        $model = new TblUserBranchMapping();
        $orgMasterModel = new TblOrganisationMaster();
        $empModel = new TblEmployeeMaster();
        $allBranch = $orgMasterModel->getOrganization();
        $userBranchMap = [];
        $empBranch = $empModel->getEmployeeBranch($id);
        $userBranchMap = $model->getEmployeeBranchMap($id);
        if (Yii::$app->request->post()) {
            $organization_code = Yii::$app->request->post()['TblUserBranchMapping']['organization_code'];
            $master = [];
            $auto_inc = 1;

            $newAssignments = [];
            if (!empty($organization_code)) {
                $newAssignments = $organization_code;
            }
            $oldAssignments = [];
            if (!empty($userBranchMap)) {
                $oldAssignments = array_keys($userBranchMap);
            }

            $toAssign = array_diff($newAssignments, $oldAssignments);
            $toRevoke = array_values(array_diff($oldAssignments, $newAssignments));
            $delete = [];
            if (!empty($toRevoke)) {
                foreach ($toRevoke as $revoke_location_code) {
                    $model->organization_code = (string) $revoke_location_code;
                    $model->employee_code = $id;
                    $record = $model->getExistMappedBranch();
                    $historyModel = new TblUserBranchMappingHistory();
                    Yii::$app->operation->history($record, $historyModel, 'DELETE');
                    $master[] = $historyModel;
                    if (!empty($record)) {
                        $delete[] = $record;
                    }
                }
            }

            if (!empty($toAssign)) {
                foreach ($toAssign as $organization_code) {
                    $model = new TblUserBranchMapping();
                    $model->organization_code = (string) $organization_code;
                    $model->employee_code = $id;
                    $model->user_code = isset($model->empUserCode->user_code) ? $model->empUserCode->user_code : '';
                    $model->organization_type = 'PARTY';
                    $master[] = $model;
                    $auto_inc++;
                }
            }

            $transaction = $this->generalModel->saveDeleteTransaction($master, [], $delete, ['User Branch Mapping', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['/employee/tbl-employee-master/index']);
            }
        }
        return $this->render('create', [
                    'model' => $model, 'empBranch' => $empBranch, 'allBranch' => $allBranch,
                    'userBranchMap' => $userBranchMap
        ]);
    }

    /**
     * Finds the TblUserBranchMapping model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblUserBranchMapping the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblUserBranchMapping::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
