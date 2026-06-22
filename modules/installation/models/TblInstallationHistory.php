<?php

namespace app\modules\installation\models;

use Yii;

/**
 * This is the model class for table "tbl_installation_history".
 *
 * @property int $id
 * @property string $installation_code
 * @property string $project_code
 * @property string $org_master_code
 * @property string $vlcc_detail
 * @property string $installation_datetime
 * @property string $contact_person
 * @property string $mobile_no
 * @property string $state_code
 * @property string $district_code
 * @property string $remarks
 * @property int $status
 * @property string $location_detail
 * @property string $device_id
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $other1
 * @property string $other2
 * @property string $installation_type
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblInstallationHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_installation_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['installation_code', 'project_code', 'org_master_code', 'vlcc_detail', 'contact_person', 'mobile_no', 'state_code', 'district_code', 'remarks', 'location_detail', 'device_id', 'user_code', 'created_by', 'updated_by', 'lat_long', 'other1', 'other2', 'installation_type', 'operation_type', 'history_created_by'], 'safe'],
            [['installation_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
            [['status', 'vlcc_code', 'approval_status', 'approval_remarks', 'update_status', 'location_code', 'entry_type'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'installation_code' => Yii::t('app', 'Installation Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'vlcc_detail' => Yii::t('app', 'Vlcc Detail'),
            'installation_datetime' => Yii::t('app', 'Installation Datetime'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'remarks' => Yii::t('app', 'Remarks'),
            'status' => Yii::t('app', 'Status'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'device_id' => Yii::t('app', 'Device ID'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'other1' => Yii::t('app', 'Other1'),
            'other2' => Yii::t('app', 'Other2'),
            'installation_type' => Yii::t('app', 'Installation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
