<?php

namespace app\modules\complaint\models;

use Yii;
use app\modules\complaint\models\TblComplaint;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_complaint_assignment".
 *
 * @property string $complaint_assignmnet_code
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $user_code
 * @property string $complaint_status
 * @property string $status_datetime
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblComplaintAssignment extends \app\models\ChildModel {

    public $machine_code, $time;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_assignment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['complaint_assignmnet_code', 'user_code', 'status_datetime'], 'required'],
            [['time'], 'required', 'on' => ['asssignComplaint']],
            [['complaint_assignmnet_code', 'complaint_detail_code', 'complaint_code', 'user_code', 'complaint_status', 'created_by', 'updated_by', 'remarks'], 'string'],
            [['status_datetime', 'created_at', 'updated_at', 'machine_code', 'time', 'sync_create_timestamp', 'sync_update_timestamp'], 'safe'],
            [['complaint_assignmnet_code'], 'unique'],
            [['remarks'], 'string', 'max' => 255],
//            [['remarks'], function ($attribute, $params) {
//            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//        }, 'skipOnEmpty' => false,],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'complaint_assignmnet_code' => Yii::t('app', 'Complaint Assignmnet Code'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'complaint_status' => Yii::t('app', 'Complaint Status'),
            'status_datetime' => Yii::t('app', 'Status Date'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Complaint Remarks'),
            'time' => Yii::t('app', 'Time'),
        ];
    }

    public function getComplaintCode() {
        return $this->hasOne(TblComplaint::className(), ['complaint_code' => 'complaint_code']);
    }
    
    public function getComplaintAssignment($complaint_detail_code) {
        return $this->find()->where(['complaint_detail_code' => $complaint_detail_code])->one();
    }

    public function getUser() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
