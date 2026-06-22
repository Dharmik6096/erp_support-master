<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_app_master_call_history".
 *
 * @property int $id
 * @property int $master_call_id
 * @property int $activation_id
 * @property string $request_url
 * @property string $content
 * @property string $last_datetime
 * @property string $deleted_data
 * @property int $is_updated
 * @property string $created_at
 * @property string $updated_at
 * @property string $history_created_at
 * @property string $history_created_by
 * @property string $operation_type
 */
class TblAppMasterCallHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_master_call_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'master_call_id', 'activation_id', 'is_updated'], 'integer'],
                [['request_url', 'content', 'deleted_data', 'history_created_by', 'operation_type'], 'string'],
                [['last_datetime', 'created_at', 'updated_at', 'history_created_at', 'pick_datetime', 'response_datetime'], 'safe'],
                [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'master_call_id' => Yii::t('app', 'Master Call ID'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'request_url' => Yii::t('app', 'Request Url'),
            'content' => Yii::t('app', 'Content'),
            'last_datetime' => Yii::t('app', 'Last Datetime'),
            'deleted_data' => Yii::t('app', 'Deleted Data'),
            'is_updated' => Yii::t('app', 'Is Updated'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
        ];
    }

}
