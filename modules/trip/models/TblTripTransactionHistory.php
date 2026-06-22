<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_transaction_history".
 *
 * @property int $id
 * @property string $trip_transaction_code
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property string $contact_person
 * @property string $mobile_no
 * @property string $email
 * @property string $designation_code
 * @property string $purpose
 * @property string $remarks
 * @property string $meeting_note
 * @property string $user_code
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $location_detail
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblTripTransactionHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_transaction_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['trip_transaction_code'], 'safe'],
            [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'mobile_no', 'email', 'designation_code', 'purpose', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_by', 'updated_by', 'lat_long', 'location_detail', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'trip_transaction_code' => Yii::t('app', 'Trip Transaction Code'),
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'email' => Yii::t('app', 'Email'),
            'designation_code' => Yii::t('app', 'Designation Code'),
            'purpose' => Yii::t('app', 'Purpose'),
            'remarks' => Yii::t('app', 'Remarks'),
            'meeting_note' => Yii::t('app', 'Meeting Note'),
            'user_code' => Yii::t('app', 'User Code'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
