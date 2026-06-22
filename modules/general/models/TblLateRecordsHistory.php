<?php

namespace app\modules\general\models;

use Yii;

/**
 * This is the model class for table "tbl_late_records_history".
 *
 * @property int $id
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
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblLateRecordsHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_late_records_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['record_id', 'activation_id'], 'integer'],
            [['table_name', 'url', 'user_code', 'json', 'token', 'created_by', 'updated_by', 'lat', 'lang', 'operation_type', 'history_created_by'], 'string'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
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
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
