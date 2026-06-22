<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_material_stock".
 *
 * @property int $material_stock_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $type
 * @property string $org_master_code
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialStock extends \app\models\ChildModel {

    public $to_org_master_code, $product_name;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_stock';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['material_stock_code'], 'required'],
            [['material_stock_code', 'qty', 'type'], 'integer'],
            [['product_code', 'sr_no', 'org_master_code', 'user_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'grep_no', 'password', 'invoice_no', 'dispatch_date', 'remarks', 'is_tag', 'spare_tag_no'], 'safe'],
            [['material_stock_code'], 'unique'],
            [['is_tag'], 'default', 'value' => 0],
            [['sr_no'], 'checkSrNo', 'on' => 'tagsrnoupdate']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'material_stock_code' => Yii::t('app', 'Code'),
            'product_code' => Yii::t('app', 'Product'),
            'sr_no' => Yii::t('app', 'Sr. No.'),
            'qty' => Yii::t('app', 'Qty'),
            'type' => Yii::t('app', 'Type'),
            'org_master_code' => Yii::t('app', 'Organization'),
            'user_code' => Yii::t('app', 'User'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'f_from_date' => Yii::t('app', 'From Date'),
            'f_to_date' => Yii::t('app', 'To Date'),
            'grep_no' => Yii::t('app', 'Grep No.'),
            'spare_tag_no' => Yii::t('app', 'Spare Tag No.'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialStockQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialStockQuery(get_called_class());
    }

    public function getCurrentStock() {
        $query = $this->find()
                ->where(['product_code' => $this->product_code, 'user_code' => $this->user_code, 'org_master_code' => $this->org_master_code, 'type' => $this->type]);
        if (empty($this->sr_no)) {
            $query->andWhere("sr_no = '' OR sr_no is null");
        } else {
            $query->andWhere(['sr_no' => $this->sr_no]);
        }
        return $query->one();
    }

    public function ProcessTransfer($material, $api_data = NULL) {
        $saveModel = [];
        $deleteModel = [];
        $inc = 0;
        foreach ($material as $model) {
            $record = new TblMaterialStock();
            $record->attributes = $model;
            $accept_qty = (int) $model['qty'];
            $record = TblMaterialStock::findOne($model['material_stock_code']);
            if (!empty($record) && $record->qty > 0) {
                $old_qty = $record->qty;
                $historyModel = new TblMaterialStockHistory();
                Yii::$app->operation->history($record, $historyModel, 'UPDATE');
                $record->qty = $old_qty - $accept_qty;
                !empty($api_data['remarks']) ? $record->remarks = $api_data['remarks'] : NULL;
                $saveModel[] = $record;
                $saveModel[] = $historyModel;
                $stock = new TblMaterialIntransit();
                $stock->intransit_code = Yii::$app->general->getUniqueKey($inc);
                $inc++;
                $stock->attributes = $record->attributes;
                $stock->attributes = $api_data;
                $stock->qty = $accept_qty;
                $stock->from_org_master_code = $record->org_master_code;
                $stock->from_user_code = $record->user_code;
                $stock->type = $record->type;
                $saveModel[] = $stock;

                $stocktrn = new TblMaterialStockTransaction();
                $stocktrn->material_stock_code = $record->material_stock_code;
                $stocktrn->attributes = $api_data;
                $stocktrn->attributes = $stock->attributes;
                $stocktrn->old_qty = $old_qty;
                $stocktrn->new_qty = $accept_qty;
                $stocktrn->qty = $old_qty - $accept_qty;
                $stocktrn->transaction_type = 'transferred';
                $saveModel[] = $stocktrn;
            }
        }
        return [$saveModel, $deleteModel];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getSerialNo($product_code, $user_code) {
        $ItemCode = TblGeneralMaster::find()
                ->select(['item_code'])
                ->where(['master_code' => $product_code]);
        $spareCode = TblGeneralMaster::find()
                ->select(['master_code'])
                ->where(['item_code' => $ItemCode]);
        $data = $this->find()
                ->select(['sr_no', 'grep_no'])
                ->where(['tbl_material_stock.user_code' => $user_code, 'tbl_material_stock.product_code' => $spareCode])
                ->andWhere(['!=', 'sr_no', ''])
                ->andWhere(['IS NOT', 'tbl_material_stock.sr_no', NULL])
                ->andWhere(['>', 'qty', 0])
                ->andWhere(['type' => 0])
                ->distinct()
                ->orderBy('sr_no')
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, function($data) {
                        return $data->grep_no . '###' . $data->sr_no;
                    }, function($data) {
                        return $data->grep_no . '(' . $data->sr_no . ')';
                    });
        }
        return $value;
    }

    public function getGrepNo($product_code, $user_code, $srNo) {
        $ItemCode = TblGeneralMaster::find()
                ->select(['item_code'])
                ->where(['master_code' => $product_code]);
        $spareCode = TblGeneralMaster::find()
                ->select(['master_code'])
                ->where(['item_code' => $ItemCode]);
        $data = $this->find()
                ->select(['grep_no'])
                ->where(['tbl_material_stock.user_code' => $user_code, 'tbl_material_stock.product_code' => $spareCode, 'tbl_material_stock.sr_no' => $srNo])
                ->one();
        return $data;
    }

    public function getGrepNoList($product_code, $user_code, $srNo) {
        $ItemCode = TblGeneralMaster::find()
                ->select(['item_code'])
                ->where(['master_code' => $product_code]);
        $spareCode = TblGeneralMaster::find()
                ->select(['master_code'])
                ->where(['item_code' => $ItemCode]);
        $data = $this->find()
                ->select(['grep_no'])
                ->where(['tbl_material_stock.user_code' => $user_code, 'tbl_material_stock.product_code' => $spareCode, 'tbl_material_stock.sr_no' => $srNo])
                ->andWhere(['>', 'tbl_material_stock.qty', 0])
                ->andWhere(['tbl_material_stock.type' => 0])
                ->all();
        $value = [];

        if (!empty($data)) {
            foreach ($data as $d) {
                if (!empty($d->grep_no)) {
                    $value[$d->grep_no] = $d->grep_no;
                }
            }
        }
        return $value;
    }

    public function getItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['item_code' => 'product_code']);
    }

    public function getItemProducts() {
        return $this->hasMany(TblGeneralMaster::className(), ['item_code' => 'product_code']);
    }

    public function getStockTransaction() {
        return $this->hasMany(TblMaterialStockTransaction::className(), ['material_stock_code' => 'material_stock_code']);
    }

    public function getLastTransactionDate() {
        return $this->hasOne(TblMaterialStockTransaction::className(), ['material_stock_code' => 'material_stock_code'])->orderBy('tbl_material_stock_transaction.transaction_date DESC');
    }

    public function checkSrNo($attribute, $params) {
        if (!empty($this->sr_no)) {
            $item_code = $this->productCode->item_code;
            $count = $this->find()
                    ->joinWith('productCode')
                    ->where(['tbl_general_master.item_code' => $item_code, 'tbl_material_stock.sr_no' => $this->sr_no])
                    ->andWhere(['>', 'tbl_material_stock.qty', 0])
                    ->count();
            if ($count > 0) {
                $this->addError('sr_no', Yii::t('app/validation', 'Sr.No. already available in stock.'));
                return FALSE;
            } else {
                $count = TblMaterialIntransit::find()
                        ->joinWith('productCode')
                        ->where(['tbl_general_master.item_code' => $item_code, 'tbl_material_intransit.sr_no' => $this->sr_no])
                        ->andWhere(['>', 'tbl_material_intransit.qty', 0])
                        ->count();
                if ($count > 0) {
                    $this->addError('sr_no', Yii::t('app/validation', 'Sr.No. already available in intransit.'));
                    return FALSE;
                }
            }
        }
    }

    public function getUserSpare($userCode, $product_type) {
        $product_type = !empty($product_type) ? $product_type : 'spare_type';
        $query = $this->find()
                ->select('tbl_general_master.master_code AS product_code, tbl_general_master.field_value AS product_name')
                ->join('INNER JOIN', 'tbl_general_master', 'tbl_material_stock.product_code=tbl_general_master.master_code')
                ->where(['tbl_material_stock.user_code' => $userCode, 'tbl_material_stock.type' => 0, 'tbl_general_master.master_type' => $product_type])
                ->andWhere(['>', 'tbl_material_stock.qty', 0]);
        // ->distinct();
        $data = $query->all();
        // var_dump($data->master_code);
        //die;
        $spare = ArrayHelper::map($data, 'product_code', function ($data) {
                    return $data['product_name'] . ' (' . $data['product_code'] . ')';
                });

        asort($spare, SORT_NATURAL | SORT_FLAG_CASE);
        return $spare;
    }

    public function getUserStock($product_code, $user_code, $sr_no = '') {
        $where = [];
        if (!empty($sr_no)) {
            $where ['sr_no'] = $sr_no;
        }
        if (!empty($product_code)) {
            $where ['product_code'] = $product_code;
        }
        if (!empty($user_code)) {
            $where ['user_code'] = $user_code;
        }

        $query = $this->find()
                ->where($where)
                ->andWhere(['type' => 0]);

        return $query->sum('qty');
    }

    public function getSpareSerial($product_code, $user_code, $dropdown = true) {
        // $product_type = !empty($product_type) ? $product_type : 'spare_type';
        $query = $this->find()
                ->select('sr_no')
                ->where(['product_code' => $product_code, 'type' => 0, 'user_code' => $user_code])
                ->andWhere(['>', 'qty', 0]);
        // ->distinct();
        $data = $query->all();
        // var_dump($data);
        // die;
        if ($dropdown == true) {
            $spare = ArrayHelper::map($data, 'sr_no', function ($data) {
                        if ($data['sr_no'] != '' || $data['sr_no'] != null)
                            return $data['sr_no'];
                    });

            asort($spare, SORT_NATURAL | SORT_FLAG_CASE);
            return $spare;
        }
        else {
            return $data;
        }
    }

    public function getGrepNoAndPassword($spareCode, $user_code, $srNo, $forItemCode=true) {
        $codes = [];
        if($forItemCode){
            foreach ($spareCode as $key => $value) {
                $codes [] = $value->master_code;
            }
        }
        else{
            $codes[] = $spareCode;
        }
        // var_dump($codes);die;
        $data = $this->find()
                ->select(['grep_no', 'password', 'product_code'])
                ->where(['in','tbl_material_stock.product_code',$codes])
                ->andWhere(['tbl_material_stock.user_code' => $user_code,'type' => 0]);
                if(!empty($srNo)){
                    $data->andWhere(['tbl_material_stock.sr_no' => $srNo]);
                }
        $result = $data->one();
                // echo $data->createCommand()->getRawSql();die;
        return $result;
    }

    public function getUserStockAPI($product_code, $user_code, $sr_no = '') {
        $where = [];
        if (!empty($sr_no)) {
            $where ['sr_no'] = $sr_no;
        }
        if (!empty($product_code)) {
            $itemCodeQuery = TblGeneralMaster::find()->select('item_code')->where(['master_code' => $product_code])->one();
            // echo $itemCodeQuery->createCommand()->getRawSql();die;
            $selectQuery = TblGeneralMaster::find()->select('master_code')->where(['in','item_code',$itemCodeQuery->item_code]);
            $where = ['in','product_code',$selectQuery];
        }
        $whereAnd = [];
        if (!empty($user_code)) {
            $whereAnd ['user_code'] = $user_code;
        }

        $query = $this->find()
                ->where($where)
                ->andWhere($whereAnd)
                ->andWhere(['type' => 0]);

        return $query->sum('qty');
    }

    public function getMaterialStock() {
        $item_code = Yii::$app->general->getforeignkey($this->productCode, 'item_code');
        $tblGeneralMaster = new TblGeneralMaster();
        $product_codes = $tblGeneralMaster->getSimilarProduct($item_code);
        if(empty(trim($this->sr_no))){
            $query = $this->find()
                ->where(['in','product_code',$product_codes])
                ->andWhere(['type' => $this->type])
                ->andWhere("sr_no = '' OR sr_no is null")
                ->andWhere(['user_code' => $this->user_code, 'org_master_code' => $this->org_master_code]);
        } else {
            $query = $this->find()
                ->where(['in','product_code',$product_codes])
                ->andWhere(['sr_no' => $this->sr_no])
                ->andWhere(['user_code' => $this->user_code, 'org_master_code' => $this->org_master_code]);
        }
        return $query->one();
    }

}
