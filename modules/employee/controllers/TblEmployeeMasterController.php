<?php

namespace app\modules\employee\controllers;

use Yii;
use app\modules\employee\models\TblEmployeeMaster;
use app\modules\employee\models\TblEmployeeMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\widgets\ActiveForm;
use app\modules\geo\models\TblDistricts;
use app\modules\geo\models\TblSubDistricts;
use app\modules\geo\models\TblVillages;
use app\modules\geo\models\TblStates;
use app\modules\usermanagement\models\User;
use app\modules\webservice\models\TblAppActivation;
use app\modules\usermanagement\models\UserHistory;
use app\modules\employee\models\TblEmployeeMasterHistory;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\usermanagement\models\TblUserLocations;
use app\modules\usermanagement\models\TblUserOrganizationMappingHistory;
use app\modules\employee\models\TblUserBranchMapping;
use app\modules\employee\models\TblUserBranchMappingHistory;
use app\modules\usermanagement\models\TblUserHirarchyLevel;
use app\modules\webservice\models\TblAppActivationHistory;
use yii\helpers\Json;

/**
 * TblEmployeeMasterController implements the CRUD actions for TblEmployeeMaster model.
 */
class TblEmployeeMasterController extends \app\controllers\ChildController {

    public $freeAccessActions = ['org-master-user'];

