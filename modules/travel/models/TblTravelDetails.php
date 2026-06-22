<?php

namespace app\modules\travel\models;

use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_travel_details".
 *
 * @property string $travel_details_code
 * @property string $travel_code
 * @property string $time
 * @property string $lat_long
 * @property string $device_id
 */
class TblTravelDetails extends \app\models\ChildModel {
//    public $user_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_travel_details';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['travel_details_code'], 'required'],
            [['travel_details_code', 'travel_code', 'lat_long', 'device_id'], 'string'],
            [['time', 'battery_info', 'signal_strength', 'user_code'], 'safe'],
                //[['travel_details_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'travel_details_code' => Yii::t('app', 'Travel Details Code'),
            'travel_code' => Yii::t('app', 'Travel Code'),
            'time' => Yii::t('app', 'Time'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
        ];
    }

    public function getTravelDetails() {
        $data = $this->find()
                ->where(['travel_code' => $this->travel_code])
                ->orderBy('time asc')
                ->all();
        $latLong = [];
        if (!empty($data)) {
            $latLong = array_map(function($e) {
                return $e->lat_long;
            }, $data);
        }
        return $latLong;
    }

    public function getCurrentData($date, $dateTime, $prevDatetime, $org_user_data) {

//        $subQuery = $this->find()
//                ->select(['user_code' => 'tbl_travel.user_code', 'time' => 'max(time)'])
//                ->joinWith(['travelCode'])
//                ->where(['between', 'time', $prevDatetime, $dateTime])
//                ->andWhere(['>=', 'CAST(time as DATE)', $date])
//                ->groupBy('tbl_travel.user_code');
//        $result = $this->find()
//                ->joinWith(['travelCode'])
//                ->alias('tb')
//                ->select('tb.*')
//                ->innerJoin(['a' => $subQuery], 'tbl_travel.user_code=a.user_code and tb.time=a.time')
//                ->all();

        $subQuery = $this->find()
                ->select(['user_code' => 'tbl_travel_details.user_code', 'time' => 'max(time)'])
                ->where(['between', 'time', $prevDatetime, $dateTime])
                ->andWhere(['>=', 'CAST(time as DATE)', $date])
                ->andWhere(['is not', 'tbl_travel_details.user_code', NULL])
                ->andWhere(['tbl_travel_details.user_code' => $org_user_data])
                ->groupBy('tbl_travel_details.user_code');
        $result = $this->find()
                ->alias('tb')
                ->select('tb.*')
                ->innerJoin(['a' => $subQuery], 'tb.user_code=a.user_code and tb.time=a.time')
                ->limit(40)
                ->all();
        return $result;
    }

    public function getPrevData($date, $prevDatetime, $notUser, $org_user_data) {
//        $subQuery = $this->find()
//                ->select(['user_code' => 'tbl_travel.user_code', 'time' => 'max(time)'])
//                ->joinWith(['travelCode'])
//                ->where(['<=', 'time', $prevDatetime])
//                ->andWhere(['>=', 'CAST(time as DATE)', $date])
//                ->andWhere(['NOT IN', 'tbl_travel.user_code', $notUser])
//                ->andWhere(['travel_details_code' => ['1', '2', '3', '4']])
//                ->groupBy('tbl_travel.user_code');
//        $result = $this->find()
//                ->joinWith(['travelCode'])
//                ->alias('tb')
//                ->select('tb.*')
//                ->innerJoin(['a' => $subQuery], 'tbl_travel.user_code=a.user_code and tb.time=a.time')
//                ->all();
        $subQuery = $this->find()
                ->select(['user_code' => 'tbl_travel_details.user_code', 'time' => 'max(time)'])
                ->where(['<=', 'time', $prevDatetime])
                ->andWhere(['>=', 'CAST(time as DATE)', $date])
                ->andWhere(['NOT IN', 'tbl_travel_details.user_code', $notUser])
                ->andWhere(['tbl_travel_details.user_code' => $org_user_data])
//                ->andWhere(['travel_details_code' => ['1', '2', '3', '4']])
                ->andWhere(['is not', 'tbl_travel_details.user_code', NULL])
                ->groupBy('tbl_travel_details.user_code');
        $result = $this->find()
                ->alias('tb')
                ->select('tb.*')
                ->innerJoin(['a' => $subQuery], 'tb.user_code=a.user_code and tb.time=a.time')
                ->limit(40)
                ->all();
        return $result;
    }

    public function getTravelCode() {
        return $this->hasOne(TblTravel::className(), ['travel_code' => 'travel_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
