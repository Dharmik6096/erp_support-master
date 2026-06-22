<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_salary_head".
 *
 * @property string $employee_salary_head_code
 * @property string $salary_head_code
 * @property string $amount
 * @property string $employee_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeSalaryHead extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_salary_head';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_salary_head_code'], 'required'],
            [['employee_salary_head_code', 'salary_head_code', 'employee_code', 'created_by', 'updated_by'], 'string'],
            [['amount'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['employee_salary_head_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_salary_head_code' => Yii::t('app', 'Employee Salary Head Code'),
            'salary_head_code' => Yii::t('app', 'Salary Head Code'),
            'amount' => Yii::t('app', 'Amount'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
