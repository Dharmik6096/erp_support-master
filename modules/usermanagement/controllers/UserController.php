<?php

namespace app\modules\usermanagement\controllers;

use Yii;
use app\modules\usermanagement\models\User;
use app\modules\usermanagement\models\UserHistory;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\usermanagement\models\TblUserLocations;
use app\modules\organisation\models\TblLocations;
use app\models\GeneralModel;
use app\modules\organisation\models\TblBranchMaster;
use app\modules\organisation\models\TblProjectLocations;
use yii\helpers\Json;
use app\modules\webservice\models\TblAppActivation;
use app\modules\usermanagement\models\UserSearch;
use app\modules\usermanagement\models\TblUserLocationsSearch;
use app\modules\organisation\models\TblProjectLocationsSearch;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblLocationsSearch;
use app\modules\sms\models\TblAlertTemplate;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends \webvimark\modules\UserManagement\controllers\UserController {

    public $freeAccessActions = ['project-user-list', 'org-user', 'org-type-user', 'user-mapped-org'];
    public $modelClass = 'app\modules\usermanagement\models\User';
    public $modelSearchClass = 'app\modules\usermanagement\models\UserSearch';
    protected $generalModel;

    public function init() {
        parent::init();
        $this->generalModel = new GeneralModel();
    }

    public function actionCreate() {
//        $this->layout = "@app/themes/nddb/layouts/dashboardLayout.php";
        $model = new User(['scenario' => 'newUser']);
        $viewFile = 'create';

        if ($model->load(Yii::$app->request->post())) {
//            $roleName = $_POST['User']['role'];
//            Yii::$app->operation->defaults($model, INSERT);
            $model->id = \Yii::$app->general->getCodeAutoIncrement($model);
            $model->user_code = \Yii::$app->general->getCodeAutoIncrement($model);
//            $identity = new IdentityMaster();
//            $idenRecord = $identity->getIdentity();
//            $model->user_identity = $idenRecord->organization_code;

            $model->username = $model->username;
            $model->vendor_type = 'OTHER';

//            $model->entry_type = 0;
//Assign Role
//            $mapList = [];
            $transaction = $this->generalModel->saveTransaction([$model], ['User', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['/usermanagement/user/organization-map', 'id' => $model->id]);
            }
//            if ($transaction !== FALSE) {
//                if ($roleName) {
//                    foreach ($roleName as $role) {
//                        User::assignRole($model->id, $role);
//                    }
//                }
//                $this->model->username = $_POST['User']['username'];
//                return $this->{$transaction}();
//            }
        }

        $searchModel = $this->modelSearchClass ? new $this->modelSearchClass : null;

        if ($searchModel) {
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        } else {
            $modelClass = $this->modelClass;
            $dataProvider = new ActiveDataProvider([
                'query' => $modelClass::find()->where(),
            ]);
        }
        return $this->renderIsAjax('create', ['model' => $model, 'dataProvider' => $dataProvider, 'searchModel' => $searchModel]);
    }

    public function customRedirect() {
        return $this->redirect(['organization-map', 'id' => $this->model->id]);
    }

    private function setRole($roleName, $userId) {
        $list = [];
        foreach ($roleName as $role) {
            $model = new TblUserProfileMapping();
            $model->user_code = $userId;
            $model->profile_id = $role;
            array_push($list, $model);
        }
        return $list;
    }

    /**
     * @param int $id User ID
     *
     * @throws \yii\web\NotFoundHttpException
     * @return string
     */
    public function actionChangePassword($id) {
        $this->model = User::findOne($id);

        $this->model->scenario = 'changePassword';
        $this->viewFile = 'changepassword';


        if (Yii::$app->request->post()) {

            $this->model->load(Yii::$app->request->post());

            $transaction = $this->generalModel->saveTransaction([$this->model], ['Change Password', 'edit']);
            if ($transaction !== FALSE) {
                return $this->{$transaction}();
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->renderIsAjax('changePassword', ['model' => $this->model,]);
    }

    public function actionGetOrgazinations() {

        $out = NULL;
        if (!isset($_POST['depdrop_parents'])) {
            echo Json::encode(['output' => '', 'selected' => '']);
            return;
        }
        $data = [];
        $type = explode('-', $_POST['depdrop_parents'][0]);
        $data = User::getSelectedOrganization($type[0]);
        foreach ($data['data'] as $row) {
            $out[] = array('id' => $row->{$data['field'][0]} . '_' . $row->{$data['field'][1]}, 'name' => $row->{$data['field'][1]});
        }
        echo Json::encode(['output' => $out]);
        return;
    }

    public function actionGetRoles() {

        $out = NULL;
        if (!isset($_POST['depdrop_parents'])) {
            echo Json::encode(['output' => '', 'selected' => '']);
            return;
        }
        if ($_POST['depdrop_parents'][0] == 'portal') {
            $roles = \webvimark\modules\UserManagement\models\rbacDB\Role::getAvailableRoles(true, true);
        } else {
            $model = new TblProfiles();
            $roles = $model->getAllRoles();
        }
        foreach ($roles as $key => $row) {
            $out[] = array('id' => $key,
                'name' => str_replace('_', ' ', $row));
        }
        echo Json::encode(['output' => $out, 'selected' => '']);
    }

    public function actionOrganizationMap($id, $backUrl = '') {
        $user = User::findOne($id);
        $model = new TblUserOrganizationMapping();
        $model->scenario = 'organizationMapping';
        $organization = $model->getOrganizationsArray($id, $user->user_type_id);
//        var_dump($organization);die;
//        $federations = $organization['federation'];
        $company = $organization['company'];
        $party = $organization['party'];
        $plant = $organization['plant'];
        $mcc = $organization['mcc'];
        $model->federation = $company['selectedArray'];
        $model->union = $party['selectedArray'];
        $model->mcc = $mcc['selectedArray'];
        $model->plant = $plant['selectedArray'];
        $backUrl = !empty($backUrl) ? $backUrl : '/usermanagement/user/index';
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            TblUserOrganizationMapping::deleteAll(['user_code' => $id]);
            switch ($_POST['user_type']) {
                case 4 : $this->addUserOrganizationMapping($model->mcc, 'MCC', $id, $user->is_active);
                    break;
                case 3 : $this->addUserOrganizationMapping($model->plant, 'PLANT', $id, $user->is_active);
                    break;
                case 2 : $this->addUserOrganizationMapping($model->union, 'PARTY', $id, $user->is_active);
                    break;
                case 1 : $this->addUserOrganizationMapping($model->federation, 'COMPANY', $id, $user->is_active);
                    break;
            }
            $user->user_type_id = $_POST['user_type'];
            $user->save(false);
            Yii::$app->display->message(true, 'user', 'edit');
            return $this->redirect([$backUrl]);
        }
        return $this->renderIsAjax('organization_map', ['model' => $model, 'user' => $user, 'plant' => $plant, 'mcc' => $mcc, 'party' => $party, 'company' => $company, 'backUrl' => $backUrl]);
    }

    private function addUserOrganizationMapping($data, $type, $userId, $active) {
        $userModel = new User();
        foreach ($data as $value) {
            $modelNew = new TblUserOrganizationMapping();
            $modelNew->user_organization_mapping_code = Yii::$app->general->getCodeAutoIncrement($modelNew);
            $modelNew->organization_code = $value;
            $modelNew->organization_type = $type;
            $modelNew->user_code = $userId;
            $modelNew->is_active = $active;
            $modelNew->created_at = date('Y-m-d H:i:s');
            if ($modelNew->save()) {
                
            }
        }
    }

    public function actionUpdate($id) {
//        $model = new User();
//        $model = $model->findOne($id);
        $model = $this->findModel($id);
        $mobile = $model->mobile_no;
        if ($this->scenarioOnUpdate) {
            $model->scenario = $this->scenarioOnUpdate;
        }

        $oldUsername = $model->username;
        $model->username = Yii::$app->general->getUserName($model->username);
        if (Yii::$app->request->post()) {

            $child_model = [];
            $historyModel = new UserHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $historyModel->username = $oldUsername;
            $model->load(Yii::$app->request->post());

            if ($model->mobile_no != $mobile) {
                $appModel = new TblAppActivation();
                $appModel->code = $model->id;
                $appModel->mobile_no = $mobile;
                $appModelData = $appModel->getActiveUserByMobile();
                if (!empty($appModelData)) {
                    $appModelData->is_active = 0;
                    $child_model[] = $appModelData;
                }
            }
            if ($model->validate()) {
                $model->username = $oldUsername;
                $transaction = $this->generalModel->saveTransaction([$model, $historyModel], [], $child_model, ['User', 'edit']);
                if ($transaction !== FALSE) {
                    return $this->redirect(['index']);
                }
            }
        }
        return $this->renderIsAjax('update', compact('model'));
    }

    public function actionResetPassword() {
        if (Yii::$app->request->post()) {
            $id = Yii::$app->request->post('id');
            $type = Yii::$app->request->post('type');
            $random_key = rand(1000, 9999);
            $this->model = User::findOne($id);
            $mobile = $this->model->mobile_no;
            $historyModel = new UserHistory();
            Yii::$app->operation->history($this->model, $historyModel, UPDATE);
            $this->model->password_hash = $random_key;
            if ($this->model->entry_type == 0) {
                $this->model->password = $random_key;
            }
            $transaction = $this->generalModel->saveTransaction([$this->model, $historyModel], ['Reseted Password ' . $random_key, 'edit']);
            if ($transaction !== FALSE) {
                if (!empty($mobile) && $type == 'SMS') {
//                    $message = 'Your one time password is ' . $random_key;
                    $templateModel = new TblAlertTemplate();
                    $templateData = $templateModel->getMessage('SMS', 'reset_passw_otp');
                    $message = str_replace('{key}', $random_key, $templateData->message);
                    $template_id = $templateData->header_info;
                    Yii::$app->general->sendsms($mobile, $message, $template_id);
                }
                return $this->redirect(['index']);
            }
        }
    }

    public function actionBlockUser() {
        if (Yii::$app->request->post()) {
            $id = Yii::$app->request->post('id');
            $type = Yii::$app->request->post('type');
            $this->model = User::findOne($id);
            $historyModel = new UserHistory();
            Yii::$app->operation->history($this->model, $historyModel, UPDATE);
            if ($type == '1') {
                $this->model->is_active = 0;
                $msg = 'Block User';
            } else {
                $this->model->is_active = 1;
                $msg = 'Unblock User';
                if ($this->model->entry_type == 1) {
                    $random_key = rand(1000, 9999);
                    $this->model->password_hash = $random_key;
                }
            }

            $transaction = $this->generalModel->saveTransaction([$this->model, $historyModel], [$msg, 'edit']);
            if (!in_array($transaction, [FALSE, 'customRender'])) {
                if ($this->model->entry_type == 1) {
                    if (!empty($this->model->mobile)) {
//                        $message = 'Your one time password is ' . $random_key;
                        $templateModel = new TblAlertTemplate();
                        $templateData = $templateModel->getMessage('SMS', 'block_user_otp');
                        $message = str_replace('{key}', $random_key, $templateData->message);
                        $template_id = $templateData->header_info;
                        Yii::$app->general->sendsms($this->model->mobile, $message, $template_id);
                    }
                    Yii::$app->getSession()->setFlash('success', [
                        'type' => 'success',
                        'message' => Yii::t('app', 'User Unblocked successfuly.') . '<br/>' . Yii::t('app', 'Reseted password is ') . $random_key . '.',
                    ]);
                }
                return $this->redirect(['index']);
            }
        }
    }

    public function actionLocationMap($id) {
        $model = new TblUserLocations();
        $userModel = new User();
        $user = $userModel->findOne($id);
        $title = 'User: ' . $user->username;
        $location = new TblLocations();
        $location->scenario = 'locationMapping';
        $location_data = $location->getTblLocationdata(Yii::$app->request->queryParams, 'USER', !empty($user->employeeCode->org_master_code) ? $user->employeeCode->org_master_code : NULL);
        $user_location = new TblUserLocations();
        $user_location->user_code = $id;
        $user_location->region_code = $location->region_code;
        $selected_location = $user_location->getSelectedLocation();
        $type = empty($selected_location) ? 'create' : 'edit';

        $backUrl = '/usermanagement/user/index';
        if (Yii::$app->request->post() && isset(Yii::$app->request->post()['TblUserLocations'])) {
            $location_codes = Yii::$app->request->post()['TblUserLocations']['location_code'];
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
                    $model = new TblUserLocations();
                    $model->location_code = (string) $revoke_location_code;
                    $model->user_code = $id;
                    $record = $model->getExistMappedLocation();
                    if (!empty($record)) {
                        $delete[] = $record;
                    }
                }
            }

            if (!empty($toAssign)) {
                foreach ($toAssign as $location_code) {
                    $model = new TblUserLocations();
                    $model->user_location_code = (string) Yii::$app->general->getCodeAutoIncrement($model, $auto_inc);
                    $model->location_code = (string) $location_code;
                    $model->user_code = $id;
                    $master[] = $model;
                    $auto_inc++;
                }
            }
            $transaction = $this->generalModel->saveDeleteTransaction($master, [], $delete, ['User Location', $type]);
//            $transaction = $this->generalModel->saveTransaction($master, ['Location', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('@app/modules/organisation/views/tbl-locations/location_map', [
                    'model' => $model, 'location_data' => $location_data,
                    'selected_location' => $selected_location, 'backUrl' => $backUrl,
                    'header' => 'User Location Mapping', 'title' => $title, 'searchModel' => $location, 'action' => \yii\helpers\Url::to(['/usermanagement/user/location-map', 'id' => $id])
        ]);
    }

    public function actionProjectUserList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
