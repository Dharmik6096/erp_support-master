<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_complaint_transaction_history".
 *
 * @property int $id
 * @property string $complaint_transaction_code
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $old_sr_no
 * @property string $new_sr_no
 * @property string $product_code
 * @property string $narration
 * @property string $remarks
 * @property string $user_code
 * @property string $cost_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $invoice_update_by
 * @property string $invoice_no
 * @property string $invoice_date
 */
class TblComplaintTransactionHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_transaction_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['complaint_transaction_code', 'complaint_detail_code', 'complaint_code', 'old_sr_no', 'new_sr_no', 'product_code', 'narration', 'remarks', 'user_code', 'cost_detail', 'created_by', 'updated_by', 'operation_type', 'history_created_by','transaction_date'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at', 'old_pass', 'new_pass','invoice_update_by','invoice_no','invoice_date'], 'safe'],
            [['new_grep_no', 'old_grep_no', 'entry_type', 'sync_create_timestamp', 'sync_update_timestamp'], 'safe']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'complaint_transaction_code' => Yii::t('app', 'Complaint Transaction Code'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'old_sr_no' => Yii::t('app', 'Old Sr No'),
            'new_sr_no' => Yii::t('app', 'New Sr No'),
            'product_code' => Yii::t('app', 'Product Code'),
            'narration' => Yii::t('app', 'Narration'),
            'remarks' => Yii::t('app', 'Remarks'),
            'user_code' => Yii::t('app', 'User Code'),
            'cost_detail' => Yii::t('app', 'Cost Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
