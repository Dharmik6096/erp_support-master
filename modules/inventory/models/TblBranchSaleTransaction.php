<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\inventory\models\TblBranchSale;

/**
 * This is the model class for table "tbl_branch_sale_transaction".
 *
 * @property int $branch_sale_transaction_code
 * @property int $branch_sale_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $rate
 * @property int $amount
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblBranchSaleTransaction extends \app\models\ChildModel {

    public $item_code, $is_serial_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_branch_sale_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['branch_sale_code', 'qty'], 'integer'],
                [['product_code', 'sr_no', 'rate', 'amount', 'created_by', 'updated_by', 'item_code', 'is_serial_no', 'grep_no', 'password', 'branch_sale_transaction_code'], 'safe'],
                [['created_at', 'updated_at'], 'safe'],
                [['item_code'], 'validateProduct', 'skipOnError' => false],
                [['product_code'], 'required'],
                ['sr_no', 'unique', 'targetAttribute' => ['sr_no', 'product_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
            // [['product_code'], 'exist', 'skipOnError' => false, 'targetClass' => TblGeneralMaster::className(), 'targetAttribute' => ['product_code' => 'master_code', 'tbl_general_master.machine_type' => 'asdc']],
            [['sr_no'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->productCode, 'is_serial_no') == 1;
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblmaterialdispatchtransaction-is_serial_no').val() == '1'; 
          }"],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'branch_sale_transaction_code' => Yii::t('app', 'Branch Sale Transaction Code'),
            'branch_sale_code' => Yii::t('app', 'Branch Sale Code'),
            'product_code' => Yii::t('app', 'Spare'),
            'sr_no' => Yii::t('app', 'Serial No.'),
            'qty' => Yii::t('app', 'Qty'),
            'rate' => Yii::t('app', 'Rate'),
            'amount' => Yii::t('app', 'Amount'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'item_code' => Yii::t('app', 'Machine'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblBranchSaleTransactionQuery the active query used by this AR class.
     */
    // public static function find() {
    //     return new TblBranchSaleTransactionQuery(get_called_class());
    // }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code'])->andWhere(['tbl_general_master.master_type' => ['machine_type', 'spare_type']]);
    }

    public function getErpItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code'])->andWhere(['tbl_general_master.master_type' => 'spare_type']);
    }

    public function validateProduct($attribute, $params) {
        $data = $this->erpItemCode;
        if (!empty($data)) {
            $this->product_code = $data->master_code;
        }
    }

    public function getMaterialDispCode() {
        return $this->hasOne(TblMaterialDispatch::className(), ['material_dispatch_code' => 'material_dispatch_code']);
    }

    public function getBranchSaleTransaction($id) {
        return $this->find()->where(['branch_sale_code' => $id])->all();
    }

    public function checkProduct($product_code, $user_coded, $branch_sale_code) {
        $query = $this->find()
                ->where(['branch_sale_code' => $branch_sale_code, 'product_code' => $product_code]);
        return $query->one();
        ;
    }

    public function findModel($code) {
        if (($model = $this::find()->where(['branch_sale_code' => $code])->all()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
