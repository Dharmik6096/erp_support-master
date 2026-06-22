<?php

namespace app\modules\organisation\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use yii\helpers\ArrayHelper;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\geo\models\TblSubDistricts;
use app\modules\geo\models\TblVillages;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\organisation\models\TblRegions;
use app\modules\organisation\models\TblProposedParty;

/**
 * This is the model class for table "tbl_organisation_master".
 *
 * @property string $org_master_code
 * @property string $org_master_type
 * @property string $organisation_name
 * @property string $parent_code_1
 * @property string $parent_code_2
 * @property string $description
 * @property string $email
 * @property string $mobile_no
 * @property string $contact_person
 * @property string $valid_from
 * @property int $status
 * @property string $capacity
 * @property string $state_code
 * @property string $district_code
 * @property string $sub_district_code
 * @property string $village_code
 * @property string $hamlet_code
 * @property string $bank_code
 * @property string $branch_code
 * @property string $account_no
 * @property string $nearest_branch
 * @property string $location_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $region_code
 */
class TblOrganisationMaster extends \app\models\ChildModel {

    public $company_code, $party_code, $plant_code, $mcc_code, $org_details, $org_user, $org_project;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_organisation_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
//            [['org_master_code'], 'required'],
                [['org_master_type', 'region_code', 'nearest_branch'], 'required', 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['org_master_type', 'organisation_name', 'state_code', 'district_code', 'sub_district_code', 'village_code'], 'required', 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['org_master_type', 'organisation_name', 'parent_code_1', 'parent_code_2', 'description', 'email', 'mobile_no', 'contact_person', 'state_code', 'district_code', 'sub_district_code', 'village_code', 'hamlet_code', 'bank_code', 'branch_code', 'account_no', 'nearest_branch', 'created_by', 'updated_by'], 'string'],
                [['valid_from', 'created_at', 'updated_at', 'region_code', 'org_user', 'org_project', 'location_code'], 'safe'],
                [['company_code', 'party_code', 'plant_code', 'mcc_code', 'org_details'], 'safe'],
                [['status', 'is_active'], 'integer'],
                [['capacity'], 'number'],
                [['email'], 'email'],
                [['org_master_code'], 'unique'],
                [['is_active'], 'default', 'value' => '1'],
                [['mobile_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['company_code'], 'required', 'on' => ['PARTY', 'PLANT', 'MCC']],
                [['party_code'], 'required', 'on' => ['PLANT', 'MCC']],
                [['plant_code', 'org_project'], 'required', 'on' => ['MCC']],
                [['org_master_code'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMaxNumbers($this, $attribute, $params, '25');
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['account_no'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumberOnly($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['contact_person'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['organisation_name'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['org_master_code'], 'number', 'min' => 0],
                [['contact_person'], 'string', 'max' => 100],
                [['contact_person'], 'string', 'max' => 50],
                [['bank_code'], 'string', 'max' => 100],
                [['bank_code'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['branch_code'], 'string', 'max' => 100],
                [['branch_code'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'COMPANY', 'PARTY', 'PLANT', 'MCC']],
                [['nearest_branch'], 'string', 'max' => 100],
                [['account_no'], 'string', 'max' => 25],
                ['organisation_name', 'unique', 'targetAttribute' => ['organisation_name', 'parent_code_1'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
                [['org_user'], 'required', 'on' => ['COMPANY', 'PARTY']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'org_master_code' => Yii::t('app', 'Code'),
            'org_master_type' => Yii::t('app', 'Type'),
            'organisation_name' => Yii::t('app', 'Name'),
            'parent_code_1' => Yii::t('app', 'Parent Code 1'),
            'parent_code_2' => Yii::t('app', 'Parent Code 2'),
            'description' => Yii::t('app', 'Description'),
            'email' => Yii::t('app', 'Email'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'valid_from' => Yii::t('app', 'Valid From'),
            'status' => Yii::t('app', 'Status'),
            'capacity' => Yii::t('app', 'Capacity'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'sub_district_code' => Yii::t('app', 'Sub District'),
            'village_code' => Yii::t('app', 'Village'),
            'hamlet_code' => Yii::t('app', 'Hamlet'),
            'bank_code' => Yii::t('app', 'Bank'),
            'branch_code' => Yii::t('app', 'Branch'),
            'account_no' => Yii::t('app', 'Account No.'),
            'nearest_branch' => Yii::t('app', 'Nearest Branch'),
            'location_code' => Yii::t('app', 'Location Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'org_details' => Yii::t('app', 'Organization Details'),
            'org_project' => Yii::t('app', 'Project'),
            'region_code' => Yii::t('app', 'Region'),
        ];
    }

    public function getOrgMasterType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'org_master_type']);
    }

    public function getOrganizationsOld($master_type, $field_value, $parent_codes = []) {
        $where = [];
        $where['tbl_general_master.master_type'] = $master_type;
        $where['tbl_general_master.field_value'] = $field_value;
        if (!empty($parent_codes)) {
            $where['parent_code_1'] = $parent_codes;
        }
        if (!empty(Yii::$app->session->get($field_value))) {
            $where['org_master_code'] = explode(',', Yii::$app->session->get($field_value));
        }
        $company = $this->find()
                ->select(['org_master_code', 'organisation_name'])
                ->joinWith('orgMasterType')
                ->where($where)
                ->all();

        return ArrayHelper::map($company, 'org_master_code', 'organisation_name');
    }

    public function getOrganizations($master_type, $field_value, $parent_codes = [], $branch = [], $rlsFlag = true) {
        $where = [];
        $orWhere = [];
        $where['tbl_general_master.master_type'] = $master_type;
        if (!empty($field_value)) {
            $where['tbl_general_master.field_value'] = $field_value;
        }
        if (!empty($parent_codes)) {
            $where['parent_code_1'] = $parent_codes;
        }
        if (!empty($branch)) {
            $orWhere['parent_code_1'] = $branch;
        }
        if ($rlsFlag) {
            $where['org_master_code'] = $this->getUserParentChildOrg();
        }
        $company = $this->find()
                ->select(['org_master_code', 'organisation_name'])
                ->joinWith('orgMasterType')
                ->where($where)
                ->orWhere($orWhere)
                ->orderby('organisation_name ASC')
                // echo $company->createCommand()->getRawSql();die;
                ->all();

        return ArrayHelper::map($company, 'org_master_code', 'organisation_name');
    }

    public function getParents($child_codes) {
        $parent_code = $this->find()
                ->select(['parent_code_1'])
                ->where(['org_master_code' => $child_codes]);

        $parent_details = $this->find()
                ->where(['org_master_code' => $parent_code])
                ->all();
        return $parent_details;
    }

    public function getSequenceData($child_type, $org_master_code, $email = FALSE) {
        $mcc = '';
        $plant = '';
        $party = '';
        $company = '';
        $email_ids = '';
        $data = [];
        switch ($child_type) {
            case 'MCC':
                $mcc_data = $this->findOne($org_master_code);
                !empty($mcc_data['email']) ? $email_ids .= $mcc_data['email'] . ',' : '';
                $mcc = $mcc_data['organisation_name'];
                $plant_data = $this->getParents($org_master_code);
                !empty($plant_data[0]['email']) ? $email_ids .= $plant_data[0]['email'] . ',' : '';
                $plant = !empty($plant_data[0]['organisation_name']) ? $plant_data[0]['organisation_name'] : '';
                $plant_code = !empty($plant_data[0]['org_master_code']) ? $plant_data[0]['org_master_code'] : [];
                $party_data = $this->getParents($plant_code);
                !empty($party_data[0]['email']) ? $email_ids .= $party_data[0]['email'] . ',' : '';
                $party = !empty($party_data[0]['organisation_name']) ? $party_data[0]['organisation_name'] : '';
                $party_code = !empty($party_data[0]['org_master_code']) ? $party_data[0]['org_master_code'] : [];
                $comapny_data = $this->getParents($party_code);
                !empty($comapny_data[0]['email']) ? $email_ids .= $comapny_data[0]['email'] . ',' : '';
                $company = !empty($comapny_data[0]['organisation_name']) ? $comapny_data[0]['organisation_name'] : '';
                break;
            case 'PLANT':
                $plant_data = $this->findOne($org_master_code);
                !empty($plant_data['email']) ? $email_ids .= $plant_data['email'] . ',' : '';
                $plant = $plant_data['organisation_name'];
                $party_data = $this->getParents($org_master_code);
                !empty($party_data[0]['email']) ? $email_ids .= $party_data[0]['email'] . ',' : '';
                $party = !empty($party_data[0]['organisation_name']) ? $party_data[0]['organisation_name'] : '';
                $party_code = !empty($party_data[0]['org_master_code']) ? $party_data[0]['org_master_code'] : [];
                $comapny_data = $this->getParents($party_code);
                !empty($comapny_data[0]['email']) ? $email_ids .= $comapny_data[0]['email'] . ',' : '';
                $company = !empty($comapny_data[0]['organisation_name']) ? $comapny_data[0]['organisation_name'] : '';
                break;
            case 'PARTY':
                $party_data = $this->findOne($org_master_code);
                $party = $party_data['organisation_name'];
                !empty($party_data['email']) ? $email_ids .= $party_data['email'] . ',' : '';
                $comapny_data = $this->getParents($org_master_code);
                !empty($comapny_data[0]['email']) ? $email_ids .= $comapny_data[0]['email'] . ',' : '';
                $company = !empty($comapny_data[0]['organisation_name']) ? $comapny_data[0]['organisation_name'] : '';
                break;
            case 'COMPANY':
                $comapny_data = $this->findOne($org_master_code);
                !empty($comapny_data['email']) ? $email_ids .= $comapny_data['email'] . ',' : '';
                $company = $comapny_data['organisation_name'];
                break;
        }
        $data['Company'] = $company;
        $data['Party'] = $party;
        $data['Plant'] = $plant;
        $data['MCC'] = $mcc;
        if ($email) {
            $data['email'] = $email_ids;
        }
        return $data;
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getSubDistrictCode() {
        return $this->hasOne(TblSubDistricts::className(), ['sub_district_code' => 'sub_district_code']);
    }

    public function getVillageCode() {
        return $this->hasOne(TblVillages::className(), ['village_code' => 'village_code']);
    }

    public function getOrganisations() {
        $child_type = Yii::$app->general->getforeignkey($this->orgMasterType, 'field_value');
        $child_code = $this->org_master_code;
        $data = $this->getSequenceData($child_type, $this->org_master_code);
        $str = '';
        if (!empty($data)) {
            $i = 1;
            $count = count($data);
            foreach ($data as $key => $value) {
                $str .= '<span class="height-20"><b>' . Yii::t('app', $key) . '</b>:: ' . $value . '</span>';
                if ($i != $count) {
                    $str .= '</br>';
                }
            }
        }
        return $str;
    }

    public function getUserParentChildOrg($user_code = NULL, $org_type = NULL) {
        $organisation = [];
        $user_code = !empty($user_code) ? $user_code : Yii::$app->session->get('UserCode');
        $org_type = !empty($org_type) ? $org_type : Yii::$app->session['organizations_type'];
        switch ($org_type) {
            case 'MCC':
                $mcc = TblUserOrganizationMapping::find()->select(['organization_code'])->where(['user_code' => $user_code]);
                $plant = $this->find()->select(['parent_code_1'])->where(['org_master_code' => $mcc]);
                $party = $this->find()->select(['parent_code_1'])->where(['org_master_code' => $plant]);
                $organisation = $this->find()->select(['parent_code_1'])
                                ->where(['org_master_code' => $party])
                                ->union($plant)->union($party)->union($mcc);
                break;
            case 'PLANT':
                $plant = TblUserOrganizationMapping::find()->select(['organization_code'])->where(['user_code' => $user_code]);
                $party = $this->find()->select(['parent_code_1'])->where(['org_master_code' => $plant]);
                $company = $this->find()->select(['parent_code_1'])->where(['org_master_code' => $party]);
                $organisation = $this->find()->select(['org_master_code'])
                                ->leftJoin('tbl_user_organization_mapping u', '(tbl_organisation_master.parent_code_1=u.organization_code)')
                                ->where(['u.user_code' => $user_code])
                                ->union($plant)->union($party)->union($company);
                break;
            case 'PARTY':
                $party = TblUserOrganizationMapping::find()->select(['organization_code'])->where(['user_code' => $user_code]);
                $company = $this->find()->select(['parent_code_1'])->where(['org_master_code' => $party]);
                $plant = $this->find()->select(['org_master_code'])
                        ->leftJoin('tbl_user_organization_mapping u', '(tbl_organisation_master.parent_code_1=u.organization_code)')
                        ->where(['u.user_code' => $user_code]);
                $organisation = $this->find()->select(['org_master_code'])->where(['parent_code_1' => $plant])->union($plant)->union($party)->union($company);
                break;
            case 'COMPANY':
                $company = TblUserOrganizationMapping::find()->select(['organization_code'])->where(['user_code' => $user_code]);
                $party = $this->find()->select(['org_master_code'])
                        ->leftJoin('tbl_user_organization_mapping u', '(tbl_organisation_master.parent_code_1=u.organization_code)')
                        ->where(['u.user_code' => $user_code]);
                $plant = $this->find()->select(['org_master_code'])->where(['parent_code_1' => $party]);
                $organisation = $this->find()->select(['org_master_code'])->where(['parent_code_1' => $plant])->union($plant)->union($party)->union($company);
                break;
        }
        return $organisation;
    }

    public function getNearestBranchCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'nearest_branch']);
    }

    public function getRegionCode() {
        return $this->hasOne(TblRegions::className(), ['region_code' => 'region_code']);
    }

    public function getOrgData($child_type, $org_master_code) {
        $data = [];
        $data[$child_type] = $org_master_code;
        switch ($child_type) {
            case 'MCC':
                $model = $this->findOne($org_master_code);
                $data['PLANT'] = $model->parent_code_1;
                $model = $this->findOne($model->parent_code_1);
                $data['PARTY'] = $model->parent_code_1;
                $model = $this->findOne($model->parent_code_1);
                $data['COMPANY'] = $model->parent_code_1;
                break;
            case 'PLANT':
                $model = $this->findOne($org_master_code);
                $data['PARTY'] = $model->parent_code_1;
                $model = $this->findOne($model->parent_code_1);
                $data['COMPANY'] = $model->parent_code_1;
                break;
            case 'PARTY':
                $model = $this->findOne($org_master_code);
                $data['COMPANY'] = $model->parent_code_1;
                break;
        }
        return $data;
    }

    public function getPartyList() {
        $partyModel = new TblProposedParty();
        $partyModelData = $partyModel->find()
                ->select(['org_master_code' => 'proposed_party_code', 'organisation_name'])
                ->where(['is_active' => 1]);
        $data = $this->find()
                ->select(['org_master_code', 'organisation_name'])
                ->joinWith(['orgMasterType'])
                ->where(['tbl_general_master.field_value' => 'PARTY', 'tbl_general_master.master_type' => 'ORGANIZATION_TYPE'])
                ->union($partyModelData)
                ->all();
        return ArrayHelper::map($data, 'org_master_code', function ($data) {
                    return $data['organisation_name'];
                });
    }

    public function getOrganization() {
        $data = $this->find()
                ->select(['org_master_code', 'organisation_name'])
                ->where(['parent_code_1' => 228])
                ->all();
        foreach ($data as $row) {
            $return_array[$row->org_master_code] = $row->organisation_name;
        }
        return $return_array;
    }

    public function getOrganisationCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getOrganizationMasterCode($value) {
        $data = $this->find()
                ->select(['org_master_code', 'organisation_name'])
                ->where(['parent_code_1' => $value])
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'org_master_code', function($data) {
                        return Yii::t('app', $data->organisation_name);
                    });

            asort($value, SORT_NATURAL | SORT_FLAG_CASE);
        }
        return $value;
    }

}
