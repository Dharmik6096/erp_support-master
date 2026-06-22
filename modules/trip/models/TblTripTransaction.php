<?php

namespace app\modules\trip\models;

use Yii;
use app\modules\trip\models\TblTripTransactionDetail;
use app\modules\trip\models\TblTripParticipants;
use DateTime;

/**
 * This is the model class for table "tbl_trip_transaction".
 *
 * @property string $trip_transaction_code
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property string $contact_person
 * @property string $mobile_no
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
 * @property string $email
 */
class TblTripTransaction extends \app\models\ChildModel {

    public $time, $to_time;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['purpose', 'location_detail', 'meeting_date', 'time'], 'required'],
                [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'mobile_no', 'designation_code', 'purpose', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_by', 'updated_by', 'lat_long'], 'string'],
                [['created_at', 'updated_at', 'location_detail', 'email', 'meeting_date', 'time', 'contact_person', 'mobile_no', 'designation_code', 'meeting_to_date'], 'safe'],
                [['mobile_no'], 'number'],
                [['trip_transaction_code'], 'unique'],
                [['email'], 'email'],
                [['mobile_no'], 'number', 'min' => 0],
                [['mobile_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false],
                [['to_time'], 'validateTime'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'trip_transaction_code' => Yii::t('app', 'Trip Transaction Code'),
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'designation_code' => Yii::t('app', 'Designation'),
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
            'time' => Yii::t('app', 'From Time'),
            'to_time' => Yii::t('app', 'To Time'),
        ];
    }

    public function getTripDetailCode() {
        return $this->hasOne(TblTripDetail::className(), ['trip_detail_code' => 'trip_detail_code']);
    }

    public function getTripTxnDetailCode() {
        return $this->hasMany(TblTripTransactionDetail::className(), ['trip_transaction_code' => 'trip_transaction_code']);
    }

    public function getTripParticipantCode() {
        return $this->hasMany(TblTripParticipants::className(), ['trip_transaction_code' => 'trip_transaction_code']);
    }

    public function validateTime($attribute, $params) {
        if (!empty($this->time) && !empty($this->to_time)) {
            $from_time = new DateTime($this->time);
            $to_time = new DateTime($this->to_time);
            if ($from_time >= $to_time) {
                $this->addError($attribute, Yii::t('app/validation', 'To Time must be greater then From Time.'));
                return false;
            }
        }
    }

}
