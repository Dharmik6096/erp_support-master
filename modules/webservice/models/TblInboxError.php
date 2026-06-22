<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_inbox_error".
 *
 * @property int $inbox_error_code
 * @property string $table_name
 * @property string $url
 * @property string $opertaion_type
 * @property string $user_code
 * @property string $json_text
 * @property string $token
 * @property int $activation_id
 * @property int $send_status
 * @property string $validation_error
 * @property string $transaction_error
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblInboxError extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_inbox_error';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['table_name', 'url', 'opertaion_type', 'user_code', 'json_text', 'token', 'validation_error', 'transaction_error', 'created_by', 'updated_by'], 'string'],
            [['activation_id', 'send_status'], 'integer'],
            [['created_at', 'updated_at', 'svc', 'response_status'], 'safe'],
            [['send_status', 'response_status'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'inbox_error_code' => Yii::t('app', 'Inbox Error Code'),
            'table_name' => Yii::t('app', 'Table Name'),
            'url' => Yii::t('app', 'Url'),
            'opertaion_type' => Yii::t('app', 'Opertaion Type'),
            'user_code' => Yii::t('app', 'User Code'),
            'json_text' => Yii::t('app', 'Json Text'),
            'token' => Yii::t('app', 'Token'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'send_status' => Yii::t('app', 'Send Status'),
            'validation_error' => Yii::t('app', 'Validation Error'),
            'transaction_error' => Yii::t('app', 'Transaction Error'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblInboxErrorQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblInboxErrorQuery(get_called_class());
    }

}
