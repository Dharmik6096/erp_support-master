<?php

namespace app\modules\organisation\models;

use Yii;
use app\modules\geo\models\TblStates;
use \yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_project_state".
 *
 * @property string $project_code
 * @property string $state_code
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $updated_at
 * @property string $updated_by
 */
class TblProjectState extends \app\models\ChildModel {

    public $state_name;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_project_state';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['project_code', 'state_code'], 'required'],
            [['project_code', 'state_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['is_active'], 'integer'],
            [['project_code', 'state_code'], 'unique', 'targetAttribute' => ['project_code', 'state_code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'project_code' => Yii::t('app', 'Project Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getStateCode() {
        return $this->hasOne(TblStates::className(), ['state_code' => 'state_code']);
    }

    public function getStateList($project_code) {
        $data = $this->find()
                ->select(['tbl_states.state_code', 'tbl_states.state_name'])
                ->joinWith(['stateCode'])
                ->where(['tbl_project_state.project_code' => $project_code])
                ->all();
        $value = ArrayHelper::map($data, 'state_code', 'state_name');
        return $value;
    }

}
