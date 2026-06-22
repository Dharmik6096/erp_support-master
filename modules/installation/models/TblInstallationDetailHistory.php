<?php

namespace app\modules\installation\models;

use Yii;

/**
 * This is the model class for table "tbl_installation_detail_history".
 *
 * @property int $id
 * @property string $inst_detail_code
 * @property string $installation_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $warranty_start_date
 * @property string $warranty_end_date
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $device_id
 * @property string $lat_long
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblInstallationDetailHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_installation_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['inst_detail_code', 'installation_code', 'product_code', 'sr_no', 'remarks', 'created_by', 'updated_by', 'device_id', 'lat_long', 'operation_type', 'history_created_by'], 'safe'],
            [['warranty_period'], 'safe'],
            [['warranty_start_date', 'warranty_end_date', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'inst_detail_code' => Yii::t('app', 'Inst Detail Code'),
            'installation_code' => Yii::t('app', 'Installation Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'warranty_start_date' => Yii::t('app', 'Warranty Start Date'),
            'warranty_end_date' => Yii::t('app', 'Warranty End Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'device_id' => Yii::t('app', 'Device ID'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
