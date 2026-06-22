<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_api_request_log".
 *
 * @property int $log_id
 * @property string $token
 * @property string $request_url
 * @property string $request_time
 * @property string $imei
 * @property string $identity_code
 * @property string $code
 * @property string $type
 * @property int $is_called
 * @property string $content
 */
class TblApiRequestLog extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_api_request_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['token', 'request_url', 'imei', 'identity_code', 'code', 'type', 'content', 'version_code'], 'safe'],
            [['request_time'], 'safe'],
            [['is_called'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'log_id' => Yii::t('app', 'Log ID'),
            'token' => Yii::t('app', 'Token'),
            'request_url' => Yii::t('app', 'Request Url'),
            'request_time' => Yii::t('app', 'Request Time'),
            'imei' => Yii::t('app', 'Imei'),
            'identity_code' => Yii::t('app', 'Identity Code'),
            'code' => Yii::t('app', 'Code'),
            'type' => Yii::t('app', 'Type'),
            'is_called' => Yii::t('app', 'Is Called'),
            'content' => Yii::t('app', 'Content'),
        ];
    }

}
