<?php

namespace app\modules\general\models;

use Yii;

/**
 * This is the model class for table "tbl_json_parse".
 *
 * @property int $record_id
 * @property string $url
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
 * @property int $response_status
 */
class TblJsonParse extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_json_parse';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['url', 'user_code', 'json_text', 'token', 'validation_error', 'transaction_error', 'created_by', 'updated_by'], 'safe'],
            [['activation_id', 'send_status', 'response_status'], 'safe'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'record_id' => 'Record ID',
            'url' => 'Url',
            'user_code' => 'User Code',
            'json_text' => 'Json Text',
            'token' => 'Token',
            'activation_id' => 'Activation ID',
            'send_status' => 'Send Status',
            'validation_error' => 'Validation Error',
            'transaction_error' => 'Transaction Error',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'response_status' => 'Response Status',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblJsonParseQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblJsonParseQuery(get_called_class());
    }
}
