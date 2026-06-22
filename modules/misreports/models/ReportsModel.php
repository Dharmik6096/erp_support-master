<?php

namespace app\modules\misreports\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\base\Model;

class ReportsModel extends Model {

    public $union_code, $plant_code, $mcc_code, $bmc_code, $dcs_code, $from_date, $from_shift, $to_date, $to_shift, $report_type, $user_code, $project_code, $company_code, $party_code, $org_master_code, $location_code, $p_date, $expense_master_code, $type, $product_code, $status, $exp_type, $stock_type, $invoice_no, $product_name, $complaint_status, $spare_code, $machine_sr_no, $expense_type, $year, $user_refference_code, $branch_master_code, $check_box_report_type, $report_type_radio;
    public $output_type, $approval_status;

    function __construct() {
        
    }

    public function hasAttribute($name) {
        return in_array($name, $this->attributes(), true);
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
                [['project_code', 'company_code', 'party_code', 'org_master_code', 'user_code', 'status', 'invoice_no', 'product_name', 'spare_code', 'expense_type', 'product_code', 'user_refference_code', 'branch_master_code', 'type'], 'default', 'value' => NULL],
                [['from_date', 'to_date', 'user_code', 'project_code', 'company_code', 'party_code', 'org_master_code', 'plant_code', 'mcc_code', 'location_code', 'p_date', 'expense_master_code', 'type', 'status', 'exp_type', 'stock_type', 'invoice_no', 'product_name', 'complaint_status', 'spare_code', 'machine_sr_no', 'expense_type', 'output_type', 'year', 'user_refference_code', 'branch_master_code', 'approval_status'], 'safe'],
                [['from_date', 'to_date'], 'required', 'on' => 'ExpenseDetail'],
                [['from_date', 'to_date'], 'required', 'on' => 'installation'],
                [['from_date', 'to_date'], 'required', 'on' => 'complaint'],
                [['from_date', 'to_date'], 'required', 'on' => ['traveldetails', 'branchwisespare', 'branchwisestock']],
//            [['org_master_code'], 'required', 'on' => 'AppInstallation'],
            [['from_date', 'to_date'], 'required', 'on' => 'EmployeeAttendance'],
                [['from_date', 'to_date'], 'required', 'on' => 'EmployeeAttendanceSummary'],
//            [['org_master_code'], 'required', 'on' => 'AppInstaAnalysis'],
            [['from_date', 'to_date'], 'required', 'on' => 'ComplaintNew'],
                [['from_date', 'to_date'], 'required', 'on' => 'LeaveDetail'],
                [['p_date'], 'required', 'on' => 'BranchPerformance'],
                [['expense_master_code'], 'required', 'on' => 'ExpenseMasterDetail'],
                [['from_date', 'to_date', 'report_type', 'type', 'product_code', 'org_master_code', 'product_code'], 'required', 'on' => 'MaterialStock'],
                [['from_date', 'to_date', 'exp_type'], 'required', 'on' => 'ExpenseNew'],
                [['from_date', 'to_date'], 'required', 'on' => 'SalesData'],
                [['from_date', 'to_date'], 'required', 'on' => ['PartyWiseSale', 'ComplaintVsMachineMisMatch', 'TotalApprovUpdate', 'ComplaintVsSpareChange', 'InstVsMachineMisMatch', 'ComplVsSpareMisMatch', 'ComplaintMachine', 'SupplyVsInstallation']],
                [['to_date'], 'validateToDate', 'except' => ['UwSystemSummary', 'SalesData']],
                [['from_date', 'to_date'], 'required', 'on' => ['EmployeeAttendanceNew', 'AttendanceVerification', 'LateRecordsDetail']],
                [['from_date', 'to_date', 'report_type'], 'required', 'on' => ['ExpenseAnalysis', 'TravelKmInfo', 'SpareConsumption']],
                [['from_date', 'to_date', 'product_code'], 'required', 'on' => ['ComplaintWiseExpense']],
                [['from_date', 'to_date'], 'required', 'on' => ['UserWiseSpare']],
                [['from_date', 'to_date', 'report_type'], 'required', 'on' => ['BranchAndDayWiseComplaintStatusCount', 'PartyDayWiseComplaintStatusCount']],
                [['from_date', 'to_date'], 'required', 'on' => 'AmcDetails'],
                [['from_date', 'to_date'], 'required', 'on' => ['ComplaintNewSecond', 'ExpenseFor']],
                [['from_date', 'to_date'], 'required', 'on' => ['BranchSpareTransferSerialNumberWise', 'ApplicationReinstallation', 'TotalDispatchSpareSerialNoWise', 'StockReport', 'PaymentRequest']],
                [['year', 'p_date'], 'required', 'on' => ['EngineerWiseStock', 'BranchWiseStock', 'UserWiseSpareSummary']],
                [['report_type', 'from_date', 'to_date'], 'required', 'on' => ['EmployeeSpare', 'BranchSpare']],
                [['from_date', 'to_date'], 'required', 'on' => 'pmsDetails'],
                [['from_date', 'to_date'], 'required', 'on' => 'BranchPerformanceUserWise'],
                [['project_code', 'company_code', 'party_code', 'from_date', 'to_date'], 'required', 'on' => 'DispatchVlcc'],
                [['org_master_code'], 'required', 'on' => 'CurrentMaterialStock'],
                [['from_date', 'to_date', 'p_date'], 'required', 'on' => 'UwSystemSummary'],
                [['to_date'], 'checkToDate', 'on' => ['UwSystemSummary', 'SalesData']],
        ];
    }

    public function attributeLabels() {
        return [
            'union_code' => \Yii::t('app', 'Union'),
            'plant_code' => \Yii::t('app', 'Plant'),
            'mcc_code' => \Yii::t('app', 'MCC'),
            'bmc_code' => \Yii::t('app', 'BMC'),
            'dcs_code' => \Yii::t('app', 'DCS'),
            'from_date' => \Yii::t('app', 'From Date'),
            'from_shift' => \Yii::t('app', 'From Shift'),
            'to_date' => \Yii::t('app', 'To Date'),
            'to_shift' => \Yii::t('app', 'To Shift'),
            'user_code' => \Yii::t('app', 'User'),
            'org_master_code' => \Yii::t('app', 'Branch'),
            'p_date' => ($this->scenario == 'UwSystemSummary') ? \Yii::t('app', 'OW Date') : \Yii::t('app', 'Date'),
            'year' => \Yii::t('app', 'Year'),
            'report_type_radio' => \Yii::t('app', 'Report Type'),
        ];
    }

    public function search($params) {
        
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date)) {
            $fDate = date('Y-m-d', strtotime($this->from_date));
            $tDate = date('Y-m-d', strtotime($this->to_date));
            if ($tDate < $fDate) {
                $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
                return false;
            } else {
                $fDate = date_create($fDate);
                $tDate = date_create($tDate);
                $diff = date_diff($fDate, $tDate);
                $DayCount = $diff->format("%a");
                $DayCount = $DayCount + 1;
                if ($DayCount > 366) {
                    $this->addError($attribute, Yii::t('app/validation', 'Day Difference can not be greater than One Year.'));
                    return false;
                }
            }
        }
    }

    public function checkToDate($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date)) {
            $fDate = date('Y-m-d', strtotime($this->from_date));
            $tDate = date('Y-m-d', strtotime($this->to_date));
            if ($tDate < $fDate) {
                $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
                return false;
            }
        }
    }

}
