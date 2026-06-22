<?php

namespace app\modules\general\models;

use Yii;

/**
 * This is the model class for table "tbl_general_config".
 *
 * @property string $config_code
 * @property string $module_name
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblGeneralConfig extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_general_config';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['config_code'], 'required'],
            [['config_code', 'module_name', 'created_by', 'updated_by'], 'string'],
            [['is_active'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['config_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'config_code' => Yii::t('app', 'Config Code'),
            'module_name' => Yii::t('app', 'Module Name'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getModuleStatus($module_name = '') {
        return $this->find()
                        ->where(['module_name' => $module_name])
                        ->all();
    }

}
