<?php

namespace app\modules\usermanagement\models;

use Yii;

/**
 * This is the model class for table "tbl_user_organization_mapping_history".
 *
 * @property int $id
 * @property string $user_organization_mapping_code
 * @property int $is_active
 * @property string $organization_code
 * @property string $organization_type
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblUserOrganizationMappingHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_organization_mapping_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_organization_mapping_code', 'organization_code', 'organization_type', 'user_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'string'],
            [['is_active'], 'integer'],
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
            'user_organization_mapping_code' => Yii::t('app', 'User Organization Mapping Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'organization_code' => Yii::t('app', 'Organization Code'),
            'organization_type' => Yii::t('app', 'Organization Type'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblUserOrganizationMappingHistoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblUserOrganizationMappingHistoryQuery(get_called_class());
    }
}
