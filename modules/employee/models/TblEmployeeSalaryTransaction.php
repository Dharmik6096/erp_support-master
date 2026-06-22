<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_salary_transaction".
 *
 * @property string $salary_transaction_code
 * @property string $head_code
 * @property string $amount
 * @property string $employee_code
 * @property string $employee_salary_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeSalaryTransaction extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_salary_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['salary_transaction_code'], 'required'],
            [['salary_transaction_code', 'head_code', 'employee_code', 'employee_salary_code', 'created_by', 'updated_by'], 'string'],
            [['amount'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['salary_transaction_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'salary_transaction_code' => Yii::t('app', 'Salary Transaction Code'),
            'head_code' => Yii::t('app', 'Head Code'),
            'amount' => Yii::t('app', 'Amount'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'employee_salary_code' => Yii::t('app', 'Employee Salary Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
