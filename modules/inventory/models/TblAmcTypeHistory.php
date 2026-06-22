<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_amc_type_history".
 *
 * @property int $id
 * @property string $amc_type_code
 * @property string $amc_type
 * @property string $project_code
 * @property string $org_master_code
 * @property string $location_detail
 * @property string $dispatch_datetime
 * @property string $vehicle_no
 * @property string $mode_of_transport
 * @property string $arriving_detail
 * @property string $driver_detail
 * @property string $received_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $invoice_no
 * @property string $location_code
 * @property string $remarks
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblAmcTypeHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_amc_type_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['amc_type_code', 'amc_type', 'project_code', 'org_master_code', 'location_detail', 'vehicle_no', 'mode_of_transport', 'arriving_detail', 'driver_detail', 'received_detail', 'created_by', 'updated_by', 'invoice_no', 'location_code', 'remarks', 'operation_type', 'history_created_by'], 'string'],
            [['dispatch_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'amc_type_code' => Yii::t('app', 'Amc Type Code'),
            'amc_type' => Yii::t('app', 'Amc Type'),
            'project_code' => Yii::t('app', 'Project Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'dispatch_datetime' => Yii::t('app', 'Dispatch Datetime'),
            'vehicle_no' => Yii::t('app', 'Vehicle No'),
            'mode_of_transport' => Yii::t('app', 'Mode Of Transport'),
            'arriving_detail' => Yii::t('app', 'Arriving Detail'),
            'driver_detail' => Yii::t('app', 'Driver Detail'),
            'received_detail' => Yii::t('app', 'Received Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'location_code' => Yii::t('app', 'Location Code'),
            'remarks' => Yii::t('app', 'Remarks'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
