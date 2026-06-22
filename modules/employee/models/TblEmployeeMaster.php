<?php

namespace app\modules\employee\models;

use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\geo\models\TblSubDistricts;
use app\modules\geo\models\TblVillages;
use app\modules\general\models\TblGeneralMaster;
use Yii;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_employee_master".
 *
 * @property string $employee_code
 * @property string $first_name
 * @property string $middle_name
 * @property string $last_name
 * @property string $department_code
 * @property string $designation_code
 * @property string $joining_date
 * @property string $leaving_date
 * @property string $location_code
 * @property string $address
 * @property string $contact_no_one
 * @property string $contact_no_two
 * @property string $gender_code
 * @property string $religion_code
 * @property string $aadhar_card_no
 * @property string $bank_account_no
 * @property string $birth_date
 * @property string $email_id
 * @property string $ifsc
 * @property string $pan_no
 * @property string $blood_group_code
 * @property string $bank_code
 * @property string $branch_code
 * @property string $village_code
 * @property string $sub_district_code
 * @property string $state_code
 * @property string $district_code
 * @property string $employee_type_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $inactive_datetime
 * @property string $is_active
 */
class TblEmployeeMaster extends \app\models\ChildModel {

    public $full_name, $f_from_date, $f_to_date, $user_location_code, $user_code, $level_type, $role;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['is_active'], 'default', 'value' => '1'],
            [['contact_no_one', 'first_name', 'last_name', 'joining_date', 'designation_code', 'department_code', 'user_type', 'org_master_code'], 'required'],
            [['user_location_code'], 'required', 'except' => ['InactiveUser']],
            [['first_name', 'middle_name', 'last_name', 'department_code', 'designation_code', 'location_code', 'address', 'contact_no_one', 'contact_no_two', 'gender_code', 'religion_code', 'aadhar_card_no', 'bank_account_no', 'email_id', 'ifsc', 'pan_no', 'blood_group_code', 'bank_code', 'branch_code', 'village_code', 'sub_district_code', 'state_code', 'district_code', 'employee_type_code', 'created_by', 'updated_by', 'inactive_datetime'], 'string'],
            [['joining_date', 'leaving_date', 'birth_date', 'created_at', 'updated_at', 'ref_code_hr'], 'safe'],
            [['employee_code'], 'unique'],
            [['email_id'], 'email'],
            // [['contact_no_one'], 'unique', 'on' => 'updateEmployee'],
            [['employee_code'], 'number'],
