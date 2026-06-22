<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_request_history".
 *
 * @property int $id
 * @property string $trip_code
 * @property string $user_code
 * @property string $status
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $from_date
 * @property string $to_date
 * @property string $remarks
 * @property string $purpose
 * @property string $status_remarks
 * @property string $travelling_mode
 * @property string $advance_amount
 * @property string $region_code
 * @property int $trip_no
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblTripRequestHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_request_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['trip_code', 'user_code', 'status', 'device_id', 'created_by', 'updated_by', 'lat_long', 'remarks', 'purpose', 'status_remarks', 'travelling_mode', 'region_code', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'from_date', 'to_date', 'history_created_at'], 'safe'],
            [['advance_amount', 'approved_by', 'budget_amount'], 'safe'],
            [['trip_no'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'status' => Yii::t('app', 'Status'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'purpose' => Yii::t('app', 'Purpose'),
            'status_remarks' => Yii::t('app', 'Status Remarks'),
            'travelling_mode' => Yii::t('app', 'Travelling Mode'),
            'budget_amount' => Yii::t('app', 'Budget Amount'),
            'advance_amount' => Yii::t('app', 'Advance Amount'),
            'region_code' => Yii::t('app', 'Region Code'),
            'trip_no' => Yii::t('app', 'Trip No'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
