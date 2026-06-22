<?php

namespace app\modules\organisation\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_project".
 *
 * @property string $project_code
 * @property string $project_group_code
 * @property string $project_name
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $updated_at
 * @property string $updated_by
 * @property string $local_name
 */
class TblProject extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_project';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
//            [['project_code'], 'required'],
                [['project_code'], 'number'],
//            [['project_code'], 'number', 'min' => 0],
//            [['project_code'], 'string', 'max' => 20],
            [['project_name'], 'string', 'max' => 100],
                [['org_master_code'], 'required', 'on' => 'create'],
                [['project_name'], 'required', 'on' => ['create', 'update']],
                [['project_group_code', 'project_name', 'created_by', 'updated_by', 'local_name', 'org_master_code'], 'string'],
                [['created_at', 'updated_at'], 'safe'],
                [['is_active'], 'integer'],
                [['is_active'], 'default', 'value' => 1],
                [['project_code'], 'unique'],
                [['project_name'], function ($attribute, $params) {
                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
                }, 'skipOnEmpty' => false, 'on' => 'create'],
                [['org_master_code'], 'string', 'max' => 25],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'project_code' => Yii::t('app', 'Code'),
            'project_group_code' => Yii::t('app', 'Project Group Code'),
            'project_name' => Yii::t('app', 'Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'local_name' => Yii::t('app', 'Local Name'),
            'org_master_code' => Yii::t('app', 'Company Name'),
        ];
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getOrgRecords() {
        $data = $this->find()
                ->where(['org_master_code' => $this->org_master_code])
                ->all();
        return ArrayHelper::map($data, 'project_group_code', 'project_group_code');
    }

    public function getProjectCode($projectGroupCode) {
        $projectCode = '';
        $data = $this->find()
                ->where(['project_group_code' => $projectGroupCode, 'org_master_code' => $this->org_master_code, 'is_active' => 1])
                ->one();
        if (!empty($data)) {
            $projectCode = $data->project_code;
        }
        return $projectCode;
    }

    public function getLocationCode() {
        return $this->hasMany(TblProjectLocations::className(), ['project_code' => 'project_code'])->orderBy('tbl_project_locations.created_at DESC');
    }

    public function getProjectFromOrg($org_master_code) {
        $projectCode = '';
        $data = $this->find()
                ->where(['org_master_code' => $org_master_code, 'is_active' => 1])
                ->one();
        if (!empty($data)) {
            $projectCode = $data->project_code;
        }
        return $projectCode;
    }

    public function getProject() {
        return $this->find()
                        ->where(['project_code' => $this->project_code])
                        ->one();
    }

}
