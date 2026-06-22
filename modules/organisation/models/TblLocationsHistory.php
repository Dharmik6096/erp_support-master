<?php

namespace app\modules\organisation\models;

use Yii;

/**
 * This is the model class for table "tbl_locations_history".
 *
 * @property int $id
 * @property string $location_code
 * @property string $location_name
 * @property string $state_code
 * @property string $district_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $region_code
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblLocationsHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_locations_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['location_code', 'location_name', 'state_code', 'district_code', 'created_by', 'updated_by', 'region_code', 'operation_type', 'history_created_by'], 'string'],
            [['is_active'], 'integer'],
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
            'location_code' => Yii::t('app', 'Location Code'),
            'location_name' => Yii::t('app', 'Location Name'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'region_code' => Yii::t('app', 'Region Code'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblLocationsHistoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblLocationsHistoryQuery(get_called_class());
    }
}
