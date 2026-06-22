<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\inventory\models\TblMaterialDispatch;
use app\modules\usermanagement\models\TblUserItemMapping;
use DateInterval;

/**
 * This is the model class for table "tbl_material_dispatch_transaction".
 *
 * @property int $dispatch_transaction_code
 * @property int $material_dispatch_code
 * @property string $product_code
 * @property string $product_type
 * @property string $sr_no
 * @property int $qty
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialDispatchTransaction extends \app\models\ChildModel {

    public $item_code, $is_serial_no, $warranty_month;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_dispatch_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['material_dispatch_code', 'qty'], 'integer'],
                [['product_code', 'product_type', 'sr_no', 'created_by', 'updated_by', 'item_code', 'is_serial_no'], 'safe'],
                [['created_at', 'updated_at', 'grep_no', 'password', 'is_without_stock', 'warranty_period', 'warranty_till_date', 'warranty_month'], 'safe'],
                [['item_code'], 'validateProduct', 'skipOnError' => false],
                [['product_code'], 'required'],
                ['sr_no', 'unique', 'targetAttribute' => ['grep_no', 'actual_sr_no', 'product_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
//            [['product_code'], 'exist', 'skipOnError' => false, 'targetClass' => TblGeneralMaster::className(), 'targetAttribute' => ['product_code' => 'master_code', 'tbl_general_master.machine_type' => 'asdc']],
            [['sr_no'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->productCode, 'is_serial_no') == 1;
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblmaterialdispatchtransaction-is_serial_no').val() == '1'; 
          }"],
                [['item_code'], 'validateProductMapping', 'skipOnError' => false, 'on' => ['import_disp']],
                [['warranty_month'], 'number', 'min' => 0, 'max' => 1500],
                [['is_without_stock'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_transaction_code' => Yii::t('app', 'Dispatch Transaction Code'),
            'material_dispatch_code' => Yii::t('app', 'Material Dispatch Code'),
            'product_code' => Yii::t('app', 'Machine'),
            'product_type' => Yii::t('app', 'Machine Type'),
            'sr_no' => Yii::t('app', 'Serial No.'),
            'qty' => Yii::t('app', 'Qty'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'grep_no' => Yii::t('app', 'Grep No.'),
            'password' => Yii::t('app', 'Password'),
            'item_code' => Yii::t('app', 'Machine'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialDispatchTransactionQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialDispatchTransactionQuery(get_called_class());
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code'])->andWhere(['tbl_general_master.master_type' => ['machine_type', 'spare_type']]);
    }

    public function getErpItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['item_code' => 'product_code'])->andWhere(['tbl_general_master.master_type' => ['machine_type', 'spare_type']])->andWhere(['is_active' => 1]);
    }

    public function validateProduct($attribute, $params) {
        $this->product_code = $this->item_code;
        $data = $this->erpItemCode;
        if (!empty($data)) {
            $this->product_type = $data->master_type;
            $this->product_code = $data->master_code;
        } else {
            $this->addError($attribute, Yii::t('app', 'Please enter valid Product Code.'));
        }
    }

    public function getMaterialDispCode() {
        return $this->hasOne(TblMaterialDispatch::className(), ['material_dispatch_code' => 'material_dispatch_code']);
    }

    public function ChangeDuplicateSrNo() {
        if (!empty($this->sr_no)) {
            $cnt = $this->find()->where(['actual_sr_no' => $this->sr_no, 'product_code' => $this->product_code])->count();
            $cnt += TblMaterialStockOpeningTransaction::find()->where(['sr_no' => $this->sr_no, 'product_code' => $this->product_code])->count();
            $this->sr_no = ($cnt == 0) ? $this->sr_no : ($this->sr_no . '_' . ($cnt + 1));
        }
    }

    public function validateProductMapping($attribute, $params) {
        $itemMapping = new TblUserItemMapping();
        $data = $itemMapping->validateItemMapping($this->item_code);
        if (empty($data)) {
            $this->addError($attribute, Yii::t('app', 'You don\'t have rights to use this item ' . $this->item_code . '.'));
        }
    }

    public function getWarrantyPeriod($SaleDate, $return_format = 'days') {
        if (!empty($this->warranty_till_date)) {
            $tillDate = date_create(date('Y-m-d', strtotime($this->warranty_till_date)));
            $Date = date_create(date('Y-m-d', strtotime($SaleDate)));
            $diff = date_diff($tillDate, $Date);
            if ($return_format == 'month') {
                $difference = $diff->m + ($diff->y * 12);
                if ($diff->d >= 28) {
                    $difference = $difference + round($diff->d / 30);
                }
            } else {
                $difference = $diff->days;
            }
            return $difference;
        } else {
            return 0;
        }
    }

    public function warrantyTillDate($date, $month) {
        $dt = date_create($date);
        $oldDate = date_format($dt, 'd');
        $tillDate = date('Y-m-d', strtotime("+" . $month . " months", strtotime($date)));
        $tillDate = date_create($tillDate);
        $newDate = $tillDate->format("d");
        if ($oldDate != $newDate) {
            $tillDate->sub(new DateInterval("P" . $newDate . "D"));
        }
        $date = $tillDate->format("d");
        $month = $tillDate->format("m");
        $year = $tillDate->format("Y");
        $tillDate = $year . '-' . $month . '-' . $date;
        return $tillDate;
    }

}