//            $model = new TblProjectLocations();
//            $model->project_code = $value[0];
//            $model_data = $model->getLocationCode();
//            $locations = array_map(function($e) {
//                return $e->location_code;
//            }, $model_data);
            $loc_model = new TblUserLocations();
            $list = $loc_model->getProjectLocUsers($value[0]);
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionUserView($id) {
        $model = new User();
        $model = $model->findOne($id);
        $locations = '';
        $projects = '';
        if (!empty($model->tblUserOrganizationMapping)) {
            $fsearchModel = new TblProjectLocations();
            $fsearchModel->user_code = $id;
            $fsearchModel->org_type = $model->tblUserOrganizationMapping[0]->organization_type;
            $fdataProvider = $fsearchModel->UserProjectLocation();
            $projects = ArrayHelper::map($fdataProvider, 'project_name', 'project_name');
            $locations = ArrayHelper::map($fdataProvider, 'location_name', 'location_name');
            $projects = implode(', ', $projects);
            $locations = implode(', ', $locations);
        }
//        $searchModel = new TblUserLocationsSearch();
//        $searchModel->user_code = $id;
//        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('user_view', [
                    'model' => $model,
                    'projects' => $projects,
                    'locations' => $locations,
//                    'searchModel' => $searchModel, 'dataProvider' => $dataProvider,
//                    'fsearchModel' => $fsearchModel, 'fdataProvider' => $fdataProvider,
        ]);
    }

    public function actionOrgUser() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $orgCode = explode(',', $value[0]);
                $employee = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
                $checkRls = isset($value[2]) ? $value[2] : true;
                $user_type = isset($value[3]) && !empty($value[3]) ? $value[3] : false;
                $is_active = isset($value[4]) && !empty($value[4]) ? $value[4] : false;
                $checkBI = isset($value[5]) && !empty($value[5]) ? $value[5] : false;
                $role = Yii::$app->session->get('__userRoles');
                $loginuser = Yii::$app->session->get('VendorType');
                $model = new User();
                $checkUser = false;
                if ($checkBI) {
                    if (in_array("bi_role", $role) || $loginuser == 'BI') {
                        $checkUser = True;
                    }
                }
                $list = $model->getOrganizationUser($orgCode, $employee, '', $checkRls, $user_type, $is_active, '', $checkUser);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionOrgTypeUser() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $orgType = trim(Yii::$app->general->getGeneralMasterName($value[0]));
                $model = new User();
                $list = $model->getOrganizationUser('', false, $orgType);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionUserMappedOrg() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $user_code = explode(',', $value[0]);
// $employee = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
// $checkRls = isset($value[2]) ? $value[2] : true;
                $model = new TblUserOrganizationMapping();
                $list = $model->getUserMappedOrganization($user_code);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionOrgEmployee() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $orgCode = explode(',', $value[0]);
                $tblBranchMasterModel = new TblBranchMaster();
                $orgCode = $tblBranchMasterModel->getOrgMasterCode($orgCode);
                $employee = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
                $checkRls = isset($value[2]) ? $value[2] : true;
                $user_type = isset($value[3]) && !empty($value[3]) ? $value[3] : false;
                $employee_dropdown = true;
                $model = new User();
                $list = $model->getOrganizationUser($orgCode, $employee, '', $checkRls, $user_type, false, $employee_dropdown);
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
