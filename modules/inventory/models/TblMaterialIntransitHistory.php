<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_material_intransit_history".
 *
 * @property int $id
 * @property int $intransit_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $type
 * @property string $from_org_master_code
 * @property string $to_org_master_code
 * @property string $from_user_code
 * @property string $to_user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblMaterialIntransitHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_intransit_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['intransit_code'], 'safe'],
            [['intransit_code', 'qty', 'type', 'invoice_no', 'dispatch_date', 'is_tag', 'spare_tag_no'], 'safe'],
            [['product_code', 'sr_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at', 'remarks', 'lat_long', 'device_id', 'grep_no', 'password'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'intransit_code' => Yii::t('app', 'Intransit Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'qty' => Yii::t('app', 'Qty'),
            'type' => Yii::t('app', 'Type'),
            'from_org_master_code' => Yii::t('app', 'From Org Master Code'),
            'to_org_master_code' => Yii::t('app', 'To Org Master Code'),
            'from_user_code' => Yii::t('app', 'From User Code'),
            'to_user_code' => Yii::t('app', 'To User Code'),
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
     * @return TblMaterialIntransitHistoryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialIntransitHistoryQuery(get_called_class());
    }

}
