<?php

namespace app\modules\organisation\models;

use Yii;

/**
 * This is the model class for table "tbl_project_group".
 *
 * @property string $project_group_code
 * @property string $project_group_name
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $updated_at
 * @property string $updated_by
 * @property string $local_name
 */
class TblProjectGroup extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_project_group';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['project_group_code'], 'required'],
            [['project_group_code', 'project_group_name', 'created_by', 'updated_by', 'local_name'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['is_active'], 'integer'],
            [['project_group_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'project_group_code' => Yii::t('app', 'Project Group Code'),
            'project_group_name' => Yii::t('app', 'Project Group Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'local_name' => Yii::t('app', 'Local Name'),
        ];
    }

}
