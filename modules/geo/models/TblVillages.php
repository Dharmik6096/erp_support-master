<?php

namespace app\modules\geo\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_villages".
 *
 * @property string $village_code
 * @property string $village_name
 * @property string $sub_district_code
 * @property string $local_name
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblVillages extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_villages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['village_code'], 'required'],
            [['village_code', 'village_name', 'sub_district_code', 'local_name', 'created_by', 'updated_by'], 'string'],
            [['is_active'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['village_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'village_code' => Yii::t('app', 'Village Code'),
            'village_name' => Yii::t('app', 'Village Name'),
            'sub_district_code' => Yii::t('app', 'Sub District Code'),
            'local_name' => Yii::t('app', 'Local Name'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getVillagesList($sub_district_code) {
        $data = $this->find()
                ->select(['village_code', 'village_name'])
                ->where(['sub_district_code' => $sub_district_code])
                ->all();
        $value = ArrayHelper::map($data, 'village_code', 'village_name');
        return $value;
    }

}
