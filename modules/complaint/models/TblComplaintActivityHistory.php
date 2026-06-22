<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_complaint_activity_history".
 *
 * @property int $id
 * @property string $complaint_activity_code
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $activity_type
 * @property string $remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblComplaintActivityHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_activity_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['complaint_activity_code', 'complaint_detail_code', 'complaint_code', 'activity_type', 'remarks', 'narration', 'lat_long', 'device_id', 'user_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at', 'entry_type', 'sync_create_timestamp', 'sync_update_timestamp'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'complaint_activity_code' => Yii::t('app', 'Complaint Activity Code'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'activity_type' => Yii::t('app', 'Activity Type'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
