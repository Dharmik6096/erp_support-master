<?php

namespace app\modules\employee\models;

use Yii;
use app\modules\usermanagement\models\User;
use app\modules\general\models\TblGeneralMaster;
use app\modules\employee\models\TblEmployeeMaster;

/**
 * This is the model class for table "tbl_employee_attendance".
 *
 * @property string $employee_attendance_code
 * @property string $date
 * @property string $in_time
 * @property string $out_time
 * @property string $day_count
 * @property string $employee_code
 * @property string $in_lat_long
 * @property string $out_lat_long
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeAttendance extends \app\models\ChildModel {

    public $branch_code, $org_master_code, $user_code;
    public $set_status = true;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_attendance';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['employee_attendance_code'], 'required'],
                [['status'], 'required', 'on' => ['update_status']],
                [['employee_attendance_code', 'branch_code', 'employee_code', 'date', 'in_time', 'out_time'], 'required', 'on' => ['create']],
                [['employee_attendance_code', 'employee_code', 'in_lat_long', 'out_lat_long', 'created_by', 'updated_by'], 'string'],
                [['date', 'in_time', 'out_time', 'created_at', 'updated_at', 'in_desc', 'out_desc', 'branch_code', 'status', 'remarks', 'entry_type', 'org_master_code'], 'safe'],
                [['day_count'], 'safe'],
                [['employee_attendance_code'], 'unique'],
                ['date', 'unique', 'targetAttribute' => ['date', 'employee_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
                [['out_time'], 'validateTime', 'except' => ['update_status']],
                [['in_time'], 'setStatus', 'except' => ['update_status']],
                [['employee_attendance_code'], 'validateFields'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_attendance_code' => Yii::t('app', 'Code'),
            'date' => Yii::t('app', 'Date'),
            'in_time' => Yii::t('app', 'In Time'),
            'out_time' => Yii::t('app', 'Out Time'),
            'day_count' => Yii::t('app', 'Day Count'),
            'employee_code' => Yii::t('app', 'User Name'),
            'in_lat_long' => Yii::t('app', 'In Lat Long'),
            'out_lat_long' => Yii::t('app', 'Out Lat Long'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'in_desc' => Yii::t('app', 'In Desc.'),
            'out_desc' => Yii::t('app', 'Out Desc.'),
            'branch_code' => Yii::t('app', 'Branch'),
        ];
    }

    public function getEmployeeCode() {
        return $this->hasOne(TblEmployeeMaster::className(), ['employee_code' => 'employee_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['id' => 'employee_code']);
    }

    public function getExistRecords() {
        return $this->find()
                        ->where(['employee_code' => $this->employee_code, 'date' => date('Y-m-d', strtotime($this->date))])
                        ->one();
    }

    public function validateTime($attribute, $params) {
        if (!empty($this->in_time) && !empty($this->out_time) && ($this->in_time > $this->out_time)) {
            $this->addError($attribute, Yii::t('app/validation', 'Out Time must be greater then In Time.'));
            return false;
        }
    }

    public function getMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status']);
    }

    public function setStatus($attribute, $params) {
        if ($this->set_status) {
            $this->entry_type = 'APPLICATION';
            $this->status = Yii::$app->general->getGeneralMasterCode('leave_status', 'Pending');
        }
    }

    public function validateFields($attribute, $params) {
        $this->day_count = !empty($this->day_count) || $this->day_count == 0 ? $this->day_count : NULL;
    }

    public function getAttendanceData() {
        return $this->find()
            ->select(['tbl_employee_attendance.*', 'tbl_employee_master.ref_code_hr'])
            ->joinWith(['userCode.employeeCode'])
            ->where(['tbl_employee_attendance.status' => [72, 1611]])
            ->andWhere(['OR', ['tbl_employee_attendance.api_status' => 0], ['tbl_employee_attendance.api_status' => NULL]])
            ->andWhere(['>=', 'tbl_employee_attendance.date', '2024-01-01'])
            ->andWhere(['tbl_employee_master.user_type' => ['BI', 'ENGG']])
            ->andWhere(['=', 'LEFT(tbl_employee_master.ref_code_hr,2)', 'EI'])
            ->orderBy('tbl_employee_attendance.date')
            ->limit(20)
            ->all();            
    }

    public function updateAttendanceStatus($value) {
        return $this->updateAll(['api_status' => '1', 'pick_datetime' => date('Y-m-d H:i:s')], ['employee_attendance_code' => $value]);
    }

    public function updateSuccessStatus($msg, $value) {
        return $this->updateAll(['api_status' => '2', 'response_datetime' => date('Y-m-d H:i:s'), 'response_msg' => $msg], ['employee_attendance_code' => $value]);
    }

    public function updateErrorStatus($msg, $value) {
        return $this->updateAll(['api_status' => '3', 'response_datetime' => date('Y-m-d H:i:s'), 'response_msg' => $msg], ['employee_attendance_code' => $value]);
    }

}
