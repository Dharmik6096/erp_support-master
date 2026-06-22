<?php

namespace app\modules\usermanagement\models;

use Yii;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_user_organization_mapping".
 *
 * @property string $user_organization_mapping_code
 * @property string $created_at
 * @property int $is_active
 * @property string $organization_code
 * @property string $organization_type
 * @property string $updated_at
 * @property string $created_by
 * @property string $updated_by
 * @property string $user_code
 */
class TblUserOrganizationMapping extends \app\models\ChildModel {

    public $organization;
    public $federation;
    public $union;
    public $plant;
    public $bmc;
    public $mcc;
    public $dcs, $name, $organisation_name;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_user_organization_mapping';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                ['is_active', 'default', 'value' => 1],
                [['federation'], 'required', 'on' => 'organizationMapping'],
                [['federation', 'union', 'dcs', 'created_at', 'deleted_at', 'updated_at', 'organization', 'plant', 'mcc', 'bmc', 'organization_code', 'user_code', 'name', 'organisation_name'], 'safe'],
                [['is_active'], 'integer'],
                [['organization_type'], 'string', 'max' => 25],
                [['created_by', 'updated_by'], 'string', 'max' => 14],
                [['user_code'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_code' => 'id']],
                [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['updated_by' => 'id']],
                [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'user_organization_mapping_code' => Yii::t('app', 'User Organization Mapping Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'is_active' => Yii::t('app', 'Is Active'),
            'organization_code' => Yii::t('app', 'Organization Code'),
            'organization_type' => Yii::t('app', 'Organization Type'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'user_code' => Yii::t('app', 'User Code'),
            'federation' => Yii::t('app', 'Company'),
            'union' => Yii::t('app', 'Party'),
            'plant' => Yii::t('app', 'ZONE'),
            'mcc' => Yii::t('app', 'MCC'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser() {
        return $this->hasOne(User::className(), ['id' => 'user_code']);
    }

    public function getUserMapping() {
        return $this->find()->where(['user_code' => $this->user_code])->all();
    }

    public function getOrgData() {
        $data = [];
        $org_codes = [];
        $org_type = '';
        $mapping_data = $this->find()->where(['user_code' => $this->user_code])->all();

        if (!empty($mapping_data)) {
            foreach ($mapping_data as $key => $value) {
                $org_type = $value['organization_type'];
                $data[] = $value['organization_code'];
            }
        }
        $mcc = 0;
        $plant = 0;
        $project = 0;
        if ($org_type != '') {
            switch ($org_type) {
                case 'PROJECT':
                    $project = !empty($data) ? ',' . implode(',', $data) . ',' : '0';
                    break;
                case 'PLANT':
                    $plant = !empty($data) ? ',' . implode(',', $data) . ',' : '0';
                    $model = new TblPlant();
                    $project = $model->getProjectCodes($data);
                    $project = !empty($project) ? ',' . implode(',', $project) . ',' : '0';
                    break;
                case 'MCC':
                    $mcc = !empty($data) ? ',' . implode(',', $data) . ',' : '0';
                    $model = new TblMcc();
                    $project = $model->getProjectCodes($data);
                    $project = !empty($project) ? ',' . implode(',', $project) . ',' : '0';
                    break;
            }
        }
        $org_codes['MCC'] = (string) $mcc;
        $org_codes['PLANT'] = (string) $plant;
        $org_codes['PROJECT'] = (string) $project;
        return $org_codes;
    }

    public function getOrganization($id, $orgType) {
        $userOrg = User::getSelectedOrganization($orgType);

        foreach ($userOrg['data'] as $row) {
            $data[$row->{$userOrg['field'][0]}] = $row->{$userOrg['field'][1]};
        }
        $values = $this->find()->select('organization_code,organization_type')->where(['user_id' => $id, 'is_active' => 1])->asArray()->all();
        $selected = [];
        foreach ($data as $key => $row) {
            if (array_search($key, array_column($values, 'organization_code')) !== FALSE) {
                $selected[$key] = ['selected' => 'selected'];
            }
        }
        return ['value' => $data, 'selected' => $selected];
    }

    public function getOrganizationsArray($id, $orgType) {
        $userOrg = $this->find()->select(['organization_code'])->where(['user_code' => $id])->all();
        $OrgModel = new \app\modules\organisation\models\TblOrganisationMaster();
        $company = $OrgModel->getOrganizations('ORGANIZATION_TYPE', 'COMPANY');
        $plant = ['data' => [], 'selectedArray' => []];
        $mcc = ['data' => [], 'selectedArray' => []];
        $party = ['data' => [], 'selectedArray' => []];
        $company = ['data' => $company, 'selectedArray' => []];
        $data = [];
        $dataval = [];
        foreach ($userOrg as $row) {
            $data[$row->organization_code] = $row->organization_code;
        }

        $values = $this->find()->select('organization_code,organization_type')->where(['user_code' => $id, 'is_active' => 1])->asArray()->all();
        $selected = [];
        foreach ($data as $key => $row) {
            if (array_search($key, array_column($values, 'organization_code')) !== FALSE) {
                $selected[$key] = $key;
            }
        }
        switch ($orgType) {
            case '4' :
                $plant_temp = $this->getSelectedParent($selected);
                $party_temp = $this->getSelectedParent($plant_temp['selectedArray']);
                $company_temp = $this->getSelectedParent($party_temp['selectedArray']);
                $company = $this->getChildCodes('ORGANIZATION_TYPE', 'COMPANY', []);
                $company['selectedArray'] = $company_temp['selectedArray'];
                $party = $this->getChildCodes('ORGANIZATION_TYPE', 'PARTY', $company['selectedArray']);
                $party['selectedArray'] = $party_temp['selectedArray'];
                $plant = $this->getChildCodes('ORGANIZATION_TYPE', 'PLANT', $party_temp['selectedArray']);
                $plant['selectedArray'] = $plant_temp['selectedArray'];
                $mcc = $this->getChildCodes('ORGANIZATION_TYPE', 'MCC', $plant_temp['selectedArray']);
                $mcc['selectedArray'] = $selected;
                break;
            case '3' :
                $party_temp = $this->getSelectedParent($selected);
                $company_temp = $this->getSelectedParent($party_temp['selectedArray']);
                $company = $this->getChildCodes('ORGANIZATION_TYPE', 'COMPANY', []);
                $company['selectedArray'] = $company_temp['selectedArray'];
                $party = $this->getChildCodes('ORGANIZATION_TYPE', 'PARTY', $company['selectedArray']);
                $party['selectedArray'] = $party_temp['selectedArray'];
                $plant = $this->getChildCodes('ORGANIZATION_TYPE', 'PLANT', $party_temp['selectedArray']);
                $plant['selectedArray'] = $selected;
                $mcc = $this->getChildCodes('ORGANIZATION_TYPE', 'MCC', $selected);
                break;
            case '2' :
                $company_temp = $this->getSelectedParent($selected);
                $company = $this->getChildCodes('ORGANIZATION_TYPE', 'COMPANY', []);
                $company['selectedArray'] = $company_temp['selectedArray'];
                $party = $this->getChildCodes('ORGANIZATION_TYPE', 'PARTY', $company_temp['selectedArray']);
                $party['selectedArray'] = $selected;
                $plant = $this->getChildCodes('ORGANIZATION_TYPE', 'PLANT', $selected);
                break;
            case '1' :
                $company = $this->getChildCodes('ORGANIZATION_TYPE', 'COMPANY', []);
                $company['selectedArray'] = $selected;
                $party = $this->getChildCodes('ORGANIZATION_TYPE', 'PARTY', $selected);
                break;
        }

        return ['plant' => $plant, 'mcc' => $mcc, 'party' => $party, 'company' => $company];
    }

    public function getChildCodes($master_type, $field_value, $parent_codes) {
        $model = new TblOrganisationMaster();
        $model_data = $model->getOrganizations($master_type, $field_value, $parent_codes);
        return ['data' => $model_data, 'selectedArray' => []];
    }

    public function getSelectedParent($child_codes) {
        $selected = [];
        $model = new TblOrganisationMaster();
        $model_data = $model->getParents($child_codes);
        $data = ArrayHelper::map($model_data, 'org_master_code', 'organisation_name');
        foreach ($data as $key => $row) {
            $selected[$key] = $key;
        }
        return ['data' => $data, 'selectedArray' => $selected];
    }

    public function getSelectedOrganization($value) {
        $data = [];
        $field = [];
        $model = new TblOrganisationMaster();

        switch ($value) {
            case '4' : $unionModel = new TblUnions();
                $union = $unionModel->getUnion(Yii::$app->session->get('Federations'));
                $union_code = implode(',', array_map(function($a) {
                            return $a['union_code'];
                        }, $union));
                $model = new TblDcs();
                $data = $model->getDcs($union_code, '', FALSE);
                $field[0] = 'dcs_code';
                $field[1] = 'dcs_name';
                break;
            case '3' : $model = new TblUnions();
                $data = $model->getUnion(Yii::$app->session->get('Federations'));
                $field[0] = 'union_code';
                $field[1] = 'union_name';
                break;
            case '2' : $model = new TblFederations();
                $data = $model->getFederation();
                $field[0] = 'federation_code';
                $field[1] = 'federation_name';
                break;
            case '1' : $model = new \app\models\TblNational();
                $data = $model->getNatioanl();
                $field[0] = 'national_code';
                $field[1] = 'national_name';
                break;
        }

        return ['data' => $data, 'field' => $field];
    }

    public function getCode() {

        $orgCode = Yii::$app->session->get('organizations_code');
        $len = strlen($orgCode);

        $val = (new \yii\db\Query)
                ->select(["MAX(convert(int,id)) as id"])
                ->from('tbl_user_organization_mapping')
                ->one();
        $code1 = (int) $val['id'] + 1;

        $value = $orgCode . $code1;

        return $value;
    }

    public function getInstalltionCode($orgCode) {

        $orgCode = Yii::$app->session->get('organizations_code');
        $len = strlen($orgCode);

        $val = (new \yii\db\Query)
                ->select("MAX(CAST(trim(SUBSTRING(`id` FROM " . $len . " +1)) AS UNSIGNED)) as id")
                ->from('tbl_user_organization_mapping')
                ->where('(CAST(trim(SUBSTRING(id, 1,' . $len . ')) AS UNSIGNED))="' . trim($orgCode) . '"')
                ->one();
        $code1 = (int) $val['id'] + 1;

        $value = $orgCode . $code1;

        return $value;
    }

    public function getUserOrgs($userCode) {
        $records = $this->find()->select(['organization_code', 'organization_type'])->where(['user_id' => $userCode, 'is_active' => 1])->asArray()->all();
        return $records;
    }

    public function getOrgUsers() {
        $records = $this->find()->select(['user_code'])->where(['organization_code' => $this->organization_code, 'organization_type' => $this->organization_type])->all();
        return ArrayHelper::map($records, 'user_code', 'user_code');
    }

    public function getOrganisationCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'organization_code']);
    }

    public function getUserOrgMapping($userCode, $orgCode) {
        $records = $this->find()
                ->where(['user_code' => $userCode, 'organization_code' => $orgCode, 'organization_type' => 'PARTY', 'is_active' => 1])
                ->one();
        return $records;
    }

    public function getUserMappedOrganization($user_code) {
        $query = $this->find()
                ->select('tbl_organisation_master.org_master_code AS party_code, tbl_organisation_master.organisation_name AS party_name')
                ->join('INNER JOIN', 'tbl_organisation_master', 'tbl_user_organization_mapping.organization_code=tbl_organisation_master.org_master_code')
                ->where(['tbl_user_organization_mapping.user_code' => $user_code, 'tbl_user_organization_mapping.organization_type' => 'PARTY'])
                ->andWhere(['!=', 'tbl_organisation_master.parent_code_1', 228]);
        $data = $query->asArray()->all();
        // var_dump ($data);
        // die();
        $user = ArrayHelper::map($data, 'party_code', function ($data) {
                    return $data['party_name'] . ' (' . $data['party_code'] . ')';
                });

        asort($user, SORT_NATURAL | SORT_FLAG_CASE);
        return $user;
    }

    public function getPartyUsers($is_active = false) {
        $tblOrgModel = new TblOrganisationMaster();
        $tblOrgModel->org_master_code = $this->organization_code;

        $tblOrgModel->org_master_type = Yii::$app->general->getforeignkey($tblOrgModel->organisationCode, 'org_master_type');
        $field_value = Yii::$app->general->getforeignkey($tblOrgModel->orgMasterType, 'field_value');
        $data_array = [];
        if ($field_value != 'PARTY') {
            $data = $tblOrgModel->getOrgData($field_value, $tblOrgModel->org_master_code);
            foreach ($data as $key => $value) {
                array_push($data_array, $value);
            }
        } else {
            array_push($data_array, $this->organization_code);
        }
        $query = $this->find()->select(['u.name', 'u.user_code', 'om.organisation_name'])
                ->leftJoin('user u', '(tbl_user_organization_mapping.user_code = u.user_code)')
                ->leftJoin('tbl_employee_master em', '(em.employee_code = u.refference_code)')
                ->leftJoin('tbl_organisation_master om', '(om.org_master_code = em.org_master_code)')
                ->where(['in', 'organization_code', $data_array]);
        if ($is_active) {
            $query->andWhere(['em.is_active' => 1])
                    ->andWhere(['u.is_active' => 1]);
        }
        $records = $query->all();
        // var_dump($records);die;
        $user = ArrayHelper::map($records, 'user_code', function ($fetched_data) {
                    return $fetched_data['name'] . '(' . $fetched_data['organisation_name'] . ')';
                });
        return $user;
    }

}
