<?php

namespace app\modules\expense\models;

use Yii;
use app\modules\usermanagement\models\User;
use app\modules\general\models\TblGeneralMaster;
use app\modules\expense\models\TblExpenseDetail;

/**
 * This is the model class for table "tbl_expense_master".
 *
 * @property string $expense_master_code
 * @property string $user_code
 * @property string $lat_long
 * @property string $status
 * @property string $from_date
 * @property string $to_date
 * @property string $expense_datetime
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $narration
 */
class TblExpenseMaster extends \app\models\ChildModel {

    public $org_master_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_expense_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_master_code', 'from_date', 'to_date'], 'required'],
            [['expense_master_code', 'user_code', 'lat_long', 'status', 'device_id', 'created_by', 'updated_by', 'remarks', 'narration'], 'string'],
            [['from_date', 'to_date', 'expense_datetime', 'created_at', 'updated_at'], 'safe'],
            [['expense_master_code'], 'unique'],
            [['to_date'], 'validateToDate', 'on' => ['create_expense']],
            [['entry_type'], 'default', 'value' => 'APPLICATION']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'expense_master_code' => Yii::t('app', 'Code'),
            'user_code' => Yii::t('app', 'User Name'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'status' => Yii::t('app', 'Status'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'expense_datetime' => Yii::t('app', 'Date'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
        ];
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getLeaveStatus() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'status']);
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date) && ($this->to_date < $this->from_date )) {
            $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
            return false;
        }
    }

    public function getExpenseDetails() {
        return $this->hasMany(TblExpenseDetail::className(), ['expense_master_code' => 'expense_master_code']);
    }

    public function getStatus($id) {
        $data = $this->find()
                ->select(['status'])
                ->where(['expense_master_code' => $id])
                ->one();
        return !empty($data) ? $data->status : '';
    }

}
