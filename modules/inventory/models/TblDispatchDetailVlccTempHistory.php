<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_dispatch_detail_vlcc_temp_history".
 *
 * @property int $id
 * @property string $dispatch_detail_vlcc_code_temp
 * @property string $dispatch_vlcc_code_temp
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $status_datetime
 * @property string $action_by
 * @property string $bmc_code
 * @property string $status
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblDispatchDetailVlccTempHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_detail_vlcc_temp_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['dispatch_detail_vlcc_code_temp', 'dispatch_vlcc_code_temp', 'machine_code', 'machine_sr_no', 'remarks', 'action_by', 'bmc_code', 'status', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['status_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'dispatch_detail_vlcc_code_temp' => Yii::t('app', 'Dispatch Detail Vlcc Code Temp'),
            'dispatch_vlcc_code_temp' => Yii::t('app', 'Dispatch Vlcc Code Temp'),
            'machine_code' => Yii::t('app', 'Machine Code'),
            'machine_sr_no' => Yii::t('app', 'Machine Sr No'),
            'remarks' => Yii::t('app', 'Remarks'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'action_by' => Yii::t('app', 'Action By'),
            'bmc_code' => Yii::t('app', 'Bmc Code'),
            'status' => Yii::t('app', 'Status'),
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
