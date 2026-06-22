<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;
use app\modules\inventory\models\TblMaterialDispatchTransaction;

/**
 * This is the model class for table "tbl_material_dispatch".
 *
 * @property int $material_dispatch_code
 * @property string $dispatch_date
 * @property string $location_detail
 * @property string $invoice_no
 * @property string $from_org_master_code
 * @property string $to_org_master_code
 * @property string $from_user_code
 * @property string $to_user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialDispatch extends \app\models\ChildModel {

    public $material_type, $user_filter, $flag, $sr_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_dispatch';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['material_dispatch_code', 'dispatch_date', 'location_detail', 'invoice_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'material_type'], 'required'],
                [['material_dispatch_code'], 'integer'],
                [['invoice_no'], 'unique'],
                [['dispatch_date', 'created_at', 'updated_at', 'material_type', 'remarks', 'flag', 'sr_no'], 'safe'],
                [['location_detail', 'invoice_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'created_by', 'updated_by'], 'safe'],
                [['material_dispatch_code'], 'unique'],
                [['to_user_code'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return $model->flag != 'party';
                }],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'material_dispatch_code' => Yii::t('app', 'Material Dispatch Code'),
            'dispatch_date' => Yii::t('app', 'Dispatch Date'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'from_org_master_code' => Yii::t('app', 'From Organization'),
            'to_org_master_code' => Yii::t('app', 'To Organization'),
            'from_user_code' => Yii::t('app', 'From User'),
            'to_user_code' => Yii::t('app', 'To User'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialDispatchQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialDispatchQuery(get_called_class());
    }

    public function getFromOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'from_org_master_code']);
    }

    public function getToOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'to_org_master_code']);
    }

    public function getFromUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'from_user_code']);
    }

    public function getToUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'to_user_code']);
    }

    public function getMaterialDispCode() {
        return $this->hasOne(TblMaterialDispatchTransaction::className(), ['material_dispatch_code' => 'material_dispatch_code']);
    }

}
