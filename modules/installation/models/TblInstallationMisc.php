<?php

namespace app\modules\installation\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_installation_misc".
 *
 * @property string $inst_misc_code
 * @property string $installation_code
 * @property string $master_code
 * @property string $misc_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 */
class TblInstallationMisc extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_installation_misc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['inst_misc_code'], 'required'],
            [['inst_misc_code', 'installation_code', 'master_code', 'misc_detail', 'created_by', 'updated_by', 'remarks'], 'string'],
            [['created_at', 'updated_at', 'device_id', 'lat_long'], 'safe'],
            [['inst_misc_code'], 'unique'],
            [['master_code', 'misc_detail'], 'required', 'on' => ['portalupdate', 'create_inst']],
            ['master_code', 'unique', 'targetAttribute' => ['master_code', 'installation_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['create_inst']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'inst_misc_code' => Yii::t('app', 'Misc. Code'),
            'installation_code' => Yii::t('app', 'Installation Code'),
//          'master_code' => Yii::t('app', 'Master Code'),
            'master_code' => Yii::t('app', 'Misc. Type'),
            'misc_detail' => Yii::t('app', 'Misc. Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
        ];
    }

    public function getMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'master_code']);
    }

    public function getInstallationMisc() {
        return TblGeneralMaster::find()
                        ->where(['master_type' => 'installation_misc'])
                        ->count();
    }

    public function setMasterCodeError() {
        $this->addError('master_code', Yii::t('app/validation', '{attribute} has already been taken.'));
    }

}
