<?php

namespace app\modules\organisation\models;

use Yii;

/**
 * This is the model class for table "tbl_project_history".
 *
 * @property int $id
 * @property string $project_code
 * @property string $project_group_code
 * @property string $project_name
 * @property string $created_at
 * @property string $created_by
 * @property int $is_active
 * @property string $updated_at
 * @property string $updated_by
 * @property string $local_name
 * @property string $org_master_code
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblProjectHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_project_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['project_code'], 'required'],
            [['project_code', 'project_group_code', 'project_name', 'created_by', 'updated_by', 'local_name', 'org_master_code', 'operation_type', 'history_created_by'], 'string'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
            [['is_active'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'project_code' => Yii::t('app', 'Project Code'),
            'project_group_code' => Yii::t('app', 'Project Group Code'),
            'project_name' => Yii::t('app', 'Project Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'is_active' => Yii::t('app', 'Is Active'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'local_name' => Yii::t('app', 'Local Name'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblProjectHistoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblProjectHistoryQuery(get_called_class());
    }
}
