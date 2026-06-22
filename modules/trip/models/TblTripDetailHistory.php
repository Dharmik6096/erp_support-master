<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_detail_history".
 *
 * @property int $id
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property int $is_visited
 * @property string $org_master_code
 * @property string $from_date
 * @property string $to_date
 * @property string $remarks
 * @property string $meeting_note
 * @property string $user_code
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $purpose
 * @property string $priority
 * @property string $substitute
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblTripDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_detail_code', 'trip_code', 'org_master_code', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_by', 'updated_by', 'lat_long', 'purpose', 'priority', 'substitute', 'operation_type', 'history_created_by', 'party_type', 'region_code', 'travelling_mode'], 'safe'],
                [['is_visited'], 'safe'],
                [['from_date', 'to_date', 'created_at', 'updated_at', 'history_created_at', 'status', 'status_remarks', 'approved_by'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'is_visited' => Yii::t('app', 'Is Visited'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'meeting_note' => Yii::t('app', 'Meeting Note'),
            'user_code' => Yii::t('app', 'User Code'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'purpose' => Yii::t('app', 'Purpose'),
            'priority' => Yii::t('app', 'Priority'),
            'substitute' => Yii::t('app', 'Substitute'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