//            [['employee_code'], 'string', 'max' => 10],
            [['contact_no_one'], 'number', 'min' => 0],
            [['contact_no_one'], function ($attribute, $params) {
            Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
        }, 'skipOnEmpty' => false],
            [['contact_no_two'], function ($attribute, $params) {
            Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
        }, 'skipOnEmpty' => false],
            [['pan_no'], function ($attribute, $params) {
            Yii::$app->general->validatePancard($this, $attribute, $params);
        }, 'skipOnEmpty' => false],
            [['aadhar_card_no'], function ($attribute, $params) {
            Yii::$app->general->validateAadharCard($this, $attribute);
        }, 'skipOnEmpty' => TRUE],
            [['birth_date'], 'birthDateValidate'],
            [['location_code'], 'number'],
            [['location_code'], 'number', 'min' => 0],
            [['location_code'], 'string', 'min' => 6, 'max' => 6],
            [['first_name'], 'string', 'max' => 50],
            [['first_name'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['middle_name'], 'string', 'max' => 50],
            [['middle_name'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['last_name'], 'string', 'max' => 50],
            [['last_name'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['address'], 'string', 'max' => 200],
            [['bank_code'], 'string', 'max' => 100],
            [['bank_code'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['branch_code'], 'string', 'max' => 100],
            [['branch_code'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['bank_account_no'], 'string', 'max' => 25],
            [['bank_account_no'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumberOnly($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['ifsc'], 'string', 'max' => 11],
            [['ifsc'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
//            [['ref_code_hr'], 'string', 'max' => 5],
            [['contact_no_one'], 'checkContactNo', 'on' => ['createEmployee', 'updateEmployee']],
            [['beneficiary_name'], function ($attribute, $params) {
            Yii::$app->general->validateBeneficiary($this, $attribute, $params);
        }, 'skipOnEmpty' => false, 'except' => ['InactiveUser']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_code' => Yii::t('app', 'Employee Code'),
            'first_name' => Yii::t('app', 'First Name'),
            'middle_name' => Yii::t('app', 'Middle Name'),
            'last_name' => Yii::t('app', 'Last Name'),
            'department_code' => Yii::t('app', 'Department'),
            'designation_code' => Yii::t('app', 'Designation'),
            'joining_date' => Yii::t('app', 'Joining Date'),
            'leaving_date' => Yii::t('app', 'Leaving Date'),
            'location_code' => Yii::t('app', 'PinCode'),
            'address' => Yii::t('app', 'Address'),
            'contact_no_one' => Yii::t('app', 'Mobile No.'),
            'contact_no_two' => Yii::t('app', 'Other Contact No.'),
            'gender_code' => Yii::t('app', 'Gender'),
            'religion_code' => Yii::t('app', 'Religion'),
            'aadhar_card_no' => Yii::t('app', 'Aadhar Card No.'),
            'bank_account_no' => Yii::t('app', 'A/C No.'),
            'birth_date' => Yii::t('app', 'Birth Date'),
            'email_id' => Yii::t('app', 'Email ID'),
            'ifsc' => Yii::t('app', 'IFSC'),
            'pan_no' => Yii::t('app', 'PAN No.'),
            'blood_group_code' => Yii::t('app', 'Blood Group'),
            'bank_code' => Yii::t('app', 'Bank'),
            'branch_code' => Yii::t('app', 'Branch'),
            'village_code' => Yii::t('app', 'Village '),
            'sub_district_code' => Yii::t('app', 'Sub District'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'employee_type_code' => Yii::t('app', 'Employee Type Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'full_name' => Yii::t('app', 'Employee Name'),
            'user_type' => Yii::t('app', 'User Type'),
            'org_master_code' => Yii::t('app', 'Branch'),
            'ref_code_hr' => Yii::t('app', 'Ref Code(HR)'),
            'user_location_code' => Yii::t('app', 'Base Location'),
        ];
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

    public function getDepartmentCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'department_code']);
    }

    public function getDesignationCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'designation_code']);
    }

    public function getGenderCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'gender_code']);
    }

    public function getReligionCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'religion_code']);
    }

    public function getBloodGroupCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'blood_group_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'employee_code']);
    }

    public function getEmpUserCode() {
        return $this->hasOne(User::className(), ['refference_code' => 'employee_code'])->andWhere(['user.refference_type' => 'tbl_employee_master']);
    }

    public function birthDateValidate($attribute, $params) {
        if (!empty($this->joining_date) && !empty($this->birth_date)) {
            $joining_date = date('Y-m-d', strtotime($this->joining_date));
            $birth_date = date('Y-m-d', strtotime($this->birth_date));
            if ($joining_date < $birth_date) {
                $this->addError($attribute, Yii::t('app', 'Birth Date can not be greater then Joining Date.'));
            }
        }
    }

    public function getBranchCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function baseLocation() {
        $user = $this->empUserCode;
        $locationList = [];
        if (!empty($user)) {
            $locations = $user->userLocationCodes;
            if (!empty($locations)) {
                $locationList = ArrayHelper::map($locations, 'location_code', function($model) {
                            return Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
                        });
            }
        }
        return implode(', ', $locationList);
    }

    public function getOrgList() {
        $user = $this->empUserCode;
        $orgList = [];
        if (!empty($user)) {
            $organisations = $user->tblUserOrganizationMapping;
            if (!empty($organisations)) {
                $orgList = ArrayHelper::map($organisations, 'organization_code', function($model) {
                            return Yii::$app->general->getforeignkey($model->organisationCode, 'organisation_name') . ' - ' . Yii::t('app', $model->organization_type);
                        });
            }
        }
        return implode('<br />', $orgList);
    }

    public function getEmployeeBranch($empCode) {
        $data = $this->find()
                ->select(['org_master_code'])
                ->where(['employee_code' => $empCode])
                ->all();
        return ArrayHelper::map($data, 'org_master_code', 'org_master_code');
    }

    public function getEmployeeName($userCode) {
        $data = $this->find()
                ->where(['user_code' => $userCode])
                ->all();
        return ArrayHelper::map($data);
    }

    public function checkContactNo($attribute, $params) {
        $contact_no = $this->contact_no_one;
        $data = $this->find()->where(['contact_no_one' => $contact_no])
                ->andWhere(['is_active' => 1])
                ->one();
        // echo $data->createCommand()->getRawSql();die;
        if (!empty($data)) {
            if ($this->employee_code != $data->employee_code) {
                $this->addError('contact_no_one', Yii::t('app', 'Contact No is already taken.'));
            }
        }
    }

    public function getEmployeeDetail() {
        return $this->hasOne(TblEmployeeMaster::className(), ['employee_code' => 'employee_code']);
    }

}
