<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_complaint_history".
 *
 * @property int $id
 * @property string $complaint_code
 * @property string $project_code
 * @property string $state_code
 * @property string $district_code
 * @property string $plant_code
 * @property string $mcc_code
 * @property string $vlcc_name
 * @property string $complaint_datetime
 * @property string $complaint_type
 * @property string $complaint_status
 * @property string $complaint_remarks
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $org_master_code
 * @property string $location_detail
 * @property string $other1
 * @property string $other2
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $location_code
 */
class TblComplaintHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_code', 'project_code', 'state_code', 'district_code', 'plant_code', 'mcc_code', 'vlcc_name', 'complaint_status', 'complaint_remarks', 'contact_person', 'contact_person_no', 'created_by', 'updated_by', 'lat_long', 'device_id', 'org_master_code', 'location_detail', 'other1', 'other2', 'operation_type', 'history_created_by', 'vlcc_code', 'complaint_at', 'sync_create_timestamp', 'sync_update_timestamp', 'location_code', 'final_status', 'final_status_from', 'final_status_by', 'final_status_at', 'final_status_remarks'], 'safe'],
                [['vlcc_name', 'approval_status', 'approval_remarks', 'update_status'], 'safe'],
                [['complaint_datetime', 'created_at', 'updated_at', 'history_created_at', 'entry_type'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'plant_code' => Yii::t('app', 'Plant Code'),
            'mcc_code' => Yii::t('app', 'Mcc Code'),
            'vlcc_name' => Yii::t('app', 'Vlcc Name'),
            'complaint_datetime' => Yii::t('app', 'Complaint Datetime'),
            'complaint_status' => Yii::t('app', 'Complaint Status'),
            'complaint_remarks' => Yii::t('app', 'Complaint Remarks'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'other1' => Yii::t('app', 'Other1'),
            'other2' => Yii::t('app', 'Other2'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
