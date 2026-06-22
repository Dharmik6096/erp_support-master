<?php

namespace app\modules\inventory\models;

use Yii;

/**
 * This is the model class for table "tbl_dispatch_detail_vlcc_history".
 *
 * @property int $id
 * @property string $dispatch_detail_vlcc_code
 * @property string $dispatch_vlcc_code
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblDispatchDetailVlccHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_dispatch_detail_vlcc_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dispatch_detail_vlcc_code'], 'safe'],
            [['dispatch_detail_vlcc_code', 'dispatch_vlcc_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'dispatch_detail_vlcc_code' => 'Dispatch Detail Vlcc Code',
            'dispatch_vlcc_code' => 'Dispatch Vlcc Code',
            'machine_code' => 'Machine Code',
            'machine_sr_no' => 'Machine Sr No',
            'remarks' => 'Remarks',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'history_created_at' => 'History Created At',
            'operation_type' => 'Operation Type',
            'history_created_by' => 'History Created By',
        ];
    }
}
