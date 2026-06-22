<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_leave_detail_history".
 *
 * @property int $id
 * @property string $leave_detail_code
 * @property string $leave_date
 * @property string $leave_type
 * @property string $day_type
 * @property string $day_count
 * @property string $employee_code
 * @property int $salary_done
 * @property string $approved_by
 * @property string $leave_reason
 * @property string $leave_status
 * @property string $reject_reason
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $leave_from
 * @property string $leave_to
 */
class TblEmployeeLeaveDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_leave_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['leave_detail_code', 'leave_type', 'day_type', 'employee_code', 'approved_by', 'leave_reason', 'leave_status', 'reject_reason', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['leave_date', 'created_at', 'updated_at', 'history_created_at', 'leave_from', 'leave_to'], 'safe'],
            [['day_count'], 'safe'],
            [['salary_done'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'leave_detail_code' => Yii::t('app', 'Leave Detail Code'),
            'leave_date' => Yii::t('app', 'Leave Date'),
            'leave_type' => Yii::t('app', 'Leave Type'),
            'day_type' => Yii::t('app', 'Day Type'),
            'day_count' => Yii::t('app', 'Day Count'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'salary_done' => Yii::t('app', 'Salary Done'),
            'approved_by' => Yii::t('app', 'Approved By'),
            'leave_reason' => Yii::t('app', 'Leave Reason'),
            'leave_status' => Yii::t('app', 'Leave Status'),
            'reject_reason' => Yii::t('app', 'Reject Reason'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
            'leave_from' => Yii::t('app', 'Leave From'),
            'leave_to' => Yii::t('app', 'Leave To'),
        ];
    }

}
