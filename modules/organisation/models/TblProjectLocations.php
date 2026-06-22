<?php

namespace app\modules\organisation\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\usermanagement\models\TblUserLocations;

/**
 * This is the model class for table "tbl_project_locations".
 *
 * @property string $project_location_code
 * @property string $location_code
 * @property string $project_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblProjectLocations extends \app\models\ChildModel {

    public $region_code, $user_code, $org_type;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_project_locations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['project_location_code'], 'required'],
            [['project_code', 'created_by', 'updated_by'], 'safe'],
            [['created_at', 'updated_at', 'region_code', 'location_code', 'project_location_code'], 'safe'],
            [['project_location_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'project_location_code' => Yii::t('app', 'Project Location Code'),
            'location_code' => Yii::t('app', 'Location Code'),
            'project_code' => Yii::t('app', 'Project Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getSelectedLocation() {
        /* $data = $this->find()
          ->joinWith(['proLocationCode'])
          ->where(['project_code' => $this->project_code])
          ->andFilterWhere(['tbl_locations.region_code' => $this->region_code])
          ->all(); */

        $data = Yii::$app->general->getSpData('sp_portal_project_location', [$this->project_code, $this->region_code]);
        return ArrayHelper::map($data, 'location_code', 'location_code');
    }

    public function getExistMappedLocation() {
        return $this->find()
                        ->where(['location_code' => $this->location_code, 'project_code' => $this->project_code])
                        ->one();
    }

    public function getLocationCode() {
        return $this->find()
                        ->where(['project_code' => $this->project_code])
                        ->all();
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getUserLocationCode() {
        return $this->hasOne(TblUserLocations::className(), ['location_code' => 'location_code']);
    }

    public function getProLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function UserProjectLocation() {
        $query = $this->find()
                ->select(['tbl_project.project_name', 'tbl_locations.location_name'])
                ->joinWith(['projectCode', 'proLocationCode'])
                ->where(['tbl_project.org_master_code' => Yii::$app->general->getUserParentChildOrg($this->user_code, $this->org_type)])
                ->groupBy('tbl_project.project_name,tbl_locations.location_name')
                ->all();
        return $query;
    }

}
