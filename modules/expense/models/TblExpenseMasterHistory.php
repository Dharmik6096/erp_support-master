<?php

namespace app\modules\expense\models;

use Yii;

/**
 * This is the model class for table "tbl_expense_master_history".
 *
 * @property int $id
 * @property string $expense_master_code
 * @property string $user_code
 * @property string $lat_long
 * @property string $status
 * @property string $from_date
 * @property string $to_date
 * @property string $expense_datetime
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $narration
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblExpenseMasterHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_expense_master_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['expense_master_code', 'user_code', 'lat_long', 'status', 'device_id', 'created_by', 'updated_by', 'remarks', 'narration', 'operation_type', 'history_created_by'], 'safe'],
            [['from_date', 'to_date', 'expense_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'expense_master_code' => Yii::t('app', 'Expense Master Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'status' => Yii::t('app', 'Status'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'expense_datetime' => Yii::t('app', 'Expense Datetime'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
