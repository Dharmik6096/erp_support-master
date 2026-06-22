<?php

namespace app\modules\geo\models;

use Yii;

/**
 * This is the model class for table "tbl_states".
 *
 * @property string $state_code
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $state_name
 * @property string $updated_at
 * @property string $updated_by
 * @property string $local_name
 *
 * @property TblDistricts[] $tblDistricts
 * @property TblDistricts[] $tblDistricts0
 */
class TblStates extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_states';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['state_code'], 'required'],
            [['state_code', 'created_by', 'state_name', 'updated_by', 'local_name'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['is_active'], 'integer'],
            [['state_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'state_code' => Yii::t('app', 'State Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'state_name' => Yii::t('app', 'State Name'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'local_name' => Yii::t('app', 'Local Name'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTblDistricts() {
        return $this->hasMany(TblDistricts::className(), ['state_code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTblDistricts0() {
        return $this->hasMany(TblDistricts::className(), ['state_code' => 'state_code']);
    }

}
