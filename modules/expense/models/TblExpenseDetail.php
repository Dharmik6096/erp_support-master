<?php

namespace app\modules\expense\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\expense\models\TblExpenseMaster;

/**
 * This is the model class for table "tbl_expense_detail".
 *
 * @property string $expense_detail_code
 * @property string $expense_master_code
 * @property string $expense_type
 * @property string $expense_sub_type
 * @property string $value1
 * @property string $value2
 * @property string $value3
 * @property string $value4
 * @property string $amount
 * @property string $taxable_amount
 * @property string $discount
 * @property string $net_payable
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 */
class TblExpenseDetail extends \app\models\ChildModel {

    public $from_date, $to_date, $in_time, $out_time;
    public $update_amount = true;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_expense_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_detail_code', 'expense_type', 'expense_sub_type', 'amount'], 'required'],
            [['reviewed_amount'], 'required', 'on' => ['reviewedupdateStatus']],
            [['approved_amount'], 'required', 'on' => ['approvedupdateStatus']],
            [['reviewed_amount'], 'double', 'min' => 0, 'on' => ['reviewedupdateStatus']],
            [['approved_amount'], 'double', 'min' => 0, 'on' => ['approvedupdateStatus']],
            [['reviewed_amount', 'approved_amount'], 'double'],
            [['amount'], 'required', 'on' => ['create_detail']],
            [['expense_detail_code', 'expense_master_code', 'expense_type', 'expense_sub_type', 'value1', 'value2', 'value3', 'value4', 'created_by', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id'], 'string'],
            [['amount', 'taxable_amount', 'discount', 'net_payable'], 'number'],
            [['created_at', 'updated_at', 'approved_amount', 'approved_remarks', 'expense_date', 'from_date', 'to_date', 'in_time', 'out_time', 'reviewed_date', 'approved_date', 'reviewed_amount', 'reviewed_remarks', 'actual_km'], 'safe'],
            [['expense_detail_code'], 'unique'],
            [['value1', 'value3', 'value4', 'value2', 'expense_date'], 'required', 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Travell' && Yii::$app->general->getforeignkey($model->subExpenseType, 'field_value') !== 'Flight';
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblexpensedetail-expense_type option:selected').text() == 'Travell' && $('#tblexpensedetail-expense_type option:selected').text() !== 'Flight'; 
          }", 'on' => ['create_detail']],
            [['value4', 'expense_date'], 'required', 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Travell' && Yii::$app->general->getforeignkey($model->subExpenseType, 'field_value') == 'Flight';
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblexpensedetail-expense_type option:selected').text() == 'Travell'&& $('#tblexpensedetail-expense_type option:selected').text() == 'Flight'; 
          }", 'on' => ['create_detail']],
            [['from_date', 'to_date', 'value3', 'value4', 'in_time', 'out_time'], 'required', 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Boarding';
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblexpensedetail-expense_type option:selected').text() == 'Boarding'; 
          }", 'on' => ['create_detail']],
            [['expense_date', 'value1'], 'required', 'when' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Logging' || Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Other';
                }, 'whenClient' => "function (attribute, value) { 
              return $('#tblexpensedetail-expense_type option:selected').text() == 'Logging' || $('#tblexpensedetail-expense_type option:selected').text() == 'Other'; 
          }", 'on' => ['create_detail']],
            [['to_date'], 'validateToDate', 'on' => ['create_detail']],
            [['expense_date'], 'validateDate', 'on' => ['create_detail']],
            [['to_date'], 'validateTripDate', 'on' => ['create_detail']],
//            [['amount'], 'setAmount'],
            [['in_time'], 'validateTime', 'on' => ['create_detail']],
            [['cgst_amount', 'sgst_amount', 'igst_amount'], 'safe'],
            [['cgst_amount', 'sgst_amount', 'igst_amount', 'taxable_amount', 'reviewed_amount', 'approved_amount'], 'default', 'value' => 0],
            [['amount', 'cgst_amount', 'sgst_amount', 'igst_amount', 'taxable_amount'], 'number', 'min' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'expense_detail_code' => Yii::t('app', 'Detail Code'),
            'expense_master_code' => Yii::t('app', 'Code'),
            'expense_type' => Yii::t('app', 'Type'),
            'expense_sub_type' => Yii::t('app', 'Sub Type'),
            'value1' => Yii::t('app', 'From'),
            'value2' => Yii::t('app', 'To'),
            'value3' => Yii::t('app', 'Total Km'),
            'value4' => Yii::t('app', 'No.'),
            'amount' => Yii::t('app', 'Total Amount'),
            'taxable_amount' => Yii::t('app', 'Amount'),
            'discount' => Yii::t('app', 'Discount'),
            'net_payable' => Yii::t('app', 'Net Payable'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Place'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'cgst_amount' => Yii::t('app', 'CGST'),
            'sgst_amount' => Yii::t('app', 'SGST'),
            'igst_amount' => Yii::t('app', 'IGST'),
            'expense_date' => Yii::t('app', 'Date'),
        ];
    }

    public function getExpenseType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'expense_type']);
    }

    public function getSubExpenseType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'expense_sub_type']);
    }

    public function getExpenseMasterCode() {
        return $this->hasOne(TblExpenseMaster::className(), ['expense_master_code' => 'expense_master_code']);
    }

    public function getExpenseAmount() {
        return $this->find()->select(['approved_amount' => 'SUM(ISNULL(approved_amount,0))', 'amount' => 'SUM(ISNULL(amount,0))'])->where(['expense_master_code' => $this->expense_master_code])->groupBy(['expense_master_code'])->all();
    }

    public function validateDate($attribute, $params) {
        $FrmDate = Yii::$app->general->getforeignkey($this->expenseMasterCode, 'from_date');
        $FrmDate = $FrmDate != 'N/A' ? $FrmDate : NULL;
        $ToDate = Yii::$app->general->getforeignkey($this->expenseMasterCode, 'to_date');
        $ToDate = $ToDate != 'N/A' ? $ToDate : NULL;
        $ExpnDate = $this->expense_date;
        if (!empty($FrmDate) && !empty($ToDate) && !empty($ExpnDate) && ($ToDate < $ExpnDate || $ExpnDate < $FrmDate )) {
            $this->addError($attribute, Yii::t('app/validation', 'Date Must be Inbetween From and To Date'));
        }
    }

    public function validateToDate($attribute, $params) {
        $FrmDate = date('Y-m-d', strtotime($this->from_date));
        $Todate = date('Y-m-d', strtotime($this->to_date));
        if (!empty($this->from_date) && !empty($this->to_date) && ($Todate < $FrmDate)) {
            $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
            return false;
        }
    }

    public function validateTripDate($attribute, $params) {
        $ToDate = Yii::$app->general->getforeignkey($this->expenseMasterCode, 'to_date');
        $ToDate = $ToDate != 'N/A' ? date('Y-m-d', strtotime($ToDate)) : NULL;

        $FrmDate = Yii::$app->general->getforeignkey($this->expenseMasterCode, 'from_date');
        $FrmDate = $FrmDate != 'N/A' ? date('Y-m-d', strtotime($FrmDate)) : NULL;

        $from = date('Y-m-d', strtotime($this->from_date));
        $to = date('Y-m-d', strtotime($this->to_date));

        if (!empty($FrmDate) && !empty($from) && ($from < $FrmDate || $from > $ToDate )) {
            $this->addError('from_date', Yii::t('app/validation', 'Invalid Date Range'));
        } else if (!empty($ToDate) && !empty($to) && ($ToDate < $to || $to < $from)) {
            $this->addError('to_date', Yii::t('app/validation', 'Invalid Date Range'));
        }
    }

//    public function setAmount($attribute, $params) {
//        $status = Yii::$app->general->getmultiforeignkey($this->expenseMasterCode, ['leaveStatus'], 'field_value');
//        if ($this->update_amount) {
//            if (!empty($status) && ($status == 'Pending' || empty($this->expenseMasterCode))) {
//                $this->approved_amount = $this->amount;
//                $this->reviewed_amount = $this->amount;
//            } else if (!empty($status) && $status == 'Reviewed') {
//                $this->approved_amount = $this->reviewed_amount;
//            }
//        }
//    }

    public function validateTime($attribute, $params) {
        if (!empty($this->in_time) || !empty($this->out_time)) {
            $Indata = explode(':', $this->in_time);
            $Outdata = explode(':', $this->out_time);
            if (($Indata[0] > 23 || $Indata[1] > 59) || ($Outdata[0] > 23 || $Outdata[1] > 59)) {
                $this->addError($attribute, Yii::t('app', 'Time is Invalid'));
            }
        }
    }

    public function getExpenseFor() {
        return $this->hasOne(TblExpenseFor::className(), ['expense_master_code' => 'expense_master_code']);
    }

}
