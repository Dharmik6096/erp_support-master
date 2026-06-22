<?php

namespace app\modules\trip\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblRegions;
use app\modules\general\models\TblGeneralMaster;
use app\modules\expense\models\TblExpenseFor;
use app\modules\usermanagement\models\User;
use app\modules\expense\models\TblExpenseMaster;
use app\modules\organisation\models\TblProposedParty;

/**
 * This is the model class for table "tbl_trip_request".
 *
 * @property string $trip_code
 * @property string $user_code
 * @property string $status
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $from_date
 * @property string $to_date
 * @property string $remarks
 * @property string $purpose
 * @property string $status_remarks
 * @property string $travelling_mode
 * @property string $advance_amount
 * @property string $region_code
 * @property string $trip_no
 * @property string $approved_by
 */
class TblTripRequest extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['from_date', 'to_date', 'travelling_mode', 'purpose', 'region_code'], 'required'],
                [['status'], 'required', 'on' => 'ApproveStatus'],
                [['trip_code', 'user_code', 'status', 'device_id', 'created_by', 'updated_by', 'lat_long', 'remarks', 'purpose', 'status_remarks', 'travelling_mode'], 'string'],
                [['created_at', 'updated_at', 'from_date', 'to_date', 'region_code', 'trip_no', 'approved_by', 'approval_authority', 'data_lock', 'budget_amount'], 'safe'],
                [['advance_amount', 'budget_amount'], 'number'],
                [['advance_amount', 'budget_amount'], 'default', 'value' => 0],
                [['trip_code'], 'unique'],
                [['to_date'], 'validateToDate'],
                [['from_date', 'to_date'], 'validateTrip'],
                [['data_lock'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'trip_code' => Yii::t('app', 'Trip Code'),
            'user_code' => Yii::t('app', 'User'),
            'status' => Yii::t('app', 'Status'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'purpose' => Yii::t('app', 'Purpose'),
            'status_remarks' => Yii::t('app', 'Status Remarks'),
            'travelling_mode' => Yii::t('app', 'Travelling Mode'),
            'advance_amount' => Yii::t('app', 'Advance Amount'),
            'budget_amount' => Yii::t('app', 'Budget Amount'),
            'trip_no' => Yii::t('app', 'User Trip No'),
            'region_code' => Yii::t('app', 'Region'),
            'approval_authority' => Yii::t('app', 'Approval Authority'),
        ];
    }

    public function getTripNo() {
        $val = $this->find()
                ->select(["MAX(convert(int,trip_no)) as trip_no"])
                ->where(['user_code' => $this->user_code])
                ->one();
        $tripNo = (int) $val['trip_no'] + 1;
        return $tripNo;
    }

    public function getRegionCode() {
        return $this->hasOne(TblRegions::className(), ['region_code' => 'region_code']);
    }

    public function getPurposeCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'purpose']);
    }

    public function getExpenseFor() {
        return $this->hasMany(TblExpenseFor::className(), ['refference_code' => 'trip_code'])->andWhere(['tbl_expense_for.refference_type' => 'TRIP']);
    }

    public function getExpenseMasterCode() {
        $data = $this->expenseFor;
        $expenseMasterCode = '';
        if (!empty($data)) {
            $expenseMasterCode = !empty($data[0]->expense_master_code) ? $data[0]->expense_master_code : '';
        }
        return $expenseMasterCode;
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date) && ($this->to_date < $this->from_date )) {
            $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
            return false;
        }
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['id' => 'user_code']);
    }

    public function getStatusCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status']);
    }

    public function getTripDates() {
        return $this->find()
                        ->where(['trip_code' => $this->trip_code])
                        ->one();
    }

    public function validateTrip($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date) && !empty($this->trip_code)) {
            $fromDate = date('Y-m-d', strtotime($this->from_date));
            $toDate = date('Y-m-d', strtotime($this->to_date));
            $tripDetailModel = new TblTripDetail();
            $tripDetailModel->trip_code = $this->trip_code;
            $tripDetailModelDates = $tripDetailModel->getMinMaxDate();
            if (!empty($tripDetailModelDates->from_date) && !empty($tripDetailModelDates->to_date)) {
                $detailFromDate = date('Y-m-d', strtotime($tripDetailModelDates->from_date));
                $detailToDate = date('Y-m-d', strtotime($tripDetailModelDates->to_date));
                if ($detailFromDate < $fromDate || $detailToDate > $toDate) {
                    $this->addError($attribute, Yii::t('app/validation', 'Invalid Date Range'));
                }
            }
        }
    }

    public function getTotalTripCount() {
        return $this->find()->count();
    }

    public function getTotalAdvance() {
        $data = $this->find()
                ->select(['advance_amount' => 'sum(advance_amount)'])
                ->where(['user_code' => Yii::$app->session->get('UserCode')])
                ->one();
        return !empty($data->advance_amount) ? $data->advance_amount : '0.00';
    }

    public function getApprovalAuthorityCode() {
        return $this->hasOne(User::className(), ['id' => 'approval_authority']);
    }

    public function getExpenseStatus($id) {
        $masterModel = new TblExpenseMaster();
        return $masterModel->getStatus($id);
    }

    public function getSubOrdinaterDetails() {
        return $this->hasMany(TblTripSubordinates::className(), ['trip_code' => 'trip_code']);
    }

    public function getSubOrdinates() {
        $data = $this->subOrdinaterDetails;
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

    public function getSubOrdinatesUser() {
        $data = $this->subOrdinaterDetails;
        $users = [];
        if (!empty($data)) {
            foreach ($data as $value) {
                $usersname = Yii::$app->general->getforeignkey($value->userCode, 'user_code');
                if ($usersname != 'N/A') {
                    $users[] = $usersname;
                }
            }
        }
        return $users;
    }

    public function getMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'purpose'])->onCondition(['tbl_general_master.master_type' => 'trip_purpose']);
    }

    public function getRegionMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'region_code'])->onCondition(['regionGeneralMaster.master_type' => 'trip_region']);
    }

    public function getTravellingMode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'travelling_mode'])->onCondition(['generalMaster.master_type' => 'expense_sub_type']);
    }

    public function getStatusMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status'])->onCondition(['satusGeneralMaster.master_type' => 'trip_status']);
    }

}
