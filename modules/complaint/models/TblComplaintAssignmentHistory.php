<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_complaint_assignment_history".
 *
 * @property int $id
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
 * @property string $remarks
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblComplaintAssignmentHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_assignment_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['complaint_assignmnet_code', 'complaint_detail_code', 'complaint_code', 'user_code', 'complaint_status', 'created_by', 'updated_by', 'remarks', 'operation_type', 'history_created_by'], 'safe'],
            [['status_datetime', 'created_at', 'updated_at', 'history_created_at', 'sync_create_timestamp', 'sync_update_timestamp'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'complaint_assignmnet_code' => Yii::t('app', 'Complaint Assignmnet Code'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'complaint_status' => Yii::t('app', 'Complaint Status'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
