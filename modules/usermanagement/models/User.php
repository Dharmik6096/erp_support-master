<?php

namespace app\modules\usermanagement\models;

use Yii;
use app\modules\organisation\models\TblLocations;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\employee\models\TblEmployeeMaster;
use yii\helpers\ArrayHelper;
use app\modules\usermanagement\models\TblUserLocations;

class User extends \webvimark\modules\UserManagement\models\User {

    public $otp_code;

    /**
     * @return array
     */
    public function rules() {
        $array = parent::rules();
        $rules = [
                [['username', 'name', 'mobile_no'], 'required'],
                [['refference_type', 'refference_code', 'email', 'otp_code', 'remove_rls', 'inactive_datetime', 'allow_complaint_create'], 'safe'],
                [['is_active'], 'default', 'value' => 1],
            // [['mobile_no'], 'unique', 'on' => ['updateEmployee']],
            [['mobile_no'], 'number', 'min' => 0],
                [['mobile_no'], 'string', 'max' => 10, 'min' => 10],
                [['mobile_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false],
//            [['name'], function ($attribute, $params) {
//            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//        }, 'skipOnEmpty' => false,],
            [['name'], 'string', 'max' => 50],
                [['mobile_no', 'username'], 'required', 'on' => 'forgetPsd'],
                [['mobile_no', 'username', 'password', 'repeat_password', 'otp_code'], 'required', 'on' => 'verifyOtp'],
                ['repeat_password', 'compare', 'compareAttribute' => 'password', 'on' => ['verifyOtp']],
                [['remove_rls'], 'default', 'value' => 0],
                [['mobile_no'], 'checkMobileNo', 'on' => ['createEmployee', 'updateEmployee']],
        ];
        foreach ($rules as $row) {
            array_push($array, $row);
        }
        return $array;
    }

    public function attributeLabels() {
        return [
            'id' => 'ID',
            'username' => Yii::t('app', 'User Name'),
            'superadmin' => Yii::t('app', 'Superadmin'),
            'confirmation_token' => Yii::t('app', 'Confirmation Token'),
            'registration_ip' => Yii::t('app', 'Registration IP'),
            'bind_to_ip' => Yii::t('app', 'Bind to IP'),
            'status' => Yii::t('app', 'Status'),
            'gridRoleSearch' => Yii::t('app', 'Roles'),
            'created_at' => Yii::t('app', 'Created'),
            'updated_at' => Yii::t('app', 'Updated'),
            'password' => Yii::t('app', 'Password'),
            'repeat_password' => Yii::t('app', 'Repeat password'),
            'email_confirmed' => Yii::t('app', 'E-mail confirmed'),
            'email' => Yii::t('app', 'E-mail'),
            'mobile_no' => Yii::t('app', Yii::t('app', 'Mobile No.')),
            'name' => Yii::t('app', Yii::t('app', 'Name')),
            'is_active' => Yii::t('app', Yii::t('app', 'Is Active')),
            'user_code' => Yii::t('app', Yii::t('app', 'User Code')),
            'user_type_id' => Yii::t('app', Yii::t('app', 'User Type')),
            'vendor_type' => Yii::t('app', Yii::t('app', 'User Type')),
            'created_by' => Yii::t('app', Yii::t('app', 'Created By')),
            'updated_by' => Yii::t('app', Yii::t('app', 'Updated By')),
            'user_identity' => Yii::t('app', Yii::t('app', 'User Identity')),
            'department_code' => Yii::t('app', Yii::t('app', 'Department')),
            'designation_code' => Yii::t('app', Yii::t('app', 'Designation')),
            'otp_code' => Yii::t('app', Yii::t('app', 'OTP')),
        ];
    }

    public static function getSelectedOrganization($value) {
        $data = [];
        $field = [];
        $model = new TblUserOrganizationMapping();
        $query = $model->find()->select(['org_master_code', 'organisation_name'])->where(['is_active' => 1]);
        if (!empty($plantCode))
            $query->andWhere(['bmc_code' => $plantCode]);
        if (Yii::$app->session->get('Dcs') !== '' && $RLS == 'TRUE') {
            $query->andWhere(['dcs_code' => explode(',', Yii::$app->session->get('Dcs'))]);
        }
        $query->all();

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

    public function getUserByName() {
        return $this->find()
                        ->where(['username' => $this->username])
                        ->one();
    }

    public function getExistUser() {
        return $this->find()
                        ->where(['refference_type' => $this->refference_type, 'refference_code' => $this->refference_code])
                        ->one();
    }

    public function getEmployeeCode() {
        return $this->hasOne(TblEmployeeMaster::className(), ['employee_code' => 'refference_code']);
    }

    public function getTblUserOrganizationMapping() {
        return $this->hasMany(TblUserOrganizationMapping::className(), ['user_code' => 'user_code']);
    }

    public function getOrganizationUser($orgCode = '', $employee = false, $orgType = '', $checkRls = true, $user_type = false, $is_active = false, $employee_dropdown = false, $checkBI = false) {
        $orgType = !empty($orgType) ? $orgType : NULL;
        $query = $this->find();
        if ($employee_dropdown) {
            $query->select(['user.refference_code', 'user.name', 'user_identity' => 'tbl_organisation_master.organisation_name']);
        } else {
            $query->select(['user.user_code', 'user.name', 'user_identity' => 'tbl_organisation_master.organisation_name']);
        }
        $query->joinWith(['orgUserCode', 'employeeCode.branchCode']);
        if ($employee) {
            if ($checkRls) {
                $query->where(['tbl_employee_master.org_master_code' => Yii::$app->general->getUserParentChildOrg()]);
            }
            if (!empty($orgCode)) {
                $query->andWhere(['tbl_employee_master.org_master_code' => $orgCode]);
            }
        } else {
            if ($checkRls) {
                $query->where(['tbl_user_organization_mapping.organization_code' => Yii::$app->general->getUserParentChildOrg($this->user_code)]);
            }
        }
        if (!empty($orgCode) && !$employee) {
            $query->andWhere(['tbl_user_organization_mapping.organization_code' => $orgCode]);
        }
        if (!empty($orgType) && !$employee) {
            $query->andFilterWhere(['tbl_user_organization_mapping.organization_type' => $orgType]);
        }
        if (!empty($orgType)) {
            $query->orWhere(['is', 'tbl_user_organization_mapping.user_code', NULL]);
        }
        if (!empty($user_type)) {
            $query->andFilterWhere(['vendor_type' => $user_type]);
        }
        if (empty($is_active)) {
            $query->andWhere(['user.is_active' => 1]);
        }
        if ($checkBI) {
            $query->andWhere(['not in', 'user.vendor_type', ['BI']]);
        }
        $data = $query->distinct()
                ->all();
        if ($employee_dropdown) {
            $user = ArrayHelper::map($data, 'refference_code', function ($data) {
                        return $data['name'] . ' (' . $data['user_identity'] . ')';
                    });
        } else {
            $user = ArrayHelper::map($data, 'user_code', function ($data) {
                        return $data['name'] . ' (' . $data['user_identity'] . ')';
                    });
        }
        asort($user, SORT_NATURAL | SORT_FLAG_CASE);
        return $user;
    }

    public function getUserLocationCodes() {
        return $this->hasMany(TblUserLocations::className(), ['user_code' => 'user_code']);
    }

    public function checkMobileNo($attribute, $params) {
        $contact_no = $this->mobile_no;
        $data = $this->find()->where(['mobile_no' => $contact_no])
                ->andWhere(['is_active' => 1])
                ->one();
        // echo $data->createCommand()->getRawSql();die;
        if (!empty($data)) {
            if ($this->user_code != $data->user_code) {
                $this->addError('contact_no_one', Yii::t('app', 'Mobile No is already taken.'));
            }
        }
    }

    public function getUserByCode() {
        return $this->find()
                        ->where(['user_code' => $this->user_code])
                        ->one();
    }

    public function getOrgMasterList($user_code) {
        $query = $this->find()
                ->select('tbl_employee_master.org_master_code, tbl_organisation_master.organisation_name')
                ->join('INNER JOIN', 'tbl_employee_master', 'tbl_employee_master.employee_code=[user].refference_code')
                ->join('INNER JOIN', 'tbl_organisation_master', 'tbl_employee_master.org_master_code=tbl_organisation_master.org_master_code')
                ->where(['user.user_code' => $user_code, 'user.is_active' => 1]);
        $data = $query->asArray()->all();

        $orgMaster = ArrayHelper::map($data, 'org_master_code', function ($data) {
                    return $data['organisation_name'];
                });
        return $orgMaster;
    }

}
