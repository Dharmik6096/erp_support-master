<?php

namespace app\modules\expense\models;

use Yii;

/**
 * This is the model class for table "tbl_expense_for_history".
 *
 * @property int $id
 * @property string $expense_for_code
 * @property string $expense_master_code
 * @property string $refference_type
 * @property string $refference_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblExpenseForHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_expense_for_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['expense_for_code', 'expense_master_code', 'refference_type', 'refference_code', 'created_by', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'expense_for_code' => Yii::t('app', 'Expense For Code'),
            'expense_master_code' => Yii::t('app', 'Expense Master Code'),
            'refference_type' => Yii::t('app', 'Refference Type'),
            'refference_code' => Yii::t('app', 'Refference Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
