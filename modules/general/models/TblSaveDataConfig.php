<?php

namespace app\modules\general\models;

use Yii;

/**
 * This is the model class for table "tbl_save_data_config".
 *
 * @property int $save_data_config_id
 * @property string $table_name
 * @property string $date_key_field
 * @property string $check_hours
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblSaveDataConfig extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_save_data_config';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['table_name', 'date_key_field', 'created_by', 'updated_by'], 'string'],
            [['check_hours'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'save_data_config_id' => Yii::t('app', 'Save Data Config ID'),
            'table_name' => Yii::t('app', 'Table Name'),
            'date_key_field' => Yii::t('app', 'Date Key Field'),
            'check_hours' => Yii::t('app', 'Check Hours'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getRecord() {
        return $this->find()
                        ->where(['table_name' => $this->table_name])
                        ->one();
    }

}
