<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblProject;
use app\modules\geo\models\TblStates;
use app\modules\organisation\models\TblLocations;
use app\modules\geo\models\TblDistricts;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_dispatch_vlcc".
 *
 * @property string $dispatch_vlcc_code
 * @property string $project_code
 * @property string $org_master_code
 * @property string $state_code
 * @property string $district_code
 * @property string $vlcc_name
 * @property string $location_code
 * @property int $dispatch_type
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
 * @property string $bmc_code
 */
class TblDispatchVlcc extends \app\models\ChildModel {

    public $company_code, $party_code, $plant_code, $mcc_code, $org_details;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_vlcc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['project_code', 'company_code', 'party_code', 'location_code', 'contact_person', 'contact_person_no', 'dispatch_datetime'], 'required', 'on' => ['create', 'portalupdate']],
            [['dispatch_type'], 'required', 'on' => ['create']],
            [['contact_person'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'portalupdate']],
            [['vlcc_name', 'vlcc_code'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'portalupdate']],
            [['contact_person_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['create', 'portalupdate']],
            [['dispatch_vlcc_code', 'project_code', 'org_master_code', 'state_code', 'dispatch_type', 'district_code', 'vlcc_name', 'location_code', 'contact_person', 'contact_person_no', 'installed_by', 'lat_long', 'device_id', 'location_detail', 'created_by', 'updated_by', 'bmc_code'], 'string'],
            [['installation_datetime', 'created_at', 'updated_at', 'vlcc_code', 'dispatch_datetime', 'mcc_code', 'plant_code', 'bmc_code', 'company_code', 'party_code'], 'safe'],
            [['dispatch_vlcc_code', 'contact_person_no'], 'unique', 'message' => Yii::t('app/validation', '{attribute} has already been taken.'),],
            [['vlcc_code'], 'string', 'max' => 15],
            [['contact_person_no'], 'string', 'max' => 100, 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_vlcc_code' => 'Dispatch Vlcc Code',
            'project_code' => 'Project',
            'org_master_code' => 'Organisation',
            'state_code' => 'State',
            'district_code' => 'District',
            'vlcc_name' => 'Vlcc Name',
            'location_code' => 'Location',
            'dispatch_type' => 'Dispatch Type',
            'contact_person' => 'Contact Person',
            'contact_person_no' => 'Contact Person No',
            'installation_datetime' => 'Installation Date',
            'installed_by' => 'Installed By',
            'lat_long' => 'Lat Long',
            'device_id' => 'Device ID',
            'location_detail' => 'Location Detail',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'org_details' => Yii::t('app', 'Organisation Details'),
            'dispatch_datetime' => Yii::t('app', 'Date'),
            'bmc_code' => Yii::t('app', 'BMC Code'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchVlccQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblDispatchVlccQuery(get_called_class());
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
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

    public function getDispatchType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'dispatch_type']);
    }

    public function getDispDetail() {
        return $this->find()->where(['contact_person_no' => $this->contact_person_no])->one();
    }

    public function getDispatchDetail() {
        return $this->hasOne(TblDispatchDetailVlcc::className(), ['dispatch_vlcc_code' => 'dispatch_vlcc_code']);
    }

}
