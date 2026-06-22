<?php

namespace app\modules\travel\models;

use Yii;

/**
 * This is the model class for table "tbl_travel_history".
 *
 * @property int $id
 * @property string $travel_code
 * @property string $start_datetime
 * @property string $device_id
 * @property string $job_id
 * @property string $job_type
 * @property string $vehicle_type
 * @property string $user_code
 * @property string $start_lat_long
 * @property string $end_lat_long
 * @property string $end_datettime
 * @property string $remarks
 * @property string $assign_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblTravelHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_travel_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['travel_code', 'device_id', 'job_id', 'job_type', 'vehicle_type', 'user_code', 'start_lat_long', 'end_lat_long', 'remarks', 'assign_by', 'operation_type', 'history_created_by'], 'string'],
            [['start_datetime', 'end_datettime', 'history_created_at', 'start_date_time', 'end_date_time'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'travel_code' => 'Travel Code',
            'start_datetime' => 'Start Datetime',
            'device_id' => 'Device ID',
            'job_id' => 'Job ID',
            'job_type' => 'Job Type',
            'vehicle_type' => 'Vehicle Type',
            'user_code' => 'User Code',
            'start_lat_long' => 'Start Lat Long',
            'end_lat_long' => 'End Lat Long',
            'end_datettime' => 'End Datettime',
            'remarks' => 'Remarks',
            'assign_by' => 'Assign By',
            'history_created_at' => 'History Created At',
            'operation_type' => 'Operation Type',
            'history_created_by' => 'History Created By',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblTravelHistoryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblTravelHistoryQuery(get_called_class());
    }

}
