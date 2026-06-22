<?php

namespace app\modules\pms\models;

use Yii;
use app\modules\organisation\models\TblProject;
use app\modules\organisation\models\TblLocations;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\general\models\TblGeneralMaster;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_pms_master".
 *
 * @property string $pms_master_code
 * @property string $project_code
 * @property string $state_code
 * @property string $district_code
 * @property string $plant_code
 * @property string $mcc_code
 * @property string $vlcc_code
 * @property string $vlcc_name
 * @property string $pms_datetime
 * @property string $pms_status
 * @property string $pms_remarks
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $location_code
 * @property string $org_master_code
 * @property string $location_detail
 * @property string $pms_performance
 * @property string $lat_long
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $other1
 * @property string $other2
 * @property string $location_name
 * @property string $approval_status
 * @property string $approval_remarks
 * @property int $update_status
 * @property string $pms_at
 * @property string $entry_type
 */
class TblPmsMaster extends \app\models\ChildModel {

    public $org_details, $company_code, $party_code, $time;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_pms_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['pms_master_code'], 'required'],
                [['pms_master_code', 'project_code', 'state_code', 'district_code', 'plant_code', 'mcc_code', 'vlcc_code', 'vlcc_name', 'pms_status', 'pms_remarks', 'contact_person', 'contact_person_no', 'location_code', 'org_master_code', 'location_detail', 'pms_performance', 'lat_long', 'device_id', 'created_by', 'updated_by', 'other1', 'other2', 'location_name', 'approval_status', 'approval_remarks', 'pms_at', 'entry_type', 'company_code', 'party_code', 'time'], 'safe'],
                [['pms_datetime', 'created_at', 'updated_at'], 'safe'],
                [['update_status'], 'integer'],
                [['pms_master_code'], 'unique'],
                [['entry_type'], 'default', 'value' => 'APPLICATION'],
                [['other1', 'pms_datetime', 'company_code', 'project_code', 'plant_code', 'mcc_code', 'vlcc_code', 'vlcc_name', 'contact_person', 'contact_person_no', 'org_master_code', 'party_code', 'location_code'], 'required', 'on' => ['portalupdate']],
                [['contact_person_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => true, 'on' => ['portalupdate']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'pms_master_code' => Yii::t('app', 'PMS Master Code'),
            'project_code' => Yii::t('app', 'Project'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'plant_code' => Yii::t('app', 'Plant'),
            'mcc_code' => Yii::t('app', 'MCC'),
            'bmc_code' => Yii::t('app', 'BMC'),
            'vlcc_code' => Yii::t('app', 'Vlcc Code'),
            'vlcc_name' => Yii::t('app', 'Vlcc Name'),
            'pms_datetime' => Yii::t('app', 'Date'),
            'pms_status' => Yii::t('app', 'Pms Status'),
            'pms_remarks' => Yii::t('app', 'Remarks'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No.'),
            'location_code' => Yii::t('app', 'Location Code'),
            'org_master_code' => Yii::t('app', 'Org. Name'),
            'org_master_code1' => Yii::t('app', 'Org. Type'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'location_code' => Yii::t('app', 'Location'),
            'pms_performance' => Yii::t('app', 'Performance'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'other1' => Yii::t('app', 'BMC'),
            'other2' => Yii::t('app', 'Other2'),
            'location_name' => Yii::t('app', 'Location Name'),
            'approval_status' => Yii::t('app', 'Approval Status'),
            'approval_remarks' => Yii::t('app', 'Approval Remarks'),
            'update_status' => Yii::t('app', 'Update Status'),
            'pms_at' => Yii::t('app', 'Pms At'),
            'entry_type' => Yii::t('app', 'Entry Type'),
        ];
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getApprovalStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'approval_status']);
    }

    public function getPmsDetails() {
        return $this->hasMany(TblPmsDetail::className(), ['pms_master_code' => 'pms_master_code']);
    }

    public function getCurrentPmsStatus() {
        $data = $this->pmsDetails;
        $status = '';
        if (!empty($data)) {
            $status_codes = array_map(function($e) {
                return $e['pms_status'];
            }, $data);
            $status_codes = array_unique(array_values($status_codes));
            if (count($status_codes) == 1) {
                $this->pms_status = $status_codes[0];
                $status = Yii::$app->general->getGeneralMasterName($status_codes[0]);
            } else {
                $status = 'Processing';
            }
        }
        return $status;
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getOrganisations() {
        $model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($this->orgMasterCode, ['orgMasterType'], 'field_value');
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

    public function getBranchName() {
        $data = $this->pmsDetails;
        $users = [];
        if (!empty($data)) {
            foreach ($data as $value) {
                $usersname = Yii::$app->general->getmultiforeignkey($value->userCode, ['employeeCode', 'branchCode'], 'organisation_name');
                if ($usersname != 'N/A') {
                    $users[] = $usersname;
                }
            }
            $users = array_unique($users);
        }
        return implode(', ', $users);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'created_by']);
    }

}
