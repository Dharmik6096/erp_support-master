<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_amc_type_detail_history".
 *
 * @property int $id
 * @property string $amc_type_detail_code
 * @property string $amc_type_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $password
 * @property string $invoice_no
 * @property string $org_master_code
 * @property string $item_name
 * @property string $erp_item_code
 * @property string $warranty_till_date
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblAmcTypeDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_amc_type_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['amc_type_detail_code', 'amc_type_code', 'product_code', 'sr_no', 'created_by', 'updated_by', 'password', 'invoice_no', 'org_master_code', 'item_name', 'erp_item_code', 'operation_type', 'history_created_by'], 'string'],
                [['warranty_period'], 'number'],
                [['created_at', 'updated_at', 'warranty_till_date', 'history_created_at', 'amc_datetime'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'amc_type_detail_code' => Yii::t('app', 'Amc Type Detail Code'),
            'amc_type_code' => Yii::t('app', 'Amc Type Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'password' => Yii::t('app', 'Password'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'item_name' => Yii::t('app', 'Item Name'),
            'erp_item_code' => Yii::t('app', 'Erp Item Code'),
            'warranty_till_date' => Yii::t('app', 'Warranty Till Date'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
