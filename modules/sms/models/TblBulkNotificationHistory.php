<?php

namespace app\modules\sms\models;

use Yii;

/**
 * This is the model class for table "tbl_bulk_notification_history".
 *
 * @property int $id
 * @property int $bulk_notification_id
 * @property string $app_type
 * @property string $user_type
 * @property string $user_code
 * @property string $org_master_code
 * @property string $department_code
 * @property string $project_code
 * @property string $wef_date
 * @property string $title
 * @property string $message
 * @property string $campaign_name
 * @property string $receiver_type
 * @property int $content_id
 * @property int $status
 * @property string $entry_datetime
 * @property string $pickup_datetime
 * @property string $response_datetime
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblBulkNotificationHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_bulk_notification_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['bulk_notification_id', 'content_id', 'status'], 'integer'],
            [['app_type', 'user_type', 'user_code', 'org_master_code', 'department_code', 'project_code', 'title', 'message', 'campaign_name', 'receiver_type', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'string'],
            [['wef_date', 'entry_datetime', 'pickup_datetime', 'response_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'bulk_notification_id' => Yii::t('app', 'Bulk Notification ID'),
            'app_type' => Yii::t('app', 'App Type'),
            'user_type' => Yii::t('app', 'Login Type'),
            'user_code' => Yii::t('app', 'User Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'department_code' => Yii::t('app', 'Department Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'wef_date' => Yii::t('app', 'Wef Date'),
            'title' => Yii::t('app', 'Title'),
            'message' => Yii::t('app', 'Message'),
            'campaign_name' => Yii::t('app', 'Campaign Name'),
            'receiver_type' => Yii::t('app', 'Receiver Type'),
            'content_id' => Yii::t('app', 'Content ID'),
            'status' => Yii::t('app', 'Status'),
            'entry_datetime' => Yii::t('app', 'Entry Datetime'),
            'pickup_datetime' => Yii::t('app', 'Pickup Datetime'),
            'response_datetime' => Yii::t('app', 'Response Datetime'),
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
