<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_designation".
 *
 * @property string $employee_designation_code
 * @property string $designation_code
 * @property string $start_date
 * @property string $end_date
 * @property string $ctc
 * @property string $location_code
 * @property string $employee_code
 * @property string $department_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeDesignation extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_designation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_designation_code'], 'required'],
            [['employee_designation_code', 'designation_code', 'location_code', 'employee_code', 'department_code', 'created_by', 'updated_by'], 'string'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
            [['ctc'], 'number'],
            [['employee_designation_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_designation_code' => Yii::t('app', 'Employee Designation Code'),
            'designation_code' => Yii::t('app', 'Designation Code'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'ctc' => Yii::t('app', 'Ctc'),
            'location_code' => Yii::t('app', 'Location Code'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'department_code' => Yii::t('app', 'Department Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
