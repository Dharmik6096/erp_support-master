<?php

namespace app\modules\sms\models;

use Yii;
use app\modules\sms\models\TblApiMaster;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblProject;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_bulk_notification".
 *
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
 */
class TblBulkNotification extends \app\models\ChildModel {

    public $company_code, $party_code, $branch_code, $org_details;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_bulk_notification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['app_type', 'user_type', 'user_code', 'org_master_code', 'department_code', 'project_code', 'title', 'message', 'campaign_name', 'receiver_type', 'created_by', 'updated_by'], 'string'],
            [['wef_date', 'entry_datetime', 'pickup_datetime', 'response_datetime', 'created_at', 'updated_at', 'user_code'], 'safe'],
            [['content_id', 'status'], 'integer'],
            [['status'], 'default', 'value' => 0],
            [['app_type', 'title', 'message', 'campaign_name', 'wef_date'], 'required'],
            [['company_code', 'party_code', 'branch_code'], 'safe'],
            [['user_type'], 'required', 'message' => Yii::t('app/validation', '{attribute} cannot blank.'), 'when' => function($model) {
                    return $model->app_type == '1';
                }, 'whenClient' => "function (attribute, value) {  if($('#tblbulknotification-app_type').val()=='1'){return true;} }"],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'bulk_notification_id' => Yii::t('app', 'Bulk Notification ID'),
            'app_type' => Yii::t('app', 'App Type'),
            'user_type' => Yii::t('app', 'User Type'),
            'user_code' => Yii::t('app', 'User'),
            'org_master_code' => Yii::t('app', 'Org. Name'),
            'department_code' => Yii::t('app', 'Department'),
            'project_code' => Yii::t('app', 'Project'),
            'wef_date' => Yii::t('app', 'Schedule On'),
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
        ];
    }

    public function getApiMaster() {
        return $this->hasOne(TblApiMaster::className(), ['operator_type' => 'app_type']);
    }

    public function getPickRecords($limit = 30) {
        $query = $this->find()
                ->where(['status' => $this->status])
                ->andWhere(['<=', 'CAST(wef_date as date)', date('Y-m-d')]);
        $query->limit($limit);
        $query->orderBy([
            'wef_date' => SORT_ASC,
        ]);
        return $query->all();
    }

    public function updateFileStatus($value) {
        return $this->updateAll(['status' => 1, 'pickup_datetime' => date('Y-m-d H:i:s')], ['bulk_notification_id' => $value]);
    }

    public function disableDelete() {
        if ($this->status != 0)
            return false;
        else
            return true;
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getDepartmentCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'department_code']);
    }

}
