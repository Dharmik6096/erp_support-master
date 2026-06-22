<?php

namespace app\modules\usermanagement\models;

use Yii;

/**
 * This is the model class for table "tbl_travel_route".
 *
 * @property string $travel_route_code
 * @property string $start_lat_long
 * @property string $end_lat_long
 * @property string $start_datetime
 * @property string $end_datetime
 * @property string $user_code
 * @property string $actual_km
 * @property string $calculated_km
 * @property string $reference_code
 * @property string $reference_type
 * @property string $device_id
 * @property string $remarks
 * @property string $end_desc
 * @property string $start_desc
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblTravelRoute extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_travel_route';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['travel_route_code'], 'required'],
            [['travel_route_code', 'start_lat_long', 'end_lat_long', 'user_code', 'reference_code', 'reference_type', 'device_id', 'remarks', 'end_desc', 'start_desc', 'created_by', 'updated_by'], 'string'],
            [['start_datetime', 'end_datetime', 'created_at', 'updated_at'], 'safe'],
            [['actual_km', 'calculated_km'], 'number'],
            [['travel_route_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'travel_route_code' => Yii::t('app', 'Travel Route Code'),
            'start_lat_long' => Yii::t('app', 'Start Lat Long'),
            'end_lat_long' => Yii::t('app', 'End Lat Long'),
            'start_datetime' => Yii::t('app', 'Start Datetime'),
            'end_datetime' => Yii::t('app', 'End Datetime'),
            'user_code' => Yii::t('app', 'User Code'),
            'actual_km' => Yii::t('app', 'Actual Km'),
            'calculated_km' => Yii::t('app', 'Calculated Km'),
            'reference_code' => Yii::t('app', 'Reference Code'),
            'reference_type' => Yii::t('app', 'Reference Type'),
            'device_id' => Yii::t('app', 'Device ID'),
            'remarks' => Yii::t('app', 'Remarks'),
            'end_desc' => Yii::t('app', 'End Desc'),
            'start_desc' => Yii::t('app', 'Start Desc'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }
}
