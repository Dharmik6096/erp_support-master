<?php

namespace app\modules\trip\models;

use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_trip_subordinates".
 *
 * @property int $trip_subordinate_code
 * @property string $trip_code
 * @property string $user_code
 */
class TblTripSubordinates extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_trip_subordinates';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['trip_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'user_code'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'trip_subordinate_code' => Yii::t('app', 'Trip Subordinate Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'user_code' => Yii::t('app', 'Sub Ordinates'),
        ];
    }

    public function getRecord() {
        return $this->find()
                        ->where(['user_code' => $this->user_code, 'trip_code' => $this->trip_code])
                        ->one();
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
