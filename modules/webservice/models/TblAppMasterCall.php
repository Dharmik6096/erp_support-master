<?php

namespace app\modules\webservice\models;

use Yii;
use app\modules\webservice\models\TblAppActivation;

/**
 * This is the model class for table "tbl_app_master_call".
 *
 * @property int $master_call_id
 * @property int $activation_id
 * @property string $request_url
 * @property string $content
 * @property string $last_datetime
 * @property string $deleted_data
 * @property int $is_updated
 * @property string $created_at
 * @property string $updated_at
 */
class TblAppMasterCall extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_master_call';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            //    [['master_call_id'], 'required'],
                [['master_call_id', 'activation_id', 'is_updated'], 'safe'],
                [['request_url', 'content', 'deleted_data'], 'safe'],
                [['last_datetime', 'created_at', 'updated_at'], 'safe'],
                [['master_call_id', 'parent_id', 'pick_datetime', 'response_datetime'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'master_call_id' => Yii::t('app', 'Master Call ID'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'request_url' => Yii::t('app', 'Request Url'),
            'content' => Yii::t('app', 'Content'),
            'last_datetime' => Yii::t('app', 'Last Datetime'),
            'deleted_data' => Yii::t('app', 'Deleted Data'),
            'is_updated' => Yii::t('app', 'Is Updated'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    public function getUpdatedMasters() {
        return $this->find()
                        ->where(['activation_id' => $this->activation_id, 'is_updated' => 1])
                        ->all();
    }

    public function getSingleUpdateMaster() {
        return $this->find()
                        ->where(['activation_id' => $this->activation_id, 'request_url' => $this->request_url])
                        ->one();
    }

    public function getNotUpdatedData($limit = 100) {
        return $query = $this->find()
                ->join('INNER JOIN', 'tbl_app_activation', 'tbl_app_master_call.activation_id=tbl_app_activation.activation_id')
                ->where(['tbl_app_activation.is_active' => 1])
                ->andWhere(['tbl_app_master_call.is_updated' => 0])
                ->limit($limit)
                ->orderBy('tbl_app_master_call.pick_datetime ASC')
                ->all();
    }

    public function getAppActivation() {
        return $this->hasOne(TblAppActivation::className(), ['activation_id' => 'activation_id']);
    }

    public function getAppMasterServiceId() {
        return $this->hasOne(TblAppMasterService::className(), ['request_url' => 'request_url']);
    }

    public function getParentData($master_id) {
        return $this->find()
                        ->select(['tbl_app_master_call.*'])
                        ->joinWith(['appMasterServiceId'])
                        ->where(['tbl_app_master_service.master_service_id' => $master_id, 'tbl_app_master_call.activation_id' => $this->activation_id, 'tbl_app_master_call.is_updated' => 0])
                        ->all();
    }

    public function updateRecordStatus($value) {
        return $this->updateAll(['pick_datetime' => date('Y-m-d H:i:s')], ['master_call_id' => $value]);
    }

    public function updateSucessRecordStatus($value) {
        return $this->updateAll(['response_datetime' => date('Y-m-d H:i:s')], ['master_call_id' => $value]);
    }

}
