<?php

namespace app\modules\organisation\models;

use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblRegions;

/**
 * This is the model class for table "tbl_locations".
 *
 * @property string $location_code
 * @property string $location_name
 * @property string $state_code
 * @property string $district_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblLocations extends \app\models\ChildModel {

    public $location;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_locations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['location_name', 'region_code'], 'required', 'except' => 'locationMapping'],
//            [['location_code'], 'number'],
//            [['location_code'], 'number', 'min' => 0],
//            [['location_code'], 'string', 'max' => 25],
//            [['location_name'], 'string', 'max' => 100],
            [['location_name', 'state_code', 'district_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'region_code', 'location'], 'safe'],
            [['is_active'], 'default', 'value' => 1],
            [['location_code'], 'unique'],
            ['location_name', 'unique', 'targetAttribute' => ['location_name', 'region_code', 'location_type'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
            [['location_name'], function ($attribute, $params) {
            Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
        }, 'skipOnEmpty' => false,],];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'location_code' => Yii::t('app', 'Code'),
            'location_name' => Yii::t('app', 'Name'),
            'state_code' => Yii::t('app', 'State'),
            'district_code' => Yii::t('app', 'District'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'region_code' => Yii::t('app', 'Region'),
            'location_type' => Yii::t('app', 'Type'),
        ];
    }

    public function getRegionCode() {
        return $this->hasOne(TblRegions::className(), ['region_code' => 'region_code']);
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getDistrictCode() {
        return $this->hasOne(TblDistricts::className(), ['district_code' => 'district_code']);
    }

    public function getOrgLocationCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['location_code' => 'location_code']);
    }

    public function getTbllocationdata($param = NULL, $type = 'USER', $code = NULL) {
        $this->load($param);
        $data = $this->find()->where(['IS NOT', 'tbl_locations.location_type', NULL]);
        if ($type == 'PROJECT') {
            $data->joinWith(['regionCode', 'orgLocationCode']);
            $command = Yii::$app->db->createCommand('SELECT code from [F_ORG_DETAILS](' . $code . ')');
            $org_codes = $command->queryAll();
            if (!empty($org_codes)) {
                $org_codes = array_map(function($e) {
                    return $e['code'];
                }, $org_codes);
            }

            $data->andFilterWhere(['tbl_organisation_master.org_master_code' => $org_codes]);
        } else {
            $data->joinWith(['regionCode']);
            $data->andFilterWhere(['tbl_regions.org_master_code' => $code]);
        }

        $data = $data->andFilterWhere(['tbl_locations.region_code' => $this->region_code])
                ->all();
        $return_array = [];
        foreach ($data as $row) {
            $region = Yii::$app->general->getforeignkey($row->regionCode, 'region_name');
            $return_array[$region][$row->location_code] = $row->location_name;
        }
        return $return_array;
    }

    public function getLocationDetail() {
        return $this->find()->where(['region_code' => $this->region_code, 'location_name' => $this->location_name])->orderBy('location_type DESC')->one();
    }

}
