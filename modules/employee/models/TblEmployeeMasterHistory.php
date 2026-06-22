<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_master_history".
 *
 * @property int $id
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
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $inactive_datetime
 * @property string $is_active
 */
class TblEmployeeMasterHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_master_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_code', 'first_name', 'middle_name', 'last_name', 'department_code', 'designation_code', 'location_code', 'address', 'contact_no_one', 'contact_no_two', 'gender_code', 'religion_code', 'aadhar_card_no', 'bank_account_no', 'email_id', 'ifsc', 'pan_no', 'blood_group_code', 'bank_code', 'branch_code', 'village_code', 'sub_district_code', 'state_code', 'district_code', 'employee_type_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by','inactive_datetime','is_active'], 'safe'],
            [['joining_date', 'leaving_date', 'birth_date', 'created_at', 'updated_at', 'history_created_at', 'user_type', 'org_master_code', 'ref_code_hr'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'first_name' => Yii::t('app', 'First Name'),
            'middle_name' => Yii::t('app', 'Middle Name'),
            'last_name' => Yii::t('app', 'Last Name'),
            'department_code' => Yii::t('app', 'Department Code'),
            'designation_code' => Yii::t('app', 'Designation Code'),
            'joining_date' => Yii::t('app', 'Joining Date'),
            'leaving_date' => Yii::t('app', 'Leaving Date'),
            'location_code' => Yii::t('app', 'Location Code'),
            'address' => Yii::t('app', 'Address'),
            'contact_no_one' => Yii::t('app', 'Contact No One'),
            'contact_no_two' => Yii::t('app', 'Contact No Two'),
            'gender_code' => Yii::t('app', 'Gender Code'),
            'religion_code' => Yii::t('app', 'Religion Code'),
            'aadhar_card_no' => Yii::t('app', 'Aadhar Card No'),
            'bank_account_no' => Yii::t('app', 'Bank Account No'),
            'birth_date' => Yii::t('app', 'Birth Date'),
            'email_id' => Yii::t('app', 'Email ID'),
            'ifsc' => Yii::t('app', 'Ifsc'),
            'pan_no' => Yii::t('app', 'Pan No'),
            'blood_group_code' => Yii::t('app', 'Blood Group Code'),
            'bank_code' => Yii::t('app', 'Bank Code'),
            'branch_code' => Yii::t('app', 'Branch Code'),
            'village_code' => Yii::t('app', 'Village Code'),
            'sub_district_code' => Yii::t('app', 'Sub District Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'employee_type_code' => Yii::t('app', 'Employee Type Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
