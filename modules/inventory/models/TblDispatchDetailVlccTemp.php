<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_dispatch_detail_vlcc_temp".
 *
 * @property string $dispatch_detail_vlcc_code_temp
 * @property string $dispatch_vlcc_code_temp
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $status_datetime
 * @property string $action_by
 * @property string $status
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblDispatchDetailVlccTemp extends \app\models\ChildModel {

    public $inquiry_type;
    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_detail_vlcc_temp';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['dispatch_detail_vlcc_code_temp'], 'required'],
            [['dispatch_detail_vlcc_code_temp', 'dispatch_vlcc_code_temp', 'machine_code', 'machine_sr_no', 'remarks', 'action_by', 'status', 'created_by', 'updated_by'], 'string'],
            [['status_datetime', 'created_at', 'updated_at', 'bmc_code'], 'safe'],
            [['dispatch_detail_vlcc_code_temp'], 'unique'],
            [['machine_code', 'machine_sr_no'], 'required', 'on' => ['portalupdate']],
            [['machine_sr_no'], 'unique', 'targetAttribute' => ['dispatch_vlcc_code_temp','machine_code','machine_sr_no','status'],'message' => Yii::t('app/validation', '{attribute} ({value}) has already been taken.'),'on' => ['portalupdate']],
            [['machine_sr_no'], 'removeSpace']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_detail_vlcc_code_temp' => Yii::t('app', 'Dispatch Detail Code'),
            'dispatch_vlcc_code_temp' => Yii::t('app', 'Dispatch Vlcc Code Temp'),
            'machine_code' => Yii::t('app', 'Machine'),
            'machine_sr_no' => Yii::t('app', 'Machine Sr No'),
            'remarks' => Yii::t('app', 'Remarks'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'action_by' => Yii::t('app', 'Action By'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'machine_code']);
    }

    public function getInquiryProductCode() {
        $this->inquiry_type = 'inquiry_type';
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'machine_code', 'master_type' => 'inquiry_type']);
    }

    public function removeSpace($attribute, $params) {
        $this->machine_sr_no = trim(strtoupper($this->machine_sr_no));
    }
}
