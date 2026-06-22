<?php

namespace app\modules\complaint\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\complaint\models\TblComplaintAssignment;
use app\modules\usermanagement\models\User;
use app\modules\complaint\models\TblComplaint;
use app\modules\inventory\models\TblDispatchDetail;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_complaint_detail".
 *
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblComplaintDetail extends \app\models\ChildModel {

    public $resolve_time, $warranty_period, $warranty_remain, $is_serial_no, $complaint_datetime, $dd_machine_sr_no, $allow_any_serial_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_detail_code'], 'required'],
                [['machine_code', 'complaint_resolved_type', 'status_datetime', 'resolve_time', 'user_code'], 'required', 'on' => 'portalupdate'],
                [['complaint_detail_code', 'complaint_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_by', 'updated_by', 'warranty_till_date'], 'string'],
                [['created_at', 'updated_at', 'complaint_status', 'user_code', 'status_datetime', 'device_id', 'lat_long', 'user_ code', 'complaint_resolved_type', 'physical_damage', 'attachment', 'old_user_code', 'is_approved', 'email', 'amount', 'received', 'old_pass', 'new_pass', 'is_serial_no', 'warranty_till_date', 'resolved_date', 'qc_remarks'], 'safe'],
                [['machine_sr_no'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumberOnly($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
                [['remarks'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
                [['physical_damage'], 'default', 'value' => 0],
                [['is_approved'], 'default', 'value' => 1],
                [['complaint_detail_code'], 'valdiateFields'],
                [['machine_sr_no'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->machineType, 'is_serial_no') == 1;
                }, 'on' => 'portalupdate'],
                [['complaint_type', 'complaint_sub_type', 'spare_require', 'sync_create_timestamp', 'sync_update_timestamp', 'dd_machine_sr_no', 'allow_any_serial_no'], 'safe'],
                [['machine_code'], 'setComplaintType'],
                [['spare_require'], 'default', 'value' => 0],
                [['status_datetime'], 'setResolvedDate']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'complaint_detail_code' => Yii::t('app', 'Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint No.'),
            'machine_code' => Yii::t('app', 'Machine'),
            'machine_sr_no' => Yii::t('app', 'Serial No.'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'complaint_status' => Yii::t('app', 'Status'),
            'user_code' => Yii::t('app', 'User'),
            'status_datetime' => Yii::t('app', 'Status Date'),
            'attachment' => Yii::t('app', 'Sign.'),
            'physical_damage' => Yii::t('app', 'Physical Damage'),
            'old_user_code' => Yii::t('app', 'Old User'),
            'complaint_resolved_type' => Yii::t('app', 'Resolve Type'),
            'resolve_time' => Yii::t('app', 'Time'),
            'complaint_type' => Yii::t('app', 'Complaint Type'),
            'complaint_sub_type' => Yii::t('app', 'Complaint Sub Type'),
            'warranty_period' => Yii::t('app', 'Remaining warranty Period'),
            'qc_remarks' => Yii::t('app', 'QC Remarks'),
        ];
    }

    public function getMachineType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'machine_code']);
    }

    public function getMachineTypes() {
        return $this->hasMany(TblComplaintDetail::className(), ['complaint_code' => 'complaint_code', 'machine_code' => 'machine_code']);
    }

    public function getComplaintDetails() {
        $where = [];
        $where['complaint_code'] = $this->complaint_code;
        if (!empty($this->machine_code)) {
            $where['machine_code'] = $this->machine_code;
        }
        return $this->find()
                        ->where($where)
                        ->all();
    }

    public function getComplaintStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'complaint_status']);
    }

    public function getComplaintDetailData() {
        return $this->find()
                        ->where(['complaint_code' => $this->complaint_code])
                        ->all();
    }

    public function getAssignmentCode() {
        return $this->hasOne(TblComplaintAssignment::className(), ['complaint_detail_code' => 'complaint_detail_code', 'complaint_code' => 'complaint_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getOldUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'old_user_code']);
    }

    public function valdiateFields($attribute, $params) {
        if (!empty($this->oldAttributes)) {
            $this->old_user_code = !empty($this->oldAttributes['user_code']) ? $this->oldAttributes['user_code'] : null;
        }
    }

    public function getComplaintCode() {
        return $this->hasOne(TblComplaint::className(), ['complaint_code' => 'complaint_code']);
    }

    public function getTblComplaintTransaction() {
        return $this->hasMany(TblComplaintTransaction::className(), ['complaint_detail_code' => 'complaint_detail_code']);
    }

    public function getWarrantyTillDate() {
        return $this->hasOne(TblDispatchDetail::className(), ['product_code' => 'machine_code', 'sr_no' => 'machine_sr_no']);
    }

    public function getWarrantyPeriod() {
        $tillDate = Yii::$app->general->getforeignkey($this->warrantyTillDate, 'warranty_till_date');
        if (!empty($tillDate) && ($tillDate != 'N/A')) {
            $ComplaintDate = Yii::$app->general->getforeignkey($this->complaintCode, 'complaint_datetime');
            return !empty($ComplaintDate) && $tillDate >= $ComplaintDate ? ('UW') : 'OW';
        } else {
            return 'N/A';
        }
    }

    public function getWarrantyRemain() {
        $WartillDate = Yii::$app->general->getforeignkey($this->warrantyTillDate, 'warranty_till_date');
        $CompDate = Yii::$app->general->getforeignkey($this->complaintCode, 'complaint_datetime');
        if (!empty($WartillDate) && ($WartillDate != 'N/A') && !empty($CompDate) && ($CompDate != 'N/A')) {
            $Date = date_create(date('Y-m-d', strtotime($CompDate)));
            if (date_create(date('Y-m-d', strtotime($WartillDate))) < $Date) {
                return '0 Days';
            } else {
                $tillDate = date_create(date('Y-m-d', strtotime($WartillDate)));
                $diff = date_diff($tillDate, $Date);
                $difference = $diff->format("%a");
                return $difference . ' ' . Yii::t('app', 'Days');
            }
        } else {
            return 'N/A';
        }
    }

    public function getComplaintType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'complaint_type']);
    }

    public function getComplaintSubType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'complaint_sub_type']);
    }

    public function getMachineSrNo($machine_code) {
        $data = $this->find()
                ->select(['machine_sr_no'])
                ->where(['machine_code' => $machine_code])
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'machine_sr_no', 'machine_sr_no');
        }
        return $value;
    }

    public function setComplaintType($attribute, $params) {
        if (!empty($this->machine_code)) {
            $comp_type = Yii::$app->general->getforeignkey($this->machineType, 'parent_id');
            $this->complaint_type = $comp_type != 'N/A' ? $comp_type : NULL;
        }
    }

    public function setResolvedDate($attribute, $params) {
        if ($this->complaint_status == Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved')) {
            if (!empty($this->status_datetime) && empty($this->resolved_date)) {
                $this->resolved_date = $this->status_datetime;
            }
        }
    }

}
