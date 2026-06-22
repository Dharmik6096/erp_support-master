<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_app_activation_history".
 *
 * @property int $id
 * @property int $activation_id
 * @property int $type
 * @property string $code
 * @property string $mobile_no
 * @property string $imei_no
 * @property string $orignating_timestamp
 * @property string $posting_timestamp
 * @property int $sms_sent
 * @property string $sms_log
 * @property string $otp_code
 * @property string $token
 * @property int $is_active
 * @property int $is_delete
 * @property string $updated_at
 * @property int $is_expired
 * @property string $expired_datetime
 * @property string $device_id
 * @property string $version_no
 * @property string $identity_code
 * @property int $language_code
 * @property string $lat_long
 * @property string $mobile_details
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $inactive_datetime
 * @property string $inactive_datetime
 */
class TblAppActivationHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_activation_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['activation_id', 'type', 'sms_sent', 'is_active', 'is_delete', 'is_expired', 'language_code'], 'integer'],
            [['type'], 'required'],
            [['code', 'mobile_no', 'imei_no', 'sms_log', 'otp_code', 'token', 'device_id', 'version_no', 'identity_code', 'lat_long', 'mobile_details', 'operation_type', 'history_created_by'], 'string'],
            [['orignating_timestamp', 'posting_timestamp', 'updated_at', 'expired_datetime', 'history_created_at', 'is_block', 'fcm_token','inactive_datetime'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'type' => Yii::t('app', 'Type'),
            'code' => Yii::t('app', 'Code'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'imei_no' => Yii::t('app', 'Imei No'),
            'orignating_timestamp' => Yii::t('app', 'Orignating Timestamp'),
            'posting_timestamp' => Yii::t('app', 'Posting Timestamp'),
            'sms_sent' => Yii::t('app', 'Sms Sent'),
            'sms_log' => Yii::t('app', 'Sms Log'),
            'otp_code' => Yii::t('app', 'Otp Code'),
            'token' => Yii::t('app', 'Token'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_delete' => Yii::t('app', 'Is Delete'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'is_expired' => Yii::t('app', 'Is Expired'),
            'expired_datetime' => Yii::t('app', 'Expired Datetime'),
            'device_id' => Yii::t('app', 'Device ID'),
            'version_no' => Yii::t('app', 'Version No'),
            'identity_code' => Yii::t('app', 'Identity Code'),
            'language_code' => Yii::t('app', 'Language Code'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'mobile_details' => Yii::t('app', 'Mobile Details'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblAppActivationHistaoryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblAppActivationHistaoryQuery(get_called_class());
    }

}
