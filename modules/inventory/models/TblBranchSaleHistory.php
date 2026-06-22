<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_branch_sale".
 *
 * @property int $id
 * @property string $branch_sale_code
 * @property string $sale_date
 * @property string $location_detail
 * @property string $challan_no
 * @property string $invoice_no
 * @property string $from_org_master_code
 * @property string $to_org_master_code
 * @property string $from_user_code
 * @property string $to_user_code
 * @property string $payment_mode
 * @property string $total_qty
 * @property string $total_amount
 * @property string $payment_status
 * @property string $material_type
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblBranchSaleHistory extends \yii\db\ActiveRecord {

    public $user_filter;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_branch_sale_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['sale_date', 'location_detail', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'payment_mode', 'material_type'], 'safe'],
            [['sale_date', 'invoice_no', 'challan_no', 'total_qty', 'total_amount', 'payment_status', 'created_at', 'updated_at', 'to_user_code', 'remarks', 'operation_type', 'history_created_by','history_created_at'], 'safe'],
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