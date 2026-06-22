<?php

namespace app\modules\organisation\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_plant".
 *
 * @property string $plant_code
 * @property string $contact_person
 * @property string $plant_name
 * @property string $district_code
 * @property string $hamlet_code
 * @property string $state_code
 * @property string $sub_district_code
 * @property string $village_code
 * @property string $local_name
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $project_code
 * @property int $is_active
 * @property string $mobile_no
 * @property string $local_contact_person_name
 * @property string $email
 * @property string $description
 * @property int $capacity
 * @property string $valid_from
 */
class TblPlant extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_plant';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['plant_code'], 'required'],
            [['plant_code', 'contact_person', 'plant_name', 'district_code', 'hamlet_code', 'state_code', 'sub_district_code', 'village_code', 'local_name', 'created_by', 'updated_by', 'project_code', 'mobile_no', 'local_contact_person_name', 'email', 'description'], 'string'],
            [['created_at', 'updated_at', 'valid_from'], 'safe'],
            [['is_active', 'capacity'], 'integer'],
            [['plant_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'plant_code' => Yii::t('app', 'Plant Code'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'plant_name' => Yii::t('app', 'Plant Name'),
            'district_code' => Yii::t('app', 'District Code'),
            'hamlet_code' => Yii::t('app', 'Hamlet Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'sub_district_code' => Yii::t('app', 'Sub District Code'),
            'village_code' => Yii::t('app', 'Village Code'),
            'local_name' => Yii::t('app', 'Local Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'project_code' => Yii::t('app', 'Project Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'local_contact_person_name' => Yii::t('app', 'Local Contact Person Name'),
            'email' => Yii::t('app', 'Email'),
            'description' => Yii::t('app', 'Description'),
            'capacity' => Yii::t('app', 'Capacity'),
            'valid_from' => Yii::t('app', 'Valid From'),
        ];
    }

    public function getProjectCodes($plant_codes) {
        $data = $this->find()
                ->where(['plant_code' => $plant_codes])
                ->asArray()
                ->all();
        return ArrayHelper::map($data, 'plant_code', 'project_code');
    }

    public function getPlantList($district_code) {
        $data = $this->find()
                ->select(['plant_code', 'plant_name'])
                ->where(['district_code' => $district_code])
                ->all();
        $value = ArrayHelper::map($data, 'plant_code', 'plant_name');
        return $value;
    }

}
