<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_material_stock_transaction".
 *
 * @property int $stock_transaction_code
 * @property int $material_stock_code
 * @property int $old_qty
 * @property int $new_qty
 * @property int $qty
 * @property string $product_code
 * @property string $sr_no
 * @property int $type
 * @property string $org_master_code
 * @property string $user_code
 * @property string $transaction_date
 * @property string $transaction_type
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialStockTransaction extends \app\models\ChildModel {

    public $user_filter;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_stock_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['material_stock_code'], 'required'],
            [['to_org_master_code', 'to_user_code', 'transaction_date'], 'required', 'except' => 'BranchSale'],
            [['material_stock_code', 'old_qty', 'new_qty', 'qty', 'type'], 'integer'],
            [['product_code', 'sr_no', 'transaction_type', 'created_by', 'updated_by'], 'string'],
            [['from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'remarks', 'transaction_date', 'created_at', 'updated_at', 'lat_long', 'device_id', 'grep_no', 'password', 'invoice_no', 'dispatch_date', 'is_tag', 'spare_tag_no'], 'safe'],
            [['is_tag'], 'default', 'value' => 0]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'stock_transaction_code' => Yii::t('app', 'Stock Transaction Code'),
            'material_stock_code' => Yii::t('app', 'Material Stock Code'),
            'old_qty' => Yii::t('app', 'Old Qty'),
            'new_qty' => Yii::t('app', 'New Qty'),
            'qty' => Yii::t('app', 'Qty'),
            'product_code' => Yii::t('app', 'Product'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'type' => Yii::t('app', 'Type'),
            'transaction_date' => Yii::t('app', 'Transaction Date'),
            'transaction_type' => Yii::t('app', 'Transaction Type'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'from_user_code' => Yii::t('app', 'From User'),
            'from_org_master_code' => Yii::t('app', 'From Org'),
            'to_user_code' => Yii::t('app', 'To User'),
            'to_org_master_code' => Yii::t('app', 'To Org'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialStockTransactionQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialStockTransactionQuery(get_called_class());
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'from_user_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'from_org_master_code']);
    }

    public function getToUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'to_user_code']);
    }

    public function getToOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'to_org_master_code']);
    }

    public function getTransactionStock(){
        $item_code = Yii::$app->general->getforeignkey($this->productCode, 'item_code');
        $tblGeneralMaster = new TblGeneralMaster();
        $product_codes = $tblGeneralMaster->getSimilarProduct($item_code);
        $query = $this->find()
                ->where(['in','product_code',$product_codes])
                // ->andWhere(['type' => $this->type])
                ->andWhere(['sr_no' => $this->sr_no])
                ->orderBy('created_at DESC');
        return $query->one();
    }
}
