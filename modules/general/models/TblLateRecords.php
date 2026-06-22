<?php

namespace app\modules\general\models;

use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_late_records".
 *
 * @property int $record_id
 * @property string $table_name
 * @property string $url
 * @property string $user_code
 * @property string $json
 * @property string $token
 * @property int $activation_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat
 * @property string $lang
 * @property string $operation_type
 */
class TblLateRecords extends \app\models\ChildModel {

    public $org_master_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_late_records';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['table_name', 'url', 'user_code', 'json', 'token', 'created_by', 'updated_by', 'lat', 'lang', 'operation_type'], 'string'],
            [['activation_id'], 'integer'],
            [['created_at', 'updated_at', 'org_master_code'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'record_id' => Yii::t('app', 'Record ID'),
            'table_name' => Yii::t('app', 'Table Name'),
            'url' => Yii::t('app', 'Url'),
            'user_code' => Yii::t('app', 'User Code'),
            'json' => Yii::t('app', 'Json'),
            'token' => Yii::t('app', 'Token'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat' => Yii::t('app', 'Lat'),
            'lang' => Yii::t('app', 'Lang'),
            'operation_type' => Yii::t('app', 'Operation Type'),
        ];
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
