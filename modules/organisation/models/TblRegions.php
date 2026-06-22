<?php

namespace app\modules\organisation\models;

use Yii;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_regions".
 *
 * @property string $region_code
 * @property string $region_name
 * @property string $state_code
 * @property string $district_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblRegions extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_regions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['is_active'], 'default', 'value' => 1],
            [['region_name', 'state_code', 'district_code'], 'required'],
            [['region_name', 'state_code', 'district_code', 'created_by', 'updated_by'], 'string'],
            [['is_active'], 'integer'],
            [['region_name', 'district_code', 'state_code', 'created_at', 'updated_at', 'org_master_code'], 'safe'],
            [['region_code'], 'unique'],
            //  [['region_code'], 'number', 'min' => 0],
            //[['region_code'], 'string', 'max' => 25],
            [['region_name'], 'string', 'max' => 100],
            [['region_name'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'region_code' => Yii::t('app', 'Code'),
            'region_name' => Yii::t('app', 'Name'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'org_master_code' => Yii::t('app', 'Branch'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblRegionsQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblRegionsQuery(get_called_class());
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getBranchCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

}
