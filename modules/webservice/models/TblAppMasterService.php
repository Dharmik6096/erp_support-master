<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_app_master_service".
 *
 * @property int $master_service_id
 * @property string $request_url
 * @property int $is_active
 * @property int $delete_check
 */
class TblAppMasterService extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_master_service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['request_url'], 'string'],
            [['is_active', 'delete_check'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'master_service_id' => Yii::t('app', 'Master Service ID'),
            'request_url' => Yii::t('app', 'Request Url'),
            'is_active' => Yii::t('app', 'Is Active'),
            'delete_check' => Yii::t('app', 'Delete Check'),
        ];
    }

    public function getAllData($activation_id) {
        return $this->find()
                        ->join('LEFT JOIN', 'tbl_app_master_call', "tbl_app_master_call.request_url = tbl_app_master_service.request_url and tbl_app_master_call.activation_id ='$activation_id'")
                        ->where(['tbl_app_master_service.is_active' => 1, 'tbl_app_master_call.request_url' => NULL])
                        ->all();
    }

}
