<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_dispatch_detail_vlcc".
 *
 * @property string $dispatch_detail_vlcc_code
 * @property string $dispatch_vlcc_code
 * @property string $machine_code
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblDispatchDetailVlcc extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_detail_vlcc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['dispatch_detail_vlcc_code', 'dispatch_vlcc_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['dispatch_detail_vlcc_code'], 'unique'],
            [['machine_sr_no'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumberOnly($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
            [['machine_sr_no'], 'unique', 'targetAttribute' => ['machine_code', 'machine_sr_no'], 'message' => Yii::t('app/validation', '{attribute} ({value}) has already been taken.')],
            [['machine_code', 'machine_sr_no'], 'required', 'on' => ['portalupdate']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_detail_vlcc_code' => 'Dispatch Detail Vlcc Code',
            'dispatch_vlcc_code' => 'Dispatch Vlcc Code',
            'machine_code' => 'Machine',
            'machine_sr_no' => 'Machine Sr No',
            'remarks' => 'Remarks',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchDetailVlccQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblDispatchDetailVlccQuery(get_called_class());
    }

    public function getMachineType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'machine_code']);
    }

    public function getDetailCode() {
        return $this->hasOne(TblDispatchVlcc::className(), ['dispatch_vlcc_code' => 'dispatch_vlcc_code']);
    }

}
