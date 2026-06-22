<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_leave_balance".
 *
 * @property string $leave_balance_code
 * @property string $financial_year
 * @property string $employee_code
 * @property string $leave_type
 * @property string $total_opening
 * @property string $current_balance
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeLeaveBalance extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_leave_balance';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['leave_balance_code'], 'required'],
            [['leave_balance_code', 'financial_year', 'employee_code', 'leave_type', 'created_by', 'updated_by'], 'string'],
            [['total_opening', 'current_balance'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['leave_balance_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'leave_balance_code' => Yii::t('app', 'Leave Balance Code'),
            'financial_year' => Yii::t('app', 'Financial Year'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'leave_type' => Yii::t('app', 'Leave Type'),
            'total_opening' => Yii::t('app', 'Total Opening'),
            'current_balance' => Yii::t('app', 'Current Balance'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
