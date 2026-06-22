<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_participants".
 *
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
 */
class TblTripParticipants extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_participants';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['contact_person', 'designation', 'mobile_no'], 'required'],
                [['email'], 'email'],
                [['mobile_no'], 'number'],
                [['mobile_no'], 'number', 'min' => 0],
                [['mobile_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false],
                [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'designation', 'mobile_no', 'email', 'device_id', 'created_by', 'updated_by', 'lat_long'], 'string'],
                [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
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
        ];
    }

    public function getRecords() {
        return $this->find()
                        ->where(['trip_transaction_code' => $this->trip_transaction_code])
                        ->all();
    }

}
