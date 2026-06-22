<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_dispatch_vlcc_temp_history".
 *
 * @property int $id
 * @property string $dispatch_vlcc_code_temp
 * @property string $project_code
 * @property string $org_master_code
 * @property string $state_code
 * @property string $district_code
 * @property string $vlcc_name
 * @property string $location_code
 * @property string $dispatch_type
 * @property string $contact_person
 * @property string $contact_person_no
 * @property string $installation_datetime
 * @property string $installed_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $location_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $vlcc_code
 * @property string $dispatch_datetime
 * @property string $status_datetime
 * @property string $action_by
 * @property string $bmc_code
 * @property string $status
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblDispatchVlccTempHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_dispatch_vlcc_temp_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dispatch_vlcc_code_temp', 'project_code', 'org_master_code', 'state_code', 'district_code', 'vlcc_name', 'location_code', 'dispatch_type', 'contact_person', 'contact_person_no', 'installed_by', 'lat_long', 'device_id', 'location_detail', 'created_by', 'updated_by', 'vlcc_code', 'action_by', 'bmc_code', 'status', 'operation_type', 'history_created_by'], 'safe'],
            [['installation_datetime', 'created_at', 'updated_at', 'dispatch_datetime', 'status_datetime', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'dispatch_vlcc_code_temp' => Yii::t('app', 'Dispatch Vlcc Code Temp'),
            'project_code' => Yii::t('app', 'Project Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'vlcc_name' => Yii::t('app', 'Vlcc Name'),
            'location_code' => Yii::t('app', 'Location Code'),
            'dispatch_type' => Yii::t('app', 'Dispatch Type'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'contact_person_no' => Yii::t('app', 'Contact Person No'),
            'installation_datetime' => Yii::t('app', 'Installation Datetime'),
            'installed_by' => Yii::t('app', 'Installed By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'vlcc_code' => Yii::t('app', 'Vlcc Code'),
            'dispatch_datetime' => Yii::t('app', 'Dispatch Datetime'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'action_by' => Yii::t('app', 'Action By'),
            'bmc_code' => Yii::t('app', 'Bmc Code'),
            'status' => Yii::t('app', 'Status'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
