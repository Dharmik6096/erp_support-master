<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_participants_history".
 *
 * @property int $id
 * @property int $trip_participants_code
 * @property string $trip_transaction_code
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property string $contact_person
 * @property string $designation
 * @property string $mobile_no
 * @property string $email
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $history_created_at
 * @property string $history_created_by
 * @property string $operation_type
 */
class TblTripParticipantsHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_participants_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_participants_code'], 'integer'],
                [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'designation', 'mobile_no', 'email', 'device_id', 'created_by', 'updated_by', 'lat_long', 'history_created_by', 'operation_type'], 'string'],
                [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'trip_participants_code' => Yii::t('app', 'Trip Participants Code'),
            'trip_transaction_code' => Yii::t('app', 'Trip Transaction Code'),
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'designation' => Yii::t('app', 'Designation'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'email' => Yii::t('app', 'Email'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
        ];
    }

}
