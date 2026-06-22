<?php

namespace app\modules\usermanagement\models;

use app\modules\usermanagement\models\User;
use yii\base\Model;
use Yii;
use app\modules\organisation\models\TblProject;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblProjectState;
use app\modules\organisation\models\TblOrganisationMaster;

class LoginForm extends \webvimark\modules\UserManagement\models\forms\LoginForm {

    public function setSession() {
        $user = User::find()->where(['username' => $this->username, 'is_active' => 1])->one();

        if (!isset($user->user_code)) {
            $this->addError('useranme', Yii::t('app', 'Insufficiant data'));
            return false;
        }
        $list = TblUserOrganizationMapping::find()->select(['organization_code', 'organization_type'])->where(['is_active' => 1, 'user_code' => $user->user_code])->asArray()->all();

        if (!empty($list)) {
            $user_organisation = ArrayHelper::getColumn($list, 'organization_code');
        } else {
            $this->addError('useranme', Yii::t('app', 'No oraganisation has assigned'));
            return FALSE;
        }
        $organisation_type = $list[0]['organization_type'];
        $organisation_code = $list[0]['organization_code'];
        $main_org_type = $organisation_type;
        $name = '';
        $user_type = $user->user_type_id;
        $project = [];
        $states = [];
        $district = [];
        $company = [];
        $party = [];
        $plant = [];
        $mcc = [];
        switch ($main_org_type) {
            case 'MCC':
                $model = new TblOrganisationMaster();
                $mcc = $user_organisation;
                $plant = $model->getParents($mcc);
                $plant = ArrayHelper::getColumn($plant, 'org_master_code');
                $party = $model->getParents($plant);
                $party = ArrayHelper::getColumn($party, 'org_master_code');
                $company = $model->getParents($party);
                $company = ArrayHelper::getColumn($company, 'org_master_code');
                break;
            case 'PLANT' :
                $model = new TblOrganisationMaster();
                $plant = $user_organisation;
                $party = $model->getParents($plant);
                $party = ArrayHelper::getColumn($party, 'org_master_code');
                $company = $model->getParents($party);
                $company = ArrayHelper::getColumn($company, 'org_master_code');
                break;
            case 'PARTY' :
                $model = new TblOrganisationMaster();
                $party = $user_organisation;
                $company = $model->getParents($party);
                $company = ArrayHelper::getColumn($company, 'org_master_code');
                break;
            case 'COMPANY' :
                $model = new TblOrganisationMaster();
                $company = $user_organisation;
                break;
        }
        $geodata = TblOrganisationMaster::find()->select(['state_code', 'district_code'])->where(['org_master_code' => $mcc])->asArray()->all();
        $states = array_unique(ArrayHelper::getColumn($geodata, 'state_code'));
        $district = array_unique(ArrayHelper::getColumn($geodata, 'district_code'));
        $language_code = 'en';
        $removeRls = !empty($user->remove_rls) ? 1 : 0; //use for apply rls or not
        Yii::$app->session->set('Projects', implode(',', $project));
        Yii::$app->session->set('States', implode(',', $states));
        Yii::$app->session->set('Districts', implode(',', $district));
        Yii::$app->session->set('organizations_type', $main_org_type);
        //   Yii::$app->session->set('organizations_code', $organization);
        //   Yii::$app->session->set('OrganizationName', $union_names);
        Yii::$app->session->set('LanguageCode', $language_code);
        Yii::$app->session->set('UserCode', $user->user_code);
        Yii::$app->session->set('UserName', $user->username);
        Yii::$app->session->set('VendorType', $user->vendor_type);
        Yii::$app->session->set('UserType', $user_type);
        Yii::$app->session->set('PLANT', implode(',', $plant));
        Yii::$app->session->set('MCC', implode(',', $mcc));
        Yii::$app->session->set('COMPANY', implode(',', $company));
        Yii::$app->session->set('PARTY', implode(',', $party));
        Yii::$app->session->set('list_type', 'grid_view');
        Yii::$app->session->set('removeRls', $removeRls);
        return true;
    }

}
