<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_user_branch_mapping_history".
 *
 * @property int $id
 * @property int $user_branch_mapping_code
 * @property string $user_code
 * @property string $organization_code
 * @property string $organization_type
 * @property string $employee_code
 * @property string $created_at
 * @property string $updated_at
 * @property string $created_by
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblUserBranchMappingHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_branch_mapping_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_branch_mapping_code'], 'safe'],
            [['user_code', 'organization_code', 'organization_type', 'employee_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_branch_mapping_code' => Yii::t('app', 'User Branch Mapping Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'organization_code' => Yii::t('app', 'Organization Code'),
            'organization_type' => Yii::t('app', 'Organization Type'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
