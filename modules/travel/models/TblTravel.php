<?php

namespace app\modules\travel\models;

use Yii;
use app\modules\installation\models\TblInstallation;
use app\modules\complaint\models\TblComplaint;
use yii\helpers\ArrayHelper;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_travel".
 *
 * @property string $travel_code
 * @property string $start_datetime
 * @property string $device_id
 * @property string $job_id
 * @property string $job_type
 * @property string $vehicle_type
 * @property string $user_code
 * @property string $start_lat_long
 * @property string $end_lat_long
 * @property string $end_datettime
 */
class TblTravel extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_travel';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['travel_code'], 'required'],
            [['travel_code', 'device_id', 'job_id', 'job_type', 'vehicle_type', 'user_code', 'start_lat_long', 'end_lat_long'], 'string'],
            [['start_datetime', 'end_datettime', 'assign_by', 'start_date_time', 'end_date_time'], 'safe'],
            [['travel_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'travel_code' => Yii::t('app', 'Travel Code'),
            'start_datetime' => Yii::t('app', 'Start Date'),
            'device_id' => Yii::t('app', 'Device ID'),
            'job_id' => Yii::t('app', 'Job ID'),
            'job_type' => Yii::t('app', 'Job Type'),
            'vehicle_type' => Yii::t('app', 'Vehicle Type'),
            'user_code' => Yii::t('app', 'User Code'),
            'start_lat_long' => Yii::t('app', 'Start Lat Long'),
            'end_lat_long' => Yii::t('app', 'End Lat Long'),
            'end_datettime' => Yii::t('app', 'End Date'),
        ];
    }

    public function getInstallation() {
        return $this->hasOne(TblInstallation::className(), ['installation_code' => 'job_id']);
    }

    public function getComplaint() {
        return $this->hasOne(TblComplaint::className(), ['complaint_code' => 'job_id']);
    }

    public function getTravelCodes($from_date, $to_date) {
        $data = $this->find()
                ->where(['between', 'CAST(start_datetime AS DATE)', date('Y-m-d', strtotime($from_date)), date('Y-m-d', strtotime($to_date))])
                ->andWhere(['user_code' => $this->user_code])
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'travel_code', function($data) {
                        $name = 'New Installation';
                        if ($data->job_id == 1001) {
                            $name = 'Other';
                        } else if ($data->job_id == 1002) {
                            $name = 'Complain from call';
                        } else if ($data->job_type == 'installation') {
                            $name = Yii::$app->general->getforeignkey($data->installation, 'vlcc_detail');
                        } else if ($data->job_type == 'complaint') {
                            $name = Yii::$app->general->getforeignkey($data->complaint, 'vlcc_name');
                        }
                        return $data->job_id . ' - ' . $name;
                    });
        }
        return $value;
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
