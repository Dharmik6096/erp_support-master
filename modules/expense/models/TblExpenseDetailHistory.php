<?php

namespace app\modules\expense\models;

use Yii;

/**
 * This is the model class for table "tbl_expense_detail_history".
 *
 * @property int $id
 * @property string $expense_detail_code
 * @property string $expense_master_code
 * @property string $expense_type
 * @property string $expense_sub_type
 * @property string $value1
 * @property string $value2
 * @property string $value3
 * @property string $value4
 * @property string $amount
 * @property string $texable_amount
 * @property string $discount
 * @property string $net_payable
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
class TblExpenseDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_expense_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_detail_code', 'expense_master_code', 'expense_type', 'expense_sub_type', 'value1', 'value2', 'value3', 'value4', 'created_by', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id', 'operation_type', 'history_created_by'], 'safe'],
            [['amount', 'texable_amount', 'discount', 'net_payable', 'approved_amount', 'approved_remarks', 'reviewed_date', 'approved_date', 'reviewed_amount', 'reviewed_remarks'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at', 'expense_date', 'actual_km'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'expense_detail_code' => Yii::t('app', 'Expense Detail Code'),
            'expense_master_code' => Yii::t('app', 'Expense Master Code'),
            'expense_type' => Yii::t('app', 'Expense Type'),
            'expense_sub_type' => Yii::t('app', 'Expense Sub Type'),
            'value1' => Yii::t('app', 'Value1'),
            'value2' => Yii::t('app', 'Value2'),
            'value3' => Yii::t('app', 'Value3'),
            'value4' => Yii::t('app', 'Value4'),
            'amount' => Yii::t('app', 'Amount'),
            'texable_amount' => Yii::t('app', 'Texable Amount'),
            'discount' => Yii::t('app', 'Discount'),
            'net_payable' => Yii::t('app', 'Net Payable'),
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
