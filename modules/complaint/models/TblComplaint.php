<?php

namespace app\modules\complaint\models;

use Yii;
use app\modules\organisation\models\TblProject;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\general\models\TblGeneralMaster;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblLocations;
use app\modules\usermanagement\models\User;
use app\modules\webservice\models\TblAppActivation;

/**
 * This is the model class for table "tbl_complaint".
 *
 * @property string $complaint_code
 * @property string $project_code
 * @property string $state_code
 * @property string $district_code
 * @property string $location_code
 * @property string $plant_code
 * @property string $mcc_code
 * @property string $vlcc_name
 * @property string $complaint_datetime
 * @property string $complaint_type
 * @property string $complaint_status
 * @property string $complaint_remarks
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblComplaint extends \app\models\ChildModel {

    public $time, $company_code, $party_code, $org_details, $user_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['update_status'], 'default', 'value' => 0],
                [['complaint_code'], 'required'],
                [['project_code', 'company_code', 'party_code', 'location_code', 'time', 'contact_person', 'contact_person_no', 'complaint_datetime', 'vlcc_name', 'complaint_at'], 'required', 'on' => 'create'],
                [['project_code', 'company_code', 'party_code', 'location_code', 'vlcc_name', 'complaint_at', 'contact_person', 'contact_person_no'], 'required', 'on' => 'portalupdate'],
                [['company_code', 'party_code', 'plant_code', 'mcc_code', 'complaint_code', 'project_code', 'state_code', 'district_code', 'plant_code', 'mcc_code', 'vlcc_name', 'complaint_status', 'complaint_remarks', 'contact_person', 'contact_person_no', 'created_by', 'updated_by'], 'string'],
                [['complaint_datetime', 'created_at', 'updated_at', 'other1', 'other2', 'time', 'org_master_code', 'company_code', 'party_code', 'plant_code', 'mcc_code', 'lat_long', 'device_id', 'location_detail', 'location_code', 'vlcc_code', 'email', 'approval_status', 'approval_remarks', 'update_status', 'complaint_at', 'entry_type', 'sync_create_timestamp', 'sync_update_timestamp', 'final_status', 'final_status_from', 'final_status_by', 'final_status_at', 'final_status_remarks'], 'safe'],
//            [['contact_person'], function ($attribute, $params) {
//            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//        }, 'skipOnEmpty' => false, 'on' => 'create'],
//            [['vlcc_name'], function ($attribute, $params) {
//            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//        }, 'skipOnEmpty' => false, 'on' => 'create'],
            [['complaint_remarks'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
                [['contact_person_no'], function ($attribute, $params) {
                    Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
//            [['other1'], function ($attribute, $params) {
//            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//        }, 'skipOnEmpty' => false],
            [['vlcc_name', 'other1'], 'string', 'max' => 255],
                [['vlcc_code'], 'string', 'max' => 100],
                [['email'], function ($attribute, $params) {
                    Yii::$app->general->validateEmail($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'portalupdate'],
                [['complaint_code'], 'setStatus', 'except' => ['approve_complaint', 'portalupdate']],
                [['approval_status'], 'required', 'on' => 'approve_complaint'],
                [['entry_type'], 'default', 'value' => 'APPLICATION']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'complaint_code' => Yii::t('app', 'Complaint No.'),
            'project_code' => Yii::t('app', 'Project'),
            'state_code' => Yii::t('app', 'State'),
            'location_code' => Yii::t('app', 'Location'),
            'district_code' => Yii::t('app', 'District'),
            'plant_code' => Yii::t('app', 'Plant'),
            'mcc_code' => Yii::t('app', 'MCC'),
            'vlcc_name' => Yii::t('app', 'VLCC Name'),
            'complaint_datetime' => Yii::t('app', 'Date'),
            'complaint_status' => Yii::t('app', 'Status'),
            'complaint_remarks' => Yii::t('app', 'Complaint Remarks'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'other1' => Yii::t('app', 'BMC'),
            'other2' => Yii::t('app', 'Other 2'),
            'company_code' => Yii::t('app', 'Company'),
            'party_code' => Yii::t('app', 'Party'),
            'plant_code' => Yii::t('app', 'Plant'),
            'mcc_code' => Yii::t('app', 'MCC'),
            'org_master_code' => Yii::t('app', 'Org. Name'),
            'org_master_code1' => Yii::t('app', 'Org. Type'),
            'vlcc_code' => Yii::t('app', 'Vlcc Code'),
            'email' => Yii::t('app', 'Email(Comma Separated)'),
            'user_code' => Yii::t('app', 'User'),
            'approval_status' => Yii::t('app', 'Approval Status'),
            'approval_remarks' => Yii::t('app', 'Approval Remarks'),
            'final_status_remarks' => Yii::t('app', 'Close Remarks'),
            'final_status' => Yii::t('app', 'Close Status'),
            'final_status_from' => Yii::t('app', 'Close Status From'),
            'final_status_by' => Yii::t('app', 'Close Status By'),
            'final_status_at' => Yii::t('app', 'Close Status At'),
        ];
    }

    public function getPlantCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'plant_code']);
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getMccCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'mcc_code']);
    }

    public function getComplaint() {
        return $this->find()
                        ->where(['complaint_code' => $this->complaint_code])
                        ->one();
    }

    public function getComplaintStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'complaint_status']);
    }

    public function getComplaintDetails() {
        return $this->hasMany(TblComplaintDetail::className(), ['complaint_code' => 'complaint_code']);
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getCurrentCompaintStatus() {
        $data = $this->complaintDetails;
        $status = '';
        if (!empty($data)) {
            $status_codes = array_map(function($e) {
                return $e['complaint_status'];
            }, $data);
            $status_codes = array_unique(array_values($status_codes));
            if (count($status_codes) == 1) {
                $this->complaint_status = $status_codes[0];
                $status = Yii::$app->general->getforeignkey($this->complaintStatus, 'field_value');
//                $status = Yii::$app->general->getGeneralMasterName($status_codes[0]);
            } else {
                $status = 'Processing';
            }
        }
        return $status;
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

    public function setEmail() {
        $email_address = $this->email;
        if (empty($email_address)) {
            $details = $this->complaintDetails;
            if (!empty($details)) {
                $email = array_map(function($e) {
                    return $e['email'];
                }, $details);
                $email = array_unique(array_values($email));
                $email_address = implode(',', $email);
            }
        }
        return $email_address;
    }

    public function getComplaintUsers() {
        $data = $this->complaintDetails;
        $users = [];
        if (!empty($data)) {
            foreach ($data as $value) {
                $usersname = Yii::$app->general->getforeignkey($value->userCode, 'name');
                if ($usersname != 'N/A') {
                    $users[] = $usersname;
                }
            }
            $users = array_unique($users);
        }
        return implode(', ', $users);
    }

    public function getBranchName() {
        $data = $this->complaintDetails;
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

    public function setStatus() {
        $this->approval_status = (!empty($this->approval_status) && $this->approval_status != '717') ? $this->approval_status : Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
    }

    public function getApprovalStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'approval_status']);
    }

    public function getUserUpdate() {
        return $this->hasOne(User::className(), ['user_code' => 'updated_by']);
    }

    public function getComplaintAt() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'complaint_at']);
    }

    public function setChildTable(&$model, &$childModel, &$deleteModel) {
        if (!empty($model->approvalStatus) && strtolower($model->approvalStatus->field_value) == 'rejected') {
            $trModel = TblComplaintTransaction::find()->where(['complaint_code' => $model->complaint_code])->all();
            foreach ($trModel as $detailData) {
                $historyModel = new TblComplaintTransactionHistory();
                Yii::$app->operation->history($detailData, $historyModel, 'DELETE');
                $childModel[] = $historyModel;
                $deleteModel[] = $detailData;
            }
        }
        if (!empty($model->complaint_status) && $model->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved')) {
            $model->final_status = '';
            $model->final_status_from = '';
            $model->final_status_by = '';
            $model->final_status_at = '';
            $model->final_status_remarks = '';
        }
    }

    public function getUserCreate() {
        return $this->hasOne(User::className(), ['user_code' => 'created_by']);
    }

    public function getUserStatusBy() {
        return $this->hasOne(User::className(), ['user_code' => 'final_status_by']);
    }

    public function getAppStatusBy() {
        return $this->hasOne(TblAppActivation::className(), ['activation_id' => 'final_status_by'])->onCondition(['tbl_app_activation.type' => 2]);
    }

}
