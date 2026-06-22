<?php

namespace app\modules\pms\models;

use Yii;

/**
 * This is the model class for table "tbl_pms_master_history".
 *
 * @property int $id
 * @property string $pms_master_code
 * @property string $project_code
 * @property string $state_code
 * @property string $district_code
 * @property string $plant_code
 * @property string $mcc_code
 * @property string $vlcc_code
 * @property string $vlcc_name
 * @property string $pms_datetime
 * @property string $pms_status
 * @property string $pms_remarks
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $location_code
 * @property string $org_master_code
 * @property string $location_detail
 * @property string $pms_performance
 * @property string $lat_long
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $other1
 * @property string $other2
 * @property string $location_name
 * @property string $approval_status
 * @property string $approval_remarks
 * @property int $update_status
 * @property string $pms_at
 * @property string $entry_type
 */
class TblPmsMasterHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_pms_master_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['update_status', 'pms_datetime', 'created_at', 'updated_at', 'pms_master_code', 'project_code', 'state_code', 'district_code', 'plant_code', 'mcc_code', 'vlcc_code', 'vlcc_name', 'pms_status', 'pms_remarks', 'contact_person', 'contact_person_no', 'location_code', 'org_master_code', 'location_detail', 'pms_performance', 'lat_long', 'device_id', 'created_by', 'updated_by', 'other1', 'other2', 'location_name', 'approval_status', 'approval_remarks', 'pms_at', 'entry_type', 'history_created_at', 'history_created_by', 'operation_type'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'pms_master_code' => Yii::t('app', 'Pms Master Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'plant_code' => Yii::t('app', 'Plant Code'),
            'mcc_code' => Yii::t('app', 'Mcc Code'),
            'vlcc_code' => Yii::t('app', 'Vlcc Code'),
            'vlcc_name' => Yii::t('app', 'Vlcc Name'),
            'pms_datetime' => Yii::t('app', 'Pms Datetime'),
            'pms_status' => Yii::t('app', 'Pms Status'),
            'pms_remarks' => Yii::t('app', 'Pms Remarks'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No'),
            'location_code' => Yii::t('app', 'Location Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'pms_performance' => Yii::t('app', 'Pms Performance'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'other1' => Yii::t('app', 'Other1'),
            'other2' => Yii::t('app', 'Other2'),
            'location_name' => Yii::t('app', 'Location Name'),
            'approval_status' => Yii::t('app', 'Approval Status'),
            'approval_remarks' => Yii::t('app', 'Approval Remarks'),
            'update_status' => Yii::t('app', 'Update Status'),
            'pms_at' => Yii::t('app', 'Pms At'),
            'entry_type' => Yii::t('app', 'Entry Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
