<?php

namespace app\modules\organisation\controllers;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblOrganisationMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\organisation\models\TblProject;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\organisation\models\TblProjectLocations;
use app\modules\organisation\models\TblLocations;
use app\modules\organisation\models\TblOrganisationMasterHistory;
use app\modules\organisation\models\TblPartyPermissionForSerialNo;
use app\modules\organisation\models\TblPartyPermissionForSerialNoHistory;
use app\modules\organisation\models\TblPartyPermissionForSerialNoSearch;
use yii\web\Response;
use yii\helpers\Json;

/**
 * TblOrganisationMasterController implements the CRUD actions for TblOrganisationMaster model.
 */
class TblOrganisationMasterController extends \app\controllers\ChildController {

    public $freeAccessActions = ['party-list', 'check-party', 'get-branch'];

    /**
     * Lists all TblOrganisationMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblOrganisationMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblOrganisationMaster model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $searchModel = new TblOrganisationMasterSearch();
        $searchModel->parent_code_1 = $id;
        $dataProvider = $searchModel->searchChild(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new TblOrganisationMaster model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblOrganisationMaster();
        $model->scenario = 'create';
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->org_master_code = Yii::$app->general->getCodeAutoIncrement($model);
            $org_type = Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value');
            switch ($org_type) {
                case 'MCC':
                    $model->parent_code_1 = $model->plant_code;
                    break;
                case 'PLANT':
                    $model->parent_code_1 = $model->party_code;
                    break;
                case 'PARTY':
                    $model->parent_code_1 = $model->company_code;
                    break;
            }
            $model->scenario = $org_type;
            $saveModel = [];
            if ($model->validate()) {
                $this->OrgMapping($model, $org_type, $saveModel);
                $transaction = $this->generalModel->saveTransaction($saveModel, ['Organization', 'create']);
                if ($transaction == 'customRedirect') {
                    if (strtolower($org_type) == 'company') {
                        return $this->redirect(['project-group-mapping', 'id' => $model->org_master_code]);
                    } else {
                        return $this->redirect(['index']);
                    }
                }
            }
            $model->scenario = 'create';
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblOrganisationMaster model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);
//        $model->scenario = 'update';
        $child_type = Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value');
        $child_code = $model->org_master_code;
        $data = $model->getOrgData($child_type, $child_code);
        $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
        $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        $model->plant_code = !empty($data['PLANT']) ? $data['PLANT'] : NULL;
        $model->mcc_code = !empty($data['MCC']) ? $data['MCC'] : NULL;
        if (Yii::$app->request->post()) {
            $childModel = [];
            $historyModel = new TblOrganisationMasterHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $model->load(Yii::$app->request->post());
            $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['Organization Master', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblOrganisationMaster model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete() {
        $valueOut = $this->generalModel->callSp('sp_delete_organisation', [Yii::$app->request->post('id')]);
        if ($valueOut == 0) {
            $savemodel = [];
            $deletemodel = [];
            $model = $this->findModel(Yii::$app->request->post('id'));
            $historyModel = new TblOrganisationMasterHistory();
            Yii::$app->operation->history($model, $historyModel, DELETE);
            $savemodel[] = $historyModel;
            $deletemodel[] = $model;
            $users = TblUserOrganizationMapping::find()->where(['organization_code' => $model->org_master_code])->all();
            $project = TblProject::find()->select(['project_code'])->where(['org_master_code' => $model->org_master_code]);
            $project_location = TblProjectLocations::find()->where(['project_code' => $project])->all();
            $project = TblProject::find()->where(['org_master_code' => $model->org_master_code])->all();
            foreach ($users as $u) {
                $deletemodel[] = $u;
            }
            foreach ($project_location as $u) {
                $deletemodel[] = $u;
            }
            foreach ($project as $u) {
                $deletemodel[] = $u;
            }
            $record = $this->generalModel->saveDeleteTransaction($savemodel, $deletemodel);
        } else {
            $record = ['status' => 'error', 'msg' => 'This record cannot be deleted since it is in use by the system.'];
        }
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    /**
     * Finds the TblOrganisationMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblOrganisationMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblOrganisationMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionGetOrgSequence() {
        $data = [];
        if (!empty($_POST['codes']) && !empty($_POST['flag'])) {
            $master_type = 'ORGANIZATION_TYPE';
            switch ($_POST['flag']) {
                case 'company' :
                    $field_value = 'PARTY';
                    break;
                case 'party' :
                    $field_value = 'PLANT';
                    break;
                case 'plant' :
                    $field_value = 'MCC';
                    break;
            }
            $model = new TblOrganisationMaster();
            $data = $model->getOrganizations($master_type, $field_value, $_POST['codes']);
        }
        return \yii\helpers\Json::encode(['status' => 'success', 'data' => $data]);
    }

    public function actionProjectGroupMapping($id) {
        $generalMasterModel = new TblGeneralMaster();
        $generalMasterModel->master_type = 'project_group';
        $projectGroupData = array_filter($generalMasterModel->getMasterTypeRecords());
        $projectModel = new TblProject();
        $projectModel->org_master_code = $id;
        $mappedRecords = array_filter($projectModel->getOrgRecords());
        $toAssign = [];
        if (Yii::$app->request->post() && isset(Yii::$app->request->post()['TblProject'])) {
            $master = [];
            $projectModel->load(Yii::$app->request->post());
            $compName = Yii::$app->general->getforeignkey($projectModel->orgMasterCode, 'organisation_name');
            $toAssign = $projectModel->project_group_code;
            if (!empty($toAssign)) {
                $auto_inc = 1;
                foreach ($toAssign as $groupCode) {
                    $groupName = $projectGroupData[$groupCode];
                    $model = new TblProject();
                    $model->project_code = Yii::$app->general->getCodeAutoIncrement($model, $auto_inc);
                    $model->project_group_code = $groupCode;
                    $model->org_master_code = $id;
                    $model->project_name = $compName . ' - ' . $groupName;
                    $master[] = $model;
                    $auto_inc++;
                }
            }
            $transaction = $this->generalModel->saveTransaction($master, ['Project Group Mapping', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        return $this->render('project_map', [
                    'model' => $projectModel, 'projectGroupData' => $projectGroupData,
                    'mappedRecords' => $mappedRecords, 'toAssign' => $toAssign
        ]);
    }

    public function OrgMapping($model, $org_type, &$saveModel) {
        empty($model->org_user) ? $model->org_user = [] : NULL;
        empty($model->org_project) ? $model->org_project = [] : NULL;
        if (strtolower(Yii::$app->session['organizations_type']) == strtolower($org_type) && !in_array(Yii::$app->session->get('UserCode'), $model->org_user)) {
            $model->org_user[] = Yii::$app->session->get('UserCode');
        }
        $auto_inc = 1;
        foreach ($model->org_user as $user) {
            if (!empty($user)) {
                $usermapping = new TblUserOrganizationMapping();
                $usermapping->user_organization_mapping_code = Yii::$app->general->getCodeAutoIncrement($usermapping, $auto_inc);
                $usermapping->organization_code = $model->org_master_code;
                $usermapping->organization_type = $org_type;
                $usermapping->user_code = $user;
                $auto_inc++;
                $saveModel[] = $usermapping;
            }
        }
        if (strtolower($org_type) == 'mcc') {
            $location = new TblLocations();
            $location->region_code = $model->region_code;
            $location->location_name = $model->organisation_name;
            $locationdata = $location->getLocationDetail();
            if (empty($locationdata)) {
                $location->location_code = Yii::$app->general->getCodeAutoIncrement($location);
                $location->state_code = $location->regionCode->state_code;
                $location->district_code = $location->regionCode->district_code;
                $location->location_type = 'MCC';
                $saveModel[] = $location;
            } else {
                $location = $locationdata;
                if (empty($location->location_type)) {
                    $location->location_type = 'MCC';
                    $saveModel[] = $location;
                }
            }
            $model->location_code = $location->location_code;
            $auto_inc = 1;
            foreach ($model->org_project as $project) {
                if (!empty($project)) {
                    $projectmapping = new TblProjectLocations();
                    $projectmapping->project_location_code = Yii::$app->general->getCodeAutoIncrement($projectmapping, $auto_inc);
                    $projectmapping->location_code = $model->location_code;
                    $projectmapping->project_code = $project;
                    $auto_inc++;
                    $saveModel[] = $projectmapping;
                }
            }
        }
        $saveModel[] = $model;
        return $saveModel;
    }

    public function actionPartyList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            $model = new TblOrganisationMaster();
            $list = $model->getPartyList();
//            if (!empty($value[0])) {
//                $orgCode = explode(',', $value[0]);
//                $employee = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
//                $checkRls = isset($value[2]) ? $value[2] : true;
//                $model = new User();
//                $list = $model->getOrganizationUser($orgCode, $employee, '', $checkRls);
//            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionPartyPermissionList() {
        $searchModel = new TblPartyPermissionForSerialNoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('party_allow_sr_no_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreatePartyPermission() {
        $model = new TblPartyPermissionForSerialNo();
        $master_model = [];
        $detail_data = [];
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $master_model[] = $model;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction($master_model, [], [], ['Party Permission', 'create']);
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['party-permission-list']);
                }
            }
        }
        $model->is_allow_without_sr_no = 1;
        return $this->render('update_party_sr_no_permission', [
                    'model' => $model,
                    'type' => 'create',
        ]);
    }

    public function actionDeletePartyPermission($id) {
        $model = new TblPartyPermissionForSerialNo();
        $model = $model->find()->where(['party_permission_code' => $id])->one();
        $history = [];
        $delete = [];
        if (!empty($model)) {
            $historyModel = new TblPartyPermissionForSerialNoHistory();
            Yii::$app->operation->history($model, $historyModel, 'DELETE');
            $history[] = $historyModel;
            $delete[] = $model;
        }
        if (!empty($delete)) {
            $transaction = $this->generalModel->saveDeleteTransaction([], $history, $delete, ['Party', 'delete']);
            if ($transaction == 'customRedirect') {
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Party deleted successfully from permission.')];
            } else {
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Party not deleted successfully from permission.')];
            }
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'Party not found.')];
        }
        return Json::encode($record);
    }

    public function actionCheckParty() {
        $party_code = Yii::$app->request->post('party_code');
        $model = new TblPartyPermissionForSerialNo();
        $model = $model->find()->where(['party_code' => $party_code, 'is_allow_without_sr_no' => 1])->one();
        if (!empty($model)) {
            $record = ['status' => 'success', 'data' => true];
        } else {
            $record = ['status' => 'error', 'data' => false];
        }
        return Json::encode($record);
    }

    public function actionGetOrgStatus() {
        $model = new TblOrganisationMaster();
        $model->org_master_code = Yii::$app->request->post('party_code');
        $status = Yii::$app->general->getforeignkey($model->organisationCode, 'status');
        if (!empty($model)) {
            $record = ['status' => 'success', 'org_status' => $status];
        } else {
            $record = ['status' => 'error'];
        }
        return Json::encode($record);
    }

    public function actionGetBranch() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            $model = new TblOrganisationMaster();
            $list = $model->getOrganizationMasterCode($value);
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
