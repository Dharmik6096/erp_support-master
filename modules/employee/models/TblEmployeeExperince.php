<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_experince".
 *
 * @property string $employee_experince_code
 * @property string $company_name
 * @property string $company_address
 * @property string $joining_date
 * @property string $leaving_date
 * @property string $joining_ctc
 * @property string $leaving_ctc
 * @property string $work_profile
 * @property string $last_designation
 * @property string $employee_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeExperince extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_experince';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_experince_code'], 'required'],
            [['employee_experince_code', 'company_name', 'company_address', 'work_profile', 'last_designation', 'employee_code', 'created_by', 'updated_by'], 'string'],
            [['joining_date', 'leaving_date', 'created_at', 'updated_at'], 'safe'],
            [['joining_ctc', 'leaving_ctc'], 'number'],
            [['employee_experince_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_experince_code' => Yii::t('app', 'Employee Experince Code'),
            'company_name' => Yii::t('app', 'Company Name'),
            'company_address' => Yii::t('app', 'Company Address'),
            'joining_date' => Yii::t('app', 'Joining Date'),
            'leaving_date' => Yii::t('app', 'Leaving Date'),
            'joining_ctc' => Yii::t('app', 'Joining Ctc'),
            'leaving_ctc' => Yii::t('app', 'Leaving Ctc'),
            'work_profile' => Yii::t('app', 'Work Profile'),
            'last_designation' => Yii::t('app', 'Last Designation'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
