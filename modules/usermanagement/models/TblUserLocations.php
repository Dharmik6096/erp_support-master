<?php

namespace app\modules\usermanagement\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblLocations;
use app\modules\organisation\models\TblProjectLocations;

/**
 * This is the model class for table "tbl_user_locations".
 *
 * @property string $user_location_code
 * @property string $location_code
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblUserLocations extends \app\models\ChildModel {

    public $region_code, $name;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_user_locations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['user_location_code'], 'required'],
            [['user_location_code', 'user_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'region_code', 'name'], 'safe'],
            [['user_location_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'user_location_code' => Yii::t('app', 'User Location Code'),
            'location_code' => Yii::t('app', 'Location Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getSelectedLocation() {
        $data = $this->find()
                ->joinWith(['locationCode'])
                ->where(['user_code' => $this->user_code])
                ->andFilterWhere(['tbl_locations.region_code' => $this->region_code])
                ->all();
        return ArrayHelper::map($data, 'location_code', 'location_code');
    }

    public function getExistMappedLocation() {
        return $this->find()
                        ->where(['location_code' => $this->location_code, 'user_code' => $this->user_code])
                        ->one();
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getProjectLocUsers($project_code) {
//        $data = $this->find()
//                ->where(['location_code' => $locations])
//                ->andWhere(['!=', 'user_code', ''])
//                ->andWhere(['IS NOT', 'user_code', NULL])
//                ->all();
        $data = $this->find()->select(['tbl_user_locations.user_code', 'user.name'])
                ->joinWith(['projectUserLocation', 'userCode'])
                ->where(['tbl_project_locations.project_code' => $project_code])
                ->andWhere(['!=', 'user.user_code', ''])
                ->andWhere(['IS NOT', 'user.user_code', NULL])
                ->orderBy('user.name ASC')
                ->all();
        $value = ArrayHelper::map($data, 'user_code', 'name');
        return $value;
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function getProjectUserLocation() {
        return $this->hasMany(TblProjectLocations::className(), ['location_code' => 'location_code']);
    }

}
