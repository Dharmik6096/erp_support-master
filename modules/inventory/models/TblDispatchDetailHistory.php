<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_dispatch_detail_history".
 *
 * @property int $id
 * @property string $dispatch_detail_code
 * @property string $dispatch_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblDispatchDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['dispatch_detail_code', 'dispatch_code', 'product_code', 'sr_no', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['warranty_period'], 'number'],
            [['created_at', 'updated_at', 'history_created_at', 'warranty_till_date'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'dispatch_detail_code' => Yii::t('app', 'Dispatch Detail Code'),
            'dispatch_code' => Yii::t('app', 'Dispatch Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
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
