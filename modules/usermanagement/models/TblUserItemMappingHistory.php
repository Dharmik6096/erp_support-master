<?php

namespace app\modules\usermanagement\models;

use Yii;

/**
 * This is the model class for table "tbl_user_organization_mapping_history".
 *
 * @property string $user_item_mapping_code
 * @property string $role_name
 * @property int $mapped_item_code
 * @property string $product_code
 * @property string $product_type
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblUserItemMappingHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_item_mapping_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_item_mapping_code','role_name', 'mapped_item_code', 'product_code','product_type','created_at','created_by','updated_at','updated_by'], 'safe'],
            [['history_created_at','history_created_by'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            
        ];
    }
}
