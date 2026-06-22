<?php

namespace app\modules\trip\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;
use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblProposedParty;
use app\modules\trip\models\TblTripTransaction;
use app\modules\organisation\models\TblRegions;

/**
 * This is the model class for table "tbl_trip_detail".
 *
 * @property string $trip_detail_code
 * @property string $trip_code
 * @property int $is_visited
 * @property string $org_master_code
 * @property string $from_date
 * @property string $to_date
 * @property string $remarks
 * @property string $meeting_note
 * @property string $user_code
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $purpose
 * @property string $priority
 * @property string $substitute
 */
class TblTripDetail extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['org_master_code', 'from_date', 'to_date', 'region_code', 'travelling_mode'], 'required', 'except' => 'deleteRecord'],
//            [['meeting_note'], 'required', 'on' => 'create_transaction'],
            [['trip_detail_code', 'trip_code', 'org_master_code', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_by', 'updated_by', 'lat_long'], 'string'],
                [['is_visited'], 'integer'],
                [['from_date', 'to_date', 'created_at', 'updated_at', 'purpose', 'priority', 'substitute', 'party_type', 'status', 'status_remarks', 'approved_by', 'region_code', 'travelling_mode'], 'safe'],
                [['trip_detail_code'], 'unique'],
                [['to_date'], 'validateTripDate'],
                [['trip_detail_code'], 'validateFields'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'trip_detail_code' => Yii::t('app', 'Trip Detail Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'is_visited' => Yii::t('app', 'Is Visited'),
            'org_master_code' => Yii::t('app', 'Organization'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'meeting_note' => Yii::t('app', 'Meeting Note'),
            'user_code' => Yii::t('app', 'User Code'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'status_remarks' => Yii::t('app', 'Status Remarks'),
            'region_code' => Yii::t('app', 'Region'),
            'travelling_mode' => Yii::t('app', 'Travelling Mode'),
        ];
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getUser() {
        return $this->hasOne(User::className(), ['id' => 'substitute']);
    }

    public function getPriorityType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'priority']);
    }

    public function getRecords($deleteRecords) {
        return $this->find()
                        ->where(['trip_detail_code' => $deleteRecords])
                        ->all();
    }

    public function getTripCode() {
        return $this->hasOne(TblTripRequest::className(), ['trip_code' => 'trip_code']);
    }

    public function validateTripDate($attribute, $params) {
        $ToDate = Yii::$app->general->getforeignkey($this->tripCode, 'to_date');
        $ToDate = $ToDate != 'N/A' ? date('Y-m-d', strtotime($ToDate)) : NULL;
        $FrmDate = Yii::$app->general->getforeignkey($this->tripCode, 'from_date');
        $FrmDate = $FrmDate != 'N/A' ? date('Y-m-d', strtotime($FrmDate)) : NULL;
        if (!empty($FrmDate) && !empty($this->from_date) && (date('Y-m-d', strtotime($this->from_date)) < $FrmDate || date('Y-m-d', strtotime($this->from_date)) > $ToDate )) {
            $this->addError('from_date', Yii::t('app/validation', 'Invalid Date Range'));
        } else if (!empty($ToDate) && !empty($this->to_date) && ($ToDate < date('Y-m-d', strtotime($this->to_date)) || date('Y-m-d', strtotime($this->to_date)) < $FrmDate)) {
            $this->addError('to_date', Yii::t('app/validation', 'Invalid Date Range'));
        }
//        else {
//            $query = $this->find()->where('trip_code=\'' . $this->trip_code . '\' and trip_detail_code!=\'' . $this->trip_detail_code . '\' and  ((\'' . $this->from_date . '\'  between from_date and to_date) OR (\'' . $this->to_date . '\' between from_date  and to_date)) and cast(from_date as date) != \'' . $this->to_date . '\' and cast(to_date as date) != \'' . $this->from_date . '\'')->all();
//            if (!empty($query)) {
//                $this->addError('from_date', Yii::t('app/validation', 'Invalid Date Range'));
//            }
//        }
    }

    public function getMinMaxDate() {
        return $this->find()
                        ->select(['from_date' => 'min(from_date)', 'to_date' => 'max(to_date)'])
                        ->where(['trip_code' => $this->trip_code])
                        ->one();
    }

    public function getTblProposedParty() {
        return $this->hasOne(TblProposedParty::className(), ['proposed_party_code' => 'org_master_code']);
    }

    public function getPartyName() {
        $key = $this->party_type == 'PROPOSED' ? 'tblProposedParty' : 'orgMasterCode';
        return Yii::$app->general->getforeignkey($this->$key, 'organisation_name');
    }

    public function validateFields($attribute, $params) {
        $this->party_type = substr($this->org_master_code, 0, 1) == 'P' ? 'PROPOSED' : 'MAIN';
    }

    public function getData() {
        return $this->find()
                        ->where(['trip_code' => $this->trip_code])
                        ->all();
    }

    public function getTripTransaction() {
        return $this->hasMany(TblTripTransaction::className(), ['trip_detail_code' => 'trip_detail_code']);
    }

    public function getRegionCode() {
        return $this->hasOne(TblRegions::className(), ['region_code' => 'region_code']);
    }

    public function getStatusCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status']);
    }

}
