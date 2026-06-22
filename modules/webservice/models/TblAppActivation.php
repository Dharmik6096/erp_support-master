<?php

namespace app\modules\webservice\models;

use Yii;
//use webvimark\modules\UserManagement\models\User;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_app_activation".
 *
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
 * @property int $inactive_datetime
 */
class TblAppActivation extends \app\models\ChildModel {

    public $user_code, $org_master_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_activation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['is_block'], 'default', 'value' => 0],
            [['type'], 'required'],
            [['otp_code'], 'integer'],
            [['type', 'sms_sent', 'is_active', 'is_delete', 'is_expired', 'language_code'], 'integer'],
            [['code', 'mobile_no', 'imei_no', 'sms_log', 'token', 'device_id', 'version_no', 'identity_code'], 'string'],
            [['orignating_timestamp', 'posting_timestamp', 'updated_at', 'expired_datetime', 'mobile_details', 'lat_long', 'name', 'vlc_name', 'is_block', 'fcm_token', 'inactive_datetime'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'activation_id' => Yii::t('app', 'Activation ID'),
            'type' => Yii::t('app', 'Type'),
            'code' => Yii::t('app', 'Code'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'imei_no' => Yii::t('app', 'Imei No'),
            'orignating_timestamp' => Yii::t('app', 'Date'),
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
        ];
    }

    public function activationInfo($data) {
        return $this->find()->where(['type' => $this->type, 'token' => $data['token'], 'otp_code' => $this->otp_code, 'is_expired' => 0])->one();
    }

    public function getActiveRecord() {
        return $this->find()->where(['type' => $this->type, 'code' => $this->code, 'token' => $this->token, 'is_active' => 1, 'is_expired' => 0])->count();
    }

    public function getOldRecord($encryptedmobile) {
        return $this->find()->where(['mobile_no' => $encryptedmobile, 'type' => $this->type, 'imei_no' => $this->imei_no, 'is_expired' => 0])->all();
    }

    public function getActiveRecordData() {
        return $this->find()->where(['type' => $this->type, 'code' => $this->code, 'token' => $this->token, 'is_active' => 1, 'is_expired' => 0])->one();
    }

    public function getAllActiveRecordData() {
        return $this->find()->where(['type' => $this->type, 'code' => $this->code, 'token' => $this->token, 'is_active' => 1, 'is_expired' => 0])->all();
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['id' => 'code']);
    }

    public function checkActiveRecordCount() {
        return $this->find()
                        ->where(['or', ['mobile_no' => $this->mobile_no], ['device_id' => $this->device_id]])
                        ->andWhere(['is_active' => 1])
                        ->all();
    }

    public function getActiveUserByMobile() {
        return $this->find()
                        ->where(['code' => $this->code, 'mobile_no' => $this->mobile_no, 'is_active' => 1])
                        ->one();
    }

    public function getTokenBaseData() {
        return $this->find()
                        ->where(['token' => $this->token])
                        ->asArray()
                        ->one();
    }

    public function activationInformation($data) {
        return $this->find()->where(['token' => $data['token'], 'otp_code' => $data['otp_code'], 'is_expired' => 0])->one();
    }

    public function getExistData() {
        return $this->find()
                        ->where(['mobile_no' => $this->mobile_no, 'type' => $this->type, 'is_active' => 1])
                        ->all();
    }

//    public function getBranchCode() {
//        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'code']);
//    }

    public function getLoginData($data) {
        $query = $this->find()->alias('ap')
                ->select(['ap.device_id', 'ap.code', 'ap.fcm_token'])
                ->andWhere(['ap.is_active' => 1, 'ap.type' => $data->app_type, 'ISNULL(ap.is_block,0)' => 0]);
        if ($data->app_type == 1) {
            $model = new User();
            $employee = $data->user_type == 'OTHER' ? 0 : 1;
            $query->join('INNER JOIN', 'user u', 'u.id = ap. code');
            if (!empty($data->project_code) && empty($data->org_master_code) && empty($data->user_code)) {
                $org_master_code = Yii::$app->general->getforeignkey($data->projectCode, 'org_master_code');
                $list = $model->getOrganizationUser($org_master_code, $employee, '', false);
                $query = $query->andWhere(['IN', 'ap.code', array_keys($list)]);
            } else if (!empty($data->org_master_code) && empty($data->user_code)) {
                $list = $model->getOrganizationUser($data->org_master_code, $employee, '', false);
                $query = $query->andWhere(['IN', 'ap.code', array_keys($list)]);
            } else if (!empty($data->user_code)) {
                $query = $query->andWhere(['ap.code' => $data->user_code]);
            }
            if (!empty($data->department_code)) {
                $query->join('INNER JOIN', 'tbl_employee_master em', 'em.employee_code = u.refference_code');
                $query = $query->andWhere(['em.department_code' => $data->department_code]);
            }
            if (!empty($data->user_type)) {
                $query = $query->andWhere(['u.vendor_type' => $data->user_type]);
            }
        } elseif ($data->app_type == 2) {
            $query->join('INNER JOIN', 'tbl_dispatch_vlcc dv', 'dv.contact_person_no = ap. mobile_no');
            if (!empty($data->project_code)) {
                $query = $query->andWhere(['dv.project_code' => $data->project_code]);
            }
            if (!empty($data->org_master_code)) {
                $partyZone = TblOrganisationMaster::find()->select(['org_master_code'])->where(['parent_code_1' => $data->org_master_code]);
                $zoneMcc = TblOrganisationMaster::find()->select(['org_master_code'])->where(['parent_code_1' => $partyZone]);
                $mccBlank = TblOrganisationMaster::find()->select(['org_master_code'])->where(['parent_code_1' => $zoneMcc]);
                $query = $query->andWhere(['or', ['dv.org_master_code' => $data->org_master_code], ['dv.org_master_code' => $partyZone], ['dv.org_master_code' => $zoneMcc], ['dv.org_master_code' => $mccBlank]]);
            }
        }
        return $query->all();
    }

    public function getActiveRecordCustomer() {
        return $this->find()->where(['type' => $this->type, 'token' => $this->token, 'is_active' => 1, 'is_expired' => 0])->one();
    }

}
