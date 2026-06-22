<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_branch_sale_transaction".
 *
 * @property int $id
 * @property int $branch_sale_transaction_code
 * @property int $branch_sale_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $rate
 * @property int $amount
 * @property string $created_at
 * @property string $grep_no
 * @property string $password
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblBranchSaleTransactionHistory extends \yii\db\ActiveRecord {

    public $material_type, $user_filter;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_branch_sale_transaction_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['product_code', 'sr_no', 'qty', 'rate', 'amount', 'created_by', 'updated_by', 'history_created_at', 'operation_type', 'history_created_by', 'created_at', 'updated_at'], 'safe'],
                [['id', 'branch_sale_code', 'branch_sale_transaction_code', 'grep_no', 'password'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'branch_sale_code' => Yii::t('app', 'Material Dispatch Code'),
            'sale_date' => Yii::t('app', 'Sale Date'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'org_master_code' => Yii::t('app', 'Organization'),
            'payment_mode' => Yii::t('app', 'Payment Mode'),
            'remarks' => Yii::t('app', 'Remarks'),
            'to_org_master_code' => Yii::t('app', 'To Organization'),
            'from_user_code' => Yii::t('app', 'From User'),
            'to_user_code' => Yii::t('app', 'To User'),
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
