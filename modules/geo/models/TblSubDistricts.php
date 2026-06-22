<?php

namespace app\modules\geo\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_sub_districts".
 *
 * @property string $sub_district_code
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $sub_district_name
 * @property string $updated_at
 * @property string $updated_by
 * @property string $district_code
 * @property string $local_name
 */
class TblSubDistricts extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_sub_districts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['sub_district_code'], 'required'],
            [['sub_district_code', 'created_by', 'sub_district_name', 'updated_by', 'district_code', 'local_name'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['is_active'], 'integer'],
            [['sub_district_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'sub_district_code' => Yii::t('app', 'Sub District'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'sub_district_name' => Yii::t('app', 'Sub District Name'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'district_code' => Yii::t('app', 'District Code'),
            'local_name' => Yii::t('app', 'Local Name'),
        ];
    }

    public function getSubDistrictsList($district_code) {
        $data = $this->find()
                ->select(['sub_district_code', 'sub_district_name'])
                ->where(['district_code' => $district_code])
                ->all();
        $value = ArrayHelper::map($data, 'sub_district_code', 'sub_district_name');
        return $value;
    }

}