    /**
     * Lists all TblEmployeeMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $model = new TblEmployeeMaster();
        $searchModel = new TblEmployeeMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblEmployeeMaster model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $model = $this->findModel($id);
        $userHirarchyModel = new TblUserHirarchyLevel();
        $userModel = new User();
        $userModel->refference_type = $model->tableName();
        $userModel->refference_code = $id;
        $user_data = $userModel->getExistUser();
        $userHirarchyLevel = $userHirarchyModel->findModel($user_data->user_code);
        return $this->render('view', [
                    'model' => $model, 'userHirarchyLevel' => $userHirarchyLevel,
        ]);
    }

    /**
     * Creates a new TblEmployeeMaster model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblEmployeeMaster();
        $userModel = new User();
        $userHirarchyModel = new TblUserHirarchyLevel();
        $orgMaping = new TblUserOrganizationMapping();
        $branchMaping = new TblUserBranchMapping();
        $user_hirarchy_level = [];
        $oldLocations = [];
        if ($model->load(Yii::$app->request->post())) {
            $model->user_location_code = !empty($model->user_location_code) ? array_filter($model->user_location_code) : [];
            $locations = $model->user_location_code;
            $model->employee_code = Yii::$app->general->getCodeAutoIncrement($model);
            $model->joining_date = !empty($model->joining_date) ? date('Y-m-d', strtotime($model->joining_date)) : $model->joining_date;
            $model->birth_date = !empty($model->birth_date) ? date('Y-m-d', strtotime($model->birth_date)) : $model->birth_date;
            $model->scenario = 'createEmployee';
            $child_model = [];
            $this->setUserModel($model, $userModel, $child_model, false);
            $deleteModel = [];
            $this->setUserOrganizationMap($model, $userModel, $child_model, $orgMaping);
            $this->setUserLocationMapping($model, $userModel, $oldLocations, $locations, $child_model, $deleteModel);
            $this->setUserBranchMap($model, $userModel, $child_model, $branchMaping);
            $user_hirarchy_level = Yii::$app->request->post()['TblUserHirarchyLevel'];
            $i = 0;
            foreach ($user_hirarchy_level as $details) {
                if (is_array($details)) {
                    $hirerchy_model = new TblUserHirarchyLevel();
                    $hirerchy_model->setAttributes($details);
                    $hirerchy_model->user_code = $userModel->user_code;
                    $hirerchy_model->level = $details['level'];
                    $hirerchy_model->role_id = $details['role_id'];
                    $child_model[] = $hirerchy_model;
                    $i++;
                }
            }
//            $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Employee', 'create']);
            $transaction = $this->generalModel->saveDeleteTransaction([$model], $child_model, $deleteModel, ['Employee', 'create']);
            if ($transaction == 'customRedirect') {
                User::assignRole($userModel->user_code, 'general_product');
                return $this->redirect(['/usermanagement/user/organization-map', 'id' => $userModel->id, 'backUrl' => '/employee/tbl-employee-master/index']);
            } else {
                $model->joining_date = !empty($model->joining_date) ? date('d-m-Y', strtotime($model->joining_date)) : $model->joining_date;
                $model->birth_date = !empty($model->birth_date) ? date('d-m-Y', strtotime($model->birth_date)) : $model->birth_date;
            }
        }
        return $this->render('create', [
                    'model' => $model, 'userHirarchyModel' => $userHirarchyModel,
        ]);
    }

    /**
     * Updates an existing TblEmployeeMaster model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);
        $userHirarchyModel = new TblUserHirarchyLevel();
        $mobile = $model->contact_no_one;
        $userModel = new User();
        $userModel->refference_type = $model->tableName();
        $userModel->refference_code = $model->employee_code;
        $user_data = $userModel->getExistUser();
        $userHirarchyLevel = $userHirarchyModel->findModel($user_data->user_code);
        $oldLocations = [];
        $user_hirarchy_level = [];
        if (!empty($user_data)) {
            $userLocationModel = new TblUserLocations();
            $userLocationModel->user_code = $user_data->user_code;
            $oldLocations = $userLocationModel->getSelectedLocation();
            $model->user_location_code = $oldLocations;
        }
        if (Yii::$app->request->post()) {
            $master = [];
            $empHistory = new TblEmployeeMasterHistory();
            Yii::$app->operation->history($model, $empHistory, 'UPDATE');
            $master[] = $empHistory;
            $model->load(Yii::$app->request->post());
            $model->scenario = 'updateEmployee';
            $model->user_location_code = !empty($model->user_location_code) ? array_filter($model->user_location_code) : [];
            $locations = $model->user_location_code;
            $model->joining_date = !empty($model->joining_date) ? date('Y-m-d', strtotime($model->joining_date)) : $model->joining_date;
            $model->leaving_date = !empty($model->leaving_date) ? date('Y-m-d', strtotime($model->leaving_date)) : NULL;
            $model->birth_date = !empty($model->birth_date) ? date('Y-m-d', strtotime($model->birth_date)) : $model->birth_date;
            $currentDate = date('Y-m-d H:i:s');
            if (!empty($model->leaving_date)) {
                $model->is_active = 0;
                $model->inactive_datetime = $currentDate;
                $userModel = new User();
                $userModelData = $userModel->find()->where(['refference_code' => $model->employee_code])->one();
                if (!empty($userModelData)) {
                    $userHistory = new UserHistory();
                    Yii::$app->operation->history($userModelData, $userHistory, 'UPDATE');
                    $master[] = $userHistory;
                    // $userModel->scenario = 'InactiveUser';
                    $userModelData->is_active = 0;
                    $userModelData->inactive_datetime = $currentDate;
                    $master[] = $userModelData;

                    $appModel = new TblAppActivation();
                    $appModelData = $appModel->find()->where(['code' => $userModelData->user_code, 'type' => 1, 'is_active' => 1])->one();
                    if (!empty($appModelData)) {
                        $detailHistory = new TblAppActivationHistory();
                        Yii::$app->operation->history($appModelData, $detailHistory, 'UPDATE');
                        $master[] = $detailHistory;
                        $appModelData->is_active = 0;
                        $appModelData->inactive_datetime = $currentDate;
                        $master[] = $appModelData;
                    }
                }
            }

            $master[] = $model;
            $userModel = new User();
            $child_model = [];
            $deleteModel = [];
            $this->setUserModel($model, $userModel, $child_model);
            $orgMaping = new TblUserOrganizationMapping();
            $branchMaping = new TblUserBranchMapping();
            $data = $model->empUserCode->tblUserOrganizationMapping;
            $orgData = $model->oldAttributes;
            $existData = $orgMaping->find()->where(['organization_code' => $model->org_master_code, 'user_code' => $userModel->user_code, 'organization_type' => 'PARTY'])->one();
            $existBranch = $branchMaping->find()->where(['employee_code' => $model->employee_code, 'organization_type' => 'PARTY'])->one();
//            $existData = $orgMaping->getUserOrgMapping($userModel->user_code, $model->org_master_code);
            if (!empty($data) && empty($existData) && $data[0]->organization_type == 'PARTY') {
                $existOrg = $orgMaping->getUserOrgMapping($userModel->user_code, $orgData['org_master_code']);
                if (!empty($existOrg)) {
                    $orgHistory = new TblUserOrganizationMappingHistory();
                    Yii::$app->operation->history($existOrg, $orgHistory, 'DELETE');
                    $master[] = $orgHistory;
                    $deleteModel[] = $existOrg;
                }
                $this->setUserOrganizationMap($model, $userModel, $child_model, $orgMaping);
            }
            if (!empty($existBranch)) {
                $branchHistory = new TblUserBranchMappingHistory();
                Yii::$app->operation->history($existBranch, $branchHistory, 'DELETE');
                $master[] = $branchHistory;
                $deleteModel[] = $existBranch;
            }
            $this->setUserBranchMap($model, $userModel, $child_model, $branchMaping);

            $this->setUserLocationMapping($model, $userModel, $oldLocations, $locations, $child_model, $deleteModel);

            $user_hirarchy_level = Yii::$app->request->post()['TblUserHirarchyLevel'];
            $i = 0;

            if (!empty($userHirarchyLevel)) {
                foreach ($userHirarchyLevel as $removeKey) {
                    if (!empty($removeKey)) {
                        $deleteModel[] = $removeKey;
                    }
                }
            }

            foreach ($user_hirarchy_level as $details) {
                if (is_array($details)) {
                    $hirerchy_model = new TblUserHirarchyLevel();
                    $hirerchy_model->setAttributes($details);
                    $hirerchy_model->user_code = $userModel->user_code;
                    $hirerchy_model->level = $details['level'];
                    $hirerchy_model->role_id = $details['role_id'];
                    $child_model[] = $hirerchy_model;
                    $i++;
                }
            }
            $transaction = $this->generalModel->saveDeleteTransaction($master, $child_model, $deleteModel, ['Employee', 'edit']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        $model->joining_date = !empty($model->joining_date) ? date('d-m-Y', strtotime($model->joining_date)) : $model->joining_date;
        $model->birth_date = !empty($model->birth_date) ? date('d-m-Y', strtotime($model->birth_date)) : $model->birth_date;
        $model->leaving_date = !empty($model->leaving_date) ? date('Y-m-d', strtotime($model->leaving_date)) : NULL;

        return $this->render('update', [
                    'model' => $model, 'userHirarchyLevel' => $userHirarchyLevel, 'userHirarchyModel' => $userHirarchyModel
        ]);
    }

    /**
     * Deletes an existing TblEmployeeMaster model.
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
     * Finds the TblEmployeeMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblEmployeeMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblEmployeeMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function setUserModel($model, &$userModel, &$child_model, $checkUser = TRUE) {
        $userModel->refference_type = $model->tableName();
        $userModel->refference_code = $model->employee_code;
        $user_data = [];
        if ($checkUser) {
            $user_data = $userModel->getExistUser();
        }
        if (!empty($user_data)) {
            if ($model->contact_no_one != $user_data->mobile_no) {
                $historyModel = new UserHistory();
                Yii::$app->operation->history($user_data, $historyModel, 'UPDATE');
                $child_model[] = $historyModel;
                $appModel = new TblAppActivation();
                $appModel->code = $user_data->id;
                $appModel->mobile_no = $user_data->mobile_no;
                $appModelData = $appModel->getActiveUserByMobile();
                if (!empty($appModelData)) {
                    $appModelData->is_active = 0;
                    $child_model[] = $appModelData;
                }
                $user_data->mobile_no = $model->contact_no_one;
                $userModel = $user_data;
            } else {
                $userModel = $user_data;
            }
            $userModel->scenario = 'updateEmployee';
        } else {
            $userModel->id = \Yii::$app->general->getCodeAutoIncrement($userModel);
            $userModel->password = $model->employee_code;
            $userModel->is_active = 1;
            $userModel->user_code = $userModel->id;
            $userModel->mobile_no = $model->contact_no_one;
            $userModel->username = (string) $model->employee_code;
            $userModel->vendor_type = $model->user_type;
            $vendor_type_code = Yii::$app->general->getGeneralMasterCode('user_type', $userModel->vendor_type);
            $general_code = Yii::$app->general->getGeneralMasterCode('user_type', 'ENGG');
            if ($vendor_type_code == $general_code) {
                $userModel->allow_complaint_create = 0;
            }
            $userModel->user_type_id = 2;
            $model->scenario = 'createEmployee';
        }
        $userModel->email = $model->email_id;
        $userModel->name = $model->first_name . ' ' . $model->middle_name . ' ' . $model->last_name;
        $child_model[] = $userModel;
    }

    public function setUserLocationMapping($model, $userModel, $oldLocations, $locations, &$child_model, &$deleteModel) {
        $newAssignments = [];
        if (!empty($locations)) {
            $newAssignments = $locations;
        }
        $oldAssignments = [];
        if (!empty($oldLocations)) {
            $oldAssignments = array_keys($oldLocations);
        }
        $toAssign = array_diff($newAssignments, $oldAssignments);
        $toRevoke = array_values(array_diff($oldAssignments, $newAssignments));

        if (!empty($toRevoke)) {
            foreach ($toRevoke as $revoke_location_code) {
                $userLocationModel = new TblUserLocations();
                $userLocationModel->location_code = (string) $revoke_location_code;
                $userLocationModel->user_code = (string) $userModel->user_code;
                $record = $userLocationModel->getExistMappedLocation();
                if (!empty($record)) {
                    $deleteModel[] = $record;
                }
            }
        }
        $auto_inc = 1;
        if (!empty($toAssign)) {
            foreach ($toAssign as $location_code) {
                $userLocationModel = new TblUserLocations();
                $userLocationModel->user_location_code = (string) Yii::$app->general->getCodeAutoIncrement($userLocationModel, $auto_inc);
                $userLocationModel->location_code = (string) $location_code;
                $userLocationModel->user_code = (string) $userModel->user_code;
                $child_model[] = $userLocationModel;
                $auto_inc++;
            }
        }
    }

    private function setUserOrganizationMap($model, $userModel, &$child_model, $orgMaping) {
        $orgMaping->user_organization_mapping_code = Yii::$app->general->getCodeAutoIncrement($orgMaping);
        $orgMaping->is_active = 1;
        $orgMaping->organization_type = 'PARTY';
        $orgMaping->organization_code = $model->org_master_code;
        $orgMaping->user_code = (string) $userModel->user_code;
        $child_model[] = $orgMaping;
    }

    private function setUserBranchMap($model, $userModel, &$child_model, $branchMaping) {
        $branchMaping->organization_type = 'PARTY';
        $branchMaping->organization_code = $model->org_master_code;
        $branchMaping->employee_code = (string) $model->employee_code;
        $branchMaping->user_code = (string) $userModel->user_code;
        $child_model[] = $branchMaping;
    }

    public function actionOrgMasterUser() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $user_code = explode(',', $value[0]);
                $model = new User();
                $list = $model->getOrgMasterList($user_code);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => isset($out[0]) ? $out[0] : '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
