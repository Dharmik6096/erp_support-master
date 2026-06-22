<?php

namespace app\modules\organisation\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_mcc".
 *
 * @property string $mcc_code
 * @property string $plant_code
 * @property string $contact_person
 * @property string $created_at
 * @property string $created_by
 * @property string $description
 * @property string $email
 * @property int $is_active
 * @property string $mobile_no
 * @property string $mcc_name
 * @property string $updated_at
 * @property string $updated_by
 * @property string $district_code
 * @property string $hamlet_code
 * @property string $state_code
 * @property string $sub_district_code
 * @property string $project_code
 * @property string $village_code
 * @property string $local_name
 * @property string $local_contact_person_name
 * @property int $capacity
 * @property string $valid_from
 * @property int $is_plant
 */
class TblMcc extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_mcc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['mcc_code'], 'required'],
            [['mcc_code', 'plant_code', 'contact_person', 'created_by', 'description', 'email', 'mobile_no', 'mcc_name', 'updated_by', 'district_code', 'hamlet_code', 'state_code', 'sub_district_code', 'project_code', 'village_code', 'local_name', 'local_contact_person_name'], 'string'],
            [['created_at', 'updated_at', 'valid_from'], 'safe'],
            [['is_active', 'capacity', 'is_plant'], 'integer'],
            [['mcc_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'mcc_code' => Yii::t('app', 'Mcc Code'),
            'plant_code' => Yii::t('app', 'Plant Code'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'description' => Yii::t('app', 'Description'),
            'email' => Yii::t('app', 'Email'),
            'is_active' => Yii::t('app', 'Is Active'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'mcc_name' => Yii::t('app', 'Mcc Name'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'district_code' => Yii::t('app', 'District Code'),
            'hamlet_code' => Yii::t('app', 'Hamlet Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'sub_district_code' => Yii::t('app', 'Sub District Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'village_code' => Yii::t('app', 'Village Code'),
            'local_name' => Yii::t('app', 'Local Name'),
            'local_contact_person_name' => Yii::t('app', 'Local Contact Person Name'),
            'capacity' => Yii::t('app', 'Capacity'),
            'valid_from' => Yii::t('app', 'Valid From'),
            'is_plant' => Yii::t('app', 'Is Plant'),
        ];
    }

    public function getProjectCodes($mcc_codes) {
        $data = $this->find()
                ->where(['mcc_code' => $mcc_codes])
                ->asArray()
                ->all();
        return ArrayHelper::map($data, 'mcc_code', 'project_code');
    }

    public function getMccList($plant_code) {
        $data = $this->find()
                ->select(['mcc_code', 'mcc_name'])
                ->where(['plant_code' => $plant_code])
                ->all();
        $value = ArrayHelper::map($data, 'mcc_code', 'mcc_name');
        return $value;
    }

}
