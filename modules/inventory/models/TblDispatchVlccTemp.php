<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblProject;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\geo\models\TblStates;
use app\modules\organisation\models\TblLocations;
use app\modules\geo\models\TblDistricts;
use app\modules\inventory\models\TblDispatchDetailVlccTemp;

/**
 * This is the model class for table "tbl_dispatch_vlcc_temp".
 *
 * @property string $dispatch_vlcc_code_temp
 * @property string $project_code
 * @property string $org_master_code
 * @property string $state_code
 * @property string $district_code
 * @property string $vlcc_name
 * @property string $location_code
 * @property string $dispatch_type
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $installation_datetime
 * @property string $installed_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $location_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $vlcc_code
 * @property string $dispatch_datetime
 * @property string $status_datetime
 * @property string $action_by
 * @property string $status
 */
class TblDispatchVlccTemp extends \app\models\ChildModel {

    public $company_code, $party_code, $plant_code, $mcc_code, $org_details, $vlc_name, $vlc_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_vlcc_temp';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_vlcc_code_temp'], 'required'],
                ['dispatch_datetime', 'default', 'value' => date('Y-m-d H:i:s')],
                [['project_code', 'company_code', 'party_code', 'location_code', 'contact_person', 'contact_person_no', 'dispatch_datetime', 'vlcc_name', 'vlcc_code'], 'required', 'on' => 'portalupdate'],
                [['dispatch_vlcc_code_temp', 'project_code', 'org_master_code', 'state_code', 'district_code', 'vlcc_name', 'location_code', 'dispatch_type', 'contact_person', 'contact_person_no', 'installed_by', 'lat_long', 'device_id', 'location_detail', 'created_by', 'updated_by', 'vlcc_code', 'action_by'], 'string'],
                [['installation_datetime', 'created_at', 'updated_at', 'dispatch_datetime', 'status_datetime', 'bmc_code', 'vlcc_name', 'vlcc_code', 'vlc_code', 'vlc_name'], 'safe'],
                [['dispatch_vlcc_code_temp'], 'unique'],
                [['company_code', 'party_code', 'plant_code', 'mcc_code', 'status'], 'safe'],
                [['dispatch_vlcc_code_temp'], 'setVlcDetails', 'skipOnEmpty' => false]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_vlcc_code_temp' => Yii::t('app', 'Dispatch Code'),
            'project_code' => Yii::t('app', 'Project'),
            'org_master_code' => Yii::t('app', 'Org Master'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'vlcc_name' => Yii::t('app', 'VLCC Name'),
            'location_code' => Yii::t('app', 'Location'),
            'dispatch_type' => Yii::t('app', 'Dispatch Type'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No'),
            'installation_datetime' => Yii::t('app', 'Installation Datetime'),
            'installed_by' => Yii::t('app', 'Installed By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'vlcc_code' => Yii::t('app', 'VLCC Code'),
            'dispatch_datetime' => Yii::t('app', 'Dispatch Datetime'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'action_by' => Yii::t('app', 'Action By'),
            'status' => Yii::t('app', 'Status'),
            'dispatch_datetime' => Yii::t('app', 'Date'),
            'org_details' => Yii::t('app', 'Organisation Details'),
        ];
    }

    public function getDispDetail() {
        return $this->find()->where(['contact_person_no' => $this->contact_person_no])->one();
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function setVlcDetails($attribute, $params) {
        if (empty($this->vlcc_code) && !empty($this->vlc_code)) {
            $this->vlcc_code = $this->vlc_code;
        }
        if (empty($this->vlcc_name) && !empty($this->vlc_name)) {
            $this->vlcc_name = $this->vlc_name;
        }
    }

    public function getDetailCode() {
        return $this->hasOne(TblDispatchDetailVlccTemp::className(), ['dispatch_vlcc_code_temp' => 'dispatch_vlcc_code_temp']);
    }

}
