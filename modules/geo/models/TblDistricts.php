<?php

namespace app\modules\geo\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_districts".
 *
 * @property string $district_code
 * @property string $created_at
 * @property string $created_by
 * @property string $district_name
 * @property int $is_active
 * @property string $updated_at
 * @property string $updated_by
 * @property string $state_code
 * @property string $local_name
 *
 * @property TblStates $stateCode
 * @property TblStates $stateCode0
 */
class TblDistricts extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_districts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['district_code'], 'required'],
            [['district_code', 'created_by', 'district_name', 'updated_by', 'state_code', 'local_name'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['is_active'], 'integer'],
            [['district_code'], 'unique'],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => TblStates::className(), 'targetAttribute' => ['state_code' => 'state_code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => TblStates::className(), 'targetAttribute' => ['state_code' => 'state_code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'district_code' => Yii::t('app', 'District Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'district_name' => Yii::t('app', 'District Name'),
            'is_active' => Yii::t('app', 'Is Active'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'state_code' => Yii::t('app', 'State Code'),
            'local_name' => Yii::t('app', 'Local Name'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode0() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictsList($state_code) {
        $data = $this->find()
                ->select(['district_code', 'district_name'])
                ->where(['state_code' => $state_code])
                ->all();
        $value = ArrayHelper::map($data, 'district_code', 'district_name');
        return $value;
    }

}
