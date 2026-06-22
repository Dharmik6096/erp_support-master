<?php

namespace app\modules\installation\models;

use Yii;
use app\modules\inventory\models\TblDispatchVlcc;

/**
 * This is the model class for table "tbl_installation_request".
 *
 * @property int $installation_request_code
 * @property string $activation_id
 * @property string $other_contact_person_name
 * @property string $other_contact_no
 * @property string $mobile_no
 * @property string $site_ready
 * @property string $device_ready
 * @property string $remarks
 * @property string $installation_date
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblInstallationRequest extends \app\models\ChildModel {

    public $machine_sr_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_installation_request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['activation_id', 'other_contact_person_name', 'other_contact_no', 'mobile_no', 'remarks', 'created_by', 'updated_by'], 'string'],
            [['installation_date', 'created_at', 'updated_at', 'activation_id', 'machine_sr_no', 'site_ready', 'device_ready'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'installation_request_code' => Yii::t('app', 'Installation Request Code'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'other_contact_person_name' => Yii::t('app', 'Other Contact Person Name'),
            'other_contact_no' => Yii::t('app', 'Other Contact No'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'site_ready' => Yii::t('app', 'Site Ready'),
            'device_ready' => Yii::t('app', 'Device Ready'),
            'remarks' => Yii::t('app', 'Remarks'),
            'installation_date' => Yii::t('app', 'Installation Date'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblInstallationRequestQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblInstallationRequestQuery(get_called_class());
    }

    public function getDispatchVlcCode() {
        return $this->hasOne(TblDispatchVlcc::className(), ['contact_person_no' => 'mobile_no']);
    }

}
