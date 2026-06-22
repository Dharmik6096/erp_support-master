<?php

namespace app\modules\inventory\models;

use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblOrganisationMaster;
use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_material_stock_opening".
 *
 * @property string $stock_opening_code
 * @property string $product_code
 * @property int $qty
 * @property int $type
 * @property string $opening_date
 * @property string $transaction_date
 * @property string $org_master_code
 * @property string $user_code
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialStockOpening extends \app\models\ChildModel
{
    public $user_filter, $material_type;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_material_stock_opening';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['material_type'], 'default', 'value' => 0],
            [['stock_opening_code', 'org_master_code', 'type', 'opening_date'], 'required'],
            [['stock_opening_code', 'org_master_code', 'user_code', 'remarks', 'created_by', 'updated_by'], 'string'],
            [['qty', 'type'], 'integer'],
            [['opening_date', 'product_code','transaction_date', 'created_at', 'updated_at', 'user_filter', 'material_type'], 'safe'],
            [['stock_opening_code'], 'unique'],
            [['user_code'], 'unique', 'targetAttribute' => ['user_code', 'product_code', 'org_master_code', 'opening_date', 'type'], 'message' => 'Product already added for this user.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'stock_opening_code' => 'Stock Opening Code',
            'product_code' => 'Product',
            'qty' => 'Quantity',
            'type' => 'Type',
            'opening_date' => 'Opening Date',
            'transaction_date' => 'Transaction Date',
            'org_master_code' => 'Organisation',
            'user_code' => 'User',
            'remarks' => 'Remarks',
            'sr_no' => 'Sr No.',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    public function getProductCode()
    {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getOrgMasterCode()
    {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getUserCode()
    {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }
}
