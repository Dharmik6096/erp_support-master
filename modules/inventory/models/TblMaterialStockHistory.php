<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_material_stock_history".
 *
 * @property int $id
 * @property int $material_stock_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $type
 * @property string $org_master_code
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblMaterialStockHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_stock_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['material_stock_code'], 'safe'],
            [['material_stock_code', 'qty', 'type', 'is_tag', 'spare_tag_no'], 'safe'],
            [['product_code', 'sr_no', 'org_master_code', 'user_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at', 'grep_no', 'password', 'invoice_no', 'dispatch_date','remarks'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'material_stock_code' => Yii::t('app', 'Material Stock Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'qty' => Yii::t('app', 'Qty'),
            'type' => Yii::t('app', 'Type'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialStockHistoryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialStockHistoryQuery(get_called_class());
    }

}
