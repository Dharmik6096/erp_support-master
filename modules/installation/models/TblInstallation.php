<?php

namespace app\modules\installation\models;

use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblProject;
use app\modules\usermanagement\models\User;
use app\modules\general\models\TblGeneralMaster;
use app\modules\inventory\models\TblDispatchVlcc;
use app\modules\organisation\models\TblLocations;

/**
 * This is the model class for table "tbl_installation".
 *
 * @property string $installation_code
 * @property string $project_code
 * @property string $org_master_code
 * @property string $vlcc_detail
 * @property string $installation_datetime
 * @property string $contact_person
 * @property string $mobile_no
 * @property string $state_code
 * @property string $district_code
 * @property string $remarks
 * @property int $status
 * @property string $location_detail
 * @property string $device_id
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $installation_type
 */
class TblInstallation extends \app\models\ChildModel {

    public $plant_code, $mcc_code, $org_details, $org_master_code1, $attachment, $company_code, $party_code, $time;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_installation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['update_status'], 'default', 'value' => 0],
                [['installation_code'], 'required'],
                [['installation_datetime', 'project_code', 'company_code', 'party_code', 'contact_person', 'mobile_no', 'vlcc_detail', 'installation_datetime', 'location_code', 'time'], 'required', 'on' => ['portalupdate', 'create_inst']],
                [['installation_code', 'project_code', 'org_master_code', 'vlcc_detail', 'contact_person', 'mobile_no', 'state_code', 'district_code', 'remarks', 'location_detail', 'device_id', 'user_code', 'created_by', 'updated_by', 'lat_long'], 'string'],
                [['installation_datetime', 'created_at', 'updated_at', 'plant_code', 'mcc_code', 'org_details', 'other1', 'other2', 'installation_type', 'user_code', 'attachment', 'email', 'company_code', 'party_code', 'approval_status', 'approval_remarks', 'update_status', 'vlcc_code', 'location_code', 'entry_type', 'time'], 'safe'],
                [['status'], 'integer'],
                [['installation_code'], 'unique'],
                [['installation_code'], 'setFields'],
                [['installation_type'], 'default', 'value' => '0'],
                [['email'], function ($attribute, $params) {
                    Yii::$app->general->validateEmail($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => ['portalupdate', 'create_inst']],
                [['approval_status'], 'required', 'on' => 'approve_installation'],
                [['installation_code'], 'setStatus', 'except' => ['approve_installation', 'portalupdate']],
                [['entry_type'], 'default', 'value' => 'APPLICATION'],
                [['party_code'], 'validateOther2'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'installation_code' => Yii::t('app', 'Installation No.'),
            'project_code' => Yii::t('app', 'Project Name'),
            'org_master_code' => Yii::t('app', 'Org. Name'),
            'org_master_code1' => Yii::t('app', 'Org. Type'),
            'vlcc_detail' => Yii::t('app', 'VLCC Name'),
            'installation_datetime' => Yii::t('app', 'Date'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'state_code' => Yii::t('app', 'State Name'),
            'district_code' => Yii::t('app', 'District Name'),
            'remarks' => Yii::t('app', 'Remarks'),
            'status' => Yii::t('app', 'Status'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'device_id' => Yii::t('app', 'Device ID'),
            'user_code' => Yii::t('app', 'Installed By'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'org_details' => Yii::t('app', 'Organization Details'),
            'other1' => Yii::t('app', 'BMC'),
            'other2' => Yii::t('app', 'Other Two'),
            'installation_type' => Yii::t('app', 'Type'),
            'attachment' => Yii::t('app', 'Image'),
            'email' => Yii::t('app', 'Email(Comma Separated)'),
            'vlcc_code' => Yii::t('app', 'VLCC Code'),
            'approval_status' => Yii::t('app', 'Approval Status'),
            'approval_remarks' => Yii::t('app', 'Approval Remarks'),
            'location_code' => Yii::t('app', 'Location'),
        ];
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getOrganisationMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function setFields($attribute, $params) {
        $status = true;
        $org_code = $this->org_master_code;
        if (!empty($this->mcc_code)) {
            $this->org_master_code = $this->mcc_code;
            $data = $this->organisationMasterCode;
            if (!empty($data)) {
                $org_code = $this->mcc_code;
                $status = false;
            }
        }
        if (!empty($this->plant_code) && $status == true) {
            $this->org_master_code = $this->plant_code;
            $data = $this->organisationMasterCode;
            if (!empty($data)) {
                $org_code = $this->plant_code;
                $status = false;
            }
        }
        $this->org_master_code = $org_code;
    }

    public function getOrganisations() {
        $model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($this->organisationMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $this->org_master_code;
        $data = $model->getSequenceData($child_type, $child_code);
        $str = '';
        if (!empty($data)) {
            $i = 1;
            $count = count($data);
            foreach ($data as $key => $value) {
                $str .= '<span class="height-20"><b>' . Yii::t('app', $key) . '</b>:: ' . $value . '</span>';
                if ($i != $count) {
                    $str .= '</br>';
                }
            }
        }
        return $str;
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getInstallStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status']);
    }

    public function setStatus() {
        $this->approval_status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
    }

    public function getApprovalStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'approval_status']);
    }

    public function getUserUpdate() {
        return $this->hasOne(User::className(), ['user_code' => 'updated_by']);
    }

    public function getDispDetail() {
        return $this->hasOne(TblDispatchVlcc::className(), ['project_code' => 'project_code', 'org_master_code' => 'org_master_code', 'contact_person_no' => 'mobile_no', 'vlcc_code' => 'vlcc_code']);
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function validateOther2($attribute, $params) {
        $orgModel = new TblOrganisationMaster();
        $orgModel->org_master_code = $this->party_code;
        $this->other2 = trim($this->other2);
        if (1 == Yii::$app->general->getforeignkey($orgModel->organisationCode, 'status') && (isset($this->other2) && $this->other2 == '')) {
            $this->addError('other2', Yii::t('app/validation', 'SIM No. cannot be blank.'));
        }
    }

    public function getCompanyCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'company_code']);
    }

    public function getPartyCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'party_code']);
    }

}
