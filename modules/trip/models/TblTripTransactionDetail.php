<?php

namespace app\modules\trip\models;

use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_trip_transaction_detail".
 *
 * @property string $trip_transaction_detail_code
 * @property string $trip_transaction_code
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property string $mom
 * @property string $action_taken
 * @property string $action_taken_by
 * @property string $mom_status
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 */
class TblTripTransactionDetail extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_transaction_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_transaction_detail_code'], 'required'],
                [['trip_transaction_detail_code', 'trip_transaction_code', 'trip_detail_code', 'trip_code', 'mom', 'action_taken', 'action_taken_by', 'mom_status', 'device_id', 'created_by', 'updated_by', 'lat_long', 'responsibility'], 'string'],
                [['created_at', 'updated_at'], 'safe'],
                [['trip_transaction_detail_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'trip_transaction_detail_code' => Yii::t('app', 'Trip Transaction Detail Code'),
            'trip_transaction_code' => Yii::t('app', 'Trip Transaction Code'),
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'mom' => Yii::t('app', 'Description'),
            'action_taken' => Yii::t('app', 'Action Taken'),
            'action_taken_by' => Yii::t('app', 'Action Taken By'),
            'mom_status' => Yii::t('app', 'Mom Status'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'responsibility' => Yii::t('app', 'Responsibility'),
        ];
    }

    public function getRecords() {
        return $this->find()
                        ->select(['trip_transaction_detail_code', 'mom', 'responsibility', 'action_taken_by'])
                        ->where(['trip_transaction_code' => $this->trip_transaction_code])
                        ->all();
    }

    public function getUser() {
        return $this->hasOne(User::className(), ['id' => 'action_taken_by']);
    }

}
