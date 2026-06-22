<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_salary".
 *
 * @property string $employee_salary_code
 * @property string $working_day
 * @property string $leave_day
 * @property string $amount
 * @property string $deduction
 * @property string $netpay
 * @property string $salary_date
 * @property string $bank_account_no
 * @property string $ifsc
 * @property string $branch_code
 * @property string $employee_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeSalary extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_salary';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_salary_code'], 'required'],
            [['employee_salary_code', 'working_day', 'leave_day', 'bank_account_no', 'ifsc', 'branch_code', 'employee_code', 'created_by', 'updated_by'], 'string'],
            [['amount', 'deduction', 'netpay'], 'number'],
            [['salary_date', 'created_at', 'updated_at'], 'safe'],
            [['employee_salary_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_salary_code' => Yii::t('app', 'Employee Salary Code'),
            'working_day' => Yii::t('app', 'Working Day'),
            'leave_day' => Yii::t('app', 'Leave Day'),
            'amount' => Yii::t('app', 'Amount'),
            'deduction' => Yii::t('app', 'Deduction'),
            'netpay' => Yii::t('app', 'Netpay'),
            'salary_date' => Yii::t('app', 'Salary Date'),
            'bank_account_no' => Yii::t('app', 'Bank Account No'),
            'ifsc' => Yii::t('app', 'Ifsc'),
            'branch_code' => Yii::t('app', 'Branch Code'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
