<?php

namespace app\modules\complaint\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\inventory\models\TblMaterialStock;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblProject;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_complaint_transaction".
 *
 * @property string $complaint_transaction_code
 * @property string $complaint_detail_code
 * @property string $complaint_code
 * @property string $old_sr_no
 * @property string $new_sr_no
 * @property string $product_code
 * @property string $narration
 * @property string $remarks
 * @property string $user_code
 * @property string $cost_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $invoice_update_by
 * @property string $invoice_no
 * @property string $invoice_date
 */
class TblComplaintTransaction extends \app\models\ChildModel {

    public $is_serial_no, $party_code, $project_code, $complaint_date, $non_sr_product_code, $new_serial_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_transaction_code', 'user_code'], 'required'],
                [['product_code'], 'required', 'on' => ['portalupdate', 'portaltransactionupdate']],
                [['complaint_transaction_code', 'complaint_detail_code', 'complaint_code', 'old_sr_no', 'new_sr_no', 'product_code', 'narration', 'remarks', 'user_code', 'cost_detail', 'created_by', 'updated_by', 'old_pass', 'new_pass', 'is_serial_no', 'transaction_date', 'invoice_update_by', 'invoice_no', 'invoice_date', 'non_sr_product_code', 'new_serial_no'], 'safe'],
                [['created_at', 'updated_at'], 'safe'],
                [['complaint_transaction_code'], 'unique'],
                [['new_sr_no', 'old_sr_no'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->productName, 'is_serial_no') == 1;
                }, 'whenClient' => "function (attribute, value) { 
              return $('#is_serial_no').val() == '1'; 
          }", 'on' => ['portalupdate', 'portaltransactionupdate']],
                [['complaint_code'], 'setTransactionDate', 'except' => ['portaltransactionupdate', 'invoiceScreen', 'invoiceUpdate']],
                [['new_grep_no', 'old_grep_no', 'sync_create_timestamp', 'sync_update_timestamp'], 'safe'],
                [['entry_type'], 'default', 'value' => 'APPLICATION'],
                [['product_code'], 'checkMaterialStock', 'except' => ['invoiceScreen', 'invoiceUpdate', 'portaltxnupdate']],
                [['invoice_no', 'invoice_date', 'product_code', 'party_code', 'new_sr_no'], 'required', 'on' => ['invoiceScreen']],
                [['invoice_no', 'invoice_date', 'product_code'], 'required', 'on' => ['invoiceUpdate']],
                [['invoice_date'], 'required', 'skipOnError' => true, 'when' => function ($model) {
                    return !empty($model->invoice_no);
                }, 'on' => ['portaltransactionupdate', 'portaltxnupdate']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'complaint_transaction_code' => Yii::t('app', 'Complaint Transaction Code'),
            'complaint_detail_code' => Yii::t('app', 'Complaint Detail Code'),
            'complaint_code' => Yii::t('app', 'Complaint Code'),
            'old_sr_no' => Yii::t('app', 'Old Sr. No.'),
            'new_sr_no' => Yii::t('app', 'New Sr. No.'),
            'product_code' => Yii::t('app', 'Product'),
            'narration' => Yii::t('app', 'Narration'),
            'remarks' => Yii::t('app', 'Remarks'),
            'user_code' => Yii::t('app', 'User Name'),
            'cost_detail' => Yii::t('app', 'Cost Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'old_pass' => Yii::t('app', 'Old Password'),
            'new_pass' => Yii::t('app', 'New Password'),
            'new_grep_no' => Yii::t('app', 'New GREP'),
            'old_grep_no' => Yii::t('app', 'Old GREP'),
            'party_code' => Yii::t('app', 'Party'),
            'project_code' => Yii::t('app', 'Project'),
            'complaint_date' => Yii::t('app', 'Complaint Date'),
            'new_serial_no' => Yii::t('app', 'New Sr. No.'),
        ];
    }

    public function getProductName() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

    public function getCompDetailCode() {
        return $this->hasOne(TblComplaintDetail::className(), ['complaint_detail_code' => 'complaint_detail_code']);
    }

    public function getComplaintDetail() {
        return $this->hasOne(TblComplaintDetail::className(), ['complaint_detail_code' => 'complaint_detail_code']);
    }

    public function getTransactionDetail($complaint_detail_code) {
        $data = TblComplaintTransaction::find()->where(['complaint_detail_code' => $complaint_detail_code])->all();
        return count($data);
    }

    public function setTransactionDate($attribute, $params) {
        if (!empty($this->created_at) && $this->entry_type == 'APPLICATION') {
            $this->transaction_date = $this->created_at;
        } else {
            $data = TblComplaintDetail::find()->where(['complaint_detail_code' => $this->complaint_detail_code])->one();
            if (!empty($data->status_datetime))
                $this->transaction_date = $data->status_datetime;
        }
    }

    public function checkMaterialStock($attribute, $params) {
        $materialStockModel = new TblMaterialStock();
        $stockQty = $materialStockModel->getUserStockAPI($this->product_code, $this->user_code);
        if (empty($stockQty) || $stockQty <= 0) {
            $this->addError('product_code', Yii::t('app/validation', 'Product not available in user stock.'));
        }
    }

    public function getComplaint() {
        return $this->hasOne(TblComplaint::className(), ['complaint_code' => 'complaint_code']);
    }

    public function getDataSrnoWise($sr_no) {
        return $this->find()->where(['new_sr_no' => $sr_no])->one();
    }

    public function getTransaction($transaction_code) {
        return $this->find()->where(['complaint_transaction_code' => $transaction_code])->one();
    }

    public function checkSpareDetails($user_code, $product_code, $old_sr_no) {
        $materialStockModel = new TblMaterialStock();
        if (empty($old_sr_no)) {
            $materialStockModel = $materialStockModel->find()->where(['user_code' => $user_code])
                    ->andWhere(['product_code' => $product_code])
                    ->andWhere(['type' => 1])
                    ->andWhere(['>', 'qty', 0])
                    ->one();
            return !empty($materialStockModel) ? '' : 'disabled';
        }
        $materialStockModel = $materialStockModel->find()->where(['user_code' => $user_code])
                ->andWhere(['product_code' => $product_code])
                ->andWhere(['sr_no' => $old_sr_no])
                ->andWhere(['type' => 1])
                ->andWhere(['>', 'qty', 0])
                ->one();
        return !empty($materialStockModel) ? '' : 'disabled';
    }

    public function getTransactions($complaint_code) {
        $result = [];
        $tbl_comp_transaction = new TblComplaintTransaction();
        $comp_transactions = $tbl_comp_transaction->find()->where(['complaint_code' => $complaint_code])->all();
        foreach ($comp_transactions as $key => $value) {
            array_push($result, $this->checkSpareDetails($value->user_code, $value->product_code, $value->old_sr_no));
        }
        if (in_array('disabled', $result)) {
            return True;
        } else {
            return False;
        }
    }

}
