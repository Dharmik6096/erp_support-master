<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_complaint_detail_history".
 *
 * @property int $id
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $complaint_status
 * @property string $user_code
 * @property string $status_datetime
 * @property string $complaint_resolved_type
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $warranty_till_date
 */
class TblComplaintDetailHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_detail_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_detail_code', 'complaint_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_by', 'updated_by', 'lat_long', 'device_id', 'complaint_status', 'user_code', 'complaint_resolved_type', 'operation_type', 'history_created_by', 'email', 'amount', 'received', 'warranty_till_date', 'resolved_date'], 'safe'],
                [['created_at', 'updated_at', 'status_datetime', 'history_created_at', 'physical_damage', 'old_user_code', 'is_approved', 'old_pass', 'new_pass'], 'safe'],
                [['complaint_type', 'complaint_sub_type', 'spare_require', 'sync_create_timestamp', 'sync_update_timestamp', 'qc_remarks'], 'safe']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'machine_code' => Yii::t('app', 'Machine Code'),
            'machine_sr_no' => Yii::t('app', 'Machine Sr No'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'complaint_status' => Yii::t('app', 'Complaint Status'),
            'user_code' => Yii::t('app', 'User Code'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'complaint_resolved_type' => Yii::t('app', 'Complaint Resolved Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
