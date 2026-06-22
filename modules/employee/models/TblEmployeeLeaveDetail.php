<?php

namespace app\modules\employee\models;

use Yii;
use app\modules\employee\models\TblEmployeeMaster;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_employee_leave_detail".
 *
 * @property string $leave_detail_code
 * @property string $leave_date
 * @property string $leave_type
 * @property string $day_type
 * @property string $day_count
 * @property string $employee_code
 * @property int $salary_done
 * @property string $approved_by
 * @property string $leave_reason
 * @property string $leave_status
 * @property string $reject_reason
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $leave_from
 * @property string $leave_to
 */
class TblEmployeeLeaveDetail extends \app\models\ChildModel {

    public $org_master_code, $user_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_leave_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['leave_detail_code'], 'required'],
            [['leave_status', 'reject_reason'], 'required', 'on' => 'updateStatus'],
            [['leave_detail_code', 'leave_type', 'day_type', 'employee_code', 'approved_by', 'leave_reason', 'leave_status', 'reject_reason', 'created_by', 'updated_by'], 'string'],
            [['leave_date', 'created_at', 'updated_at', 'leave_from', 'leave_to', 'org_master_code'], 'safe'],
            [['day_count'], 'number'],
            [['salary_done'], 'integer'],
            [['leave_detail_code'], 'unique'],
            [['reject_reason'], 'string', 'max' => 100],
            [['reject_reason'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
            [['leave_from'], 'countDays'],
            [['leave_from'], 'validateFromDateToDate' ,'except' => ['LeaveApproval']],
            // [['leave_from'], 'unique','targetAttribute' => ['leave_from','employee_code'], 'message' => Yii::t('app/validation', 'Leave has already been taken.')],
            // [['leave_to'], 'unique','targetAttribute' => ['leave_from','employee_code'], 'message' => Yii::t('app/validation', 'Leave has already been taken.')],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'leave_detail_code' => Yii::t('app', 'Code'),
            'leave_date' => Yii::t('app', 'Date'),
            'leave_type' => Yii::t('app', 'Leave Type'),
            'day_type' => Yii::t('app', 'Day Type'),
            'day_count' => Yii::t('app', 'Day Count'),
            'employee_code' => Yii::t('app', 'Employee Name'),
            'salary_done' => Yii::t('app', 'Salary Done'),
            'approved_by' => Yii::t('app', 'Approved By'),
            'leave_reason' => Yii::t('app', 'Leave Reason'),
            'leave_status' => Yii::t('app', 'Leave Status'),
            'reject_reason' => Yii::t('app', 'Reason'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'leave_from' => Yii::t('app', 'Leave From'),
            'leave_to' => Yii::t('app', 'Leave To'),
            'org_master_code' => Yii::t('app', 'Branch'),
        ];
    }

    public function getEmployeeCode() {
        return $this->hasOne(TblEmployeeMaster::className(), ['employee_code' => 'employee_code']);
    }

    public function getLeaveType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'leave_type']);
    }

    public function getLeaveStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'leave_status']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'employee_code']);
    }

    public function countDays($attribute, $params) {
        $leave_from = date_create(date('Y-m-d', strtotime($this->leave_from)));
        $leave_to = date_create(date('Y-m-d', strtotime($this->leave_to)));
        $diff = date_diff($leave_from, $leave_to);
        $difference = $diff->format("%a");
        $this->day_count = $difference + 1;
    }

    public function getCurrentLeaveStatus() {
        $data = $this->LeaveDetails;
        $status = '';
        if (!empty($data)) {
            $status_codes = array_map(function($e) {
                return $e['leave_status'];
            }, $data);
            $status_codes = array_values($status_codes);
            if (count($status_codes) == 1) {
                $this->leave_status = $status_codes[0];
                $status = Yii::$app->general->getGeneralMasterName($status_codes[0]);
            } else {
                $status = 'Processing';
            }
        }
        return $status;
    }

    public function validateFromDateToDate($attribute, $params) {
        $leave_from = date('Y-m-d', strtotime($this->leave_from));
        $leave_to = date('Y-m-d', strtotime($this->leave_to));
        $user_code = $this->employee_code;
        if(empty($this->approved_by)){
        $data = $this->find()->andWhere(['<=', 'leave_from', $leave_to])
                ->andWhere(['>=', 'leave_to', $leave_to])
                ->orWhere(['between','leave_from',$leave_from,$leave_to])
                ->orWhere(['between','leave_to',$leave_from,$leave_to])
                ->andWhere(['employee_code' => $user_code])
                ->andwhere(['!=','leave_status',Yii::$app->general->getGeneralMasterCode('leave_status', 'Rejected')])
                ->all();
                // echo $data->createCommand()->getRawSql();die;
        if(!empty($data)){
                $this->addError('leave_from', Yii::t('app/validation', 'Leave has already been taken.'));
                $this->addError('leave_to', Yii::t('app/validation', 'Leave has already been taken.'));
            }
        }
    }
}
