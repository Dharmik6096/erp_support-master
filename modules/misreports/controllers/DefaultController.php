<?php

namespace app\modules\misreports\controllers;

use yii\web\Controller;
use yii;
//use Jaspersoft\Client\Client;
use app\modules\misreports\models\ReportsModel;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use PHPExcel;

/**
 * Default controller for the `JasperReports` module
 */
class DefaultController extends \app\controllers\ChildController {

    /**
     * Renders the index view for the module
     * @return string
     */
    private $data = [], $type = 'html', $output = '', $report = '', $dataProvider = '';

    public function actionIndex() {
        $allow_load = FALSE;
        $model = new ReportsModel();
        if ($this->report != '') {
            $this->data = $this->getLabels($this->report);
            if (!empty($this->data['scenario'])) {
                $model->scenario = $this->data['scenario'];
            }
        }
        if (isset($this->data ['submit_btn']) && !$this->data ['submit_btn']) {
            $allow_load = TRUE;
            $model->attributes = Yii::$app->request->queryParams;
        }

        if (($model->load(Yii::$app->request->queryParams) || $allow_load) && $model->validate()) {
//        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $this->LoadReport($model);
            if (empty($this->output)) {
                $this->output = Yii::t('app', 'No Data Available.');
            }
        }
        return $this->render('index', ['result' => $this->output, 'report' => $this->report, 'data' => $this->data, 'model' => $model, 'dataProvider' => $this->dataProvider]);
    }

    public function actionExpenseDetail() {
        $this->report = 'ExpenseDetail';
        return $this->actionIndex();
    }

    public function actionInstallation() {
        $this->report = 'Installation';
        return $this->actionIndex();
    }

    public function actionComplaint() {
        $this->report = 'Complaint';
        return $this->actionIndex();
    }

    public function actionTravelDetails() {
        $this->report = 'TravelDetails';
        return $this->actionIndex();
    }

    public function actionAppInstallation() {
        $this->report = 'AppInstallation';
        return $this->actionIndex();
    }

    public function actionEmployeeAttendance() {
        $this->report = 'EmployeeAttendance';
        return $this->actionIndex();
    }

    public function actionAppInstaAnalysis() {
        $this->report = 'AppInstaAnalysis';
        return $this->actionIndex();
    }

    public function actionEmployeeAttendanceSummary() {
        $this->report = 'EmployeeAttendanceSummary';
        return $this->actionIndex();
    }

    public function actionComplaintNew() {
        $this->report = 'ComplaintNew';
        if (Yii::$app->request->queryParams) {
            // var_dump(Yii::$app->request->queryParams['ReportsModel']['check_box_report_type']);die;
            if (Yii::$app->request->queryParams['ReportsModel']['report_type_radio'] == '0') {
                $this->report = 'ComplaintNewWithOutResolvedDate';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type_radio'] == '1') {
                $this->report = 'ComplaintNewWithConsumptionDate';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type_radio'] == '2') {
                $this->report = 'ComplaintNewWithResolvedDate';
            }
        }
        return $this->actionIndex();
    }

    public function actionLeaveDetail() {
        $this->report = 'LeaveDetail';
        return $this->actionIndex();
    }

    public function actionBranchPerformance() {
        $this->report = 'BranchPerformance';
        return $this->actionIndex();
    }

    public function actionExpenseMasterDetail() {
        $this->report = 'ExpenseMasterDetail';
        return $this->actionIndex();
    }

    public function actionBranchWiseSpare() {
        $this->report = 'BranchWiseSpare';
        return $this->actionIndex();
    }

    public function actionMaterialStock() {
        $this->report = 'MaterialStock';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'MaterialStockDateWise';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '2') {
                $this->report = 'MaterialStockUserWise';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '3') {
                $this->report = 'MaterialStockProductWise';
            }
        }
        return $this->actionIndex();
    }

    public function actionExpenseSummary() {
        $this->report = 'ExpenseSummary';
        return $this->actionIndex();
    }

    public function actionCurrentMaterialStock() {
        $this->report = 'CurrentMaterialStock';
        return $this->actionIndex();
    }

    public function actionSalesData() {
        $this->report = 'SalesData';
        return $this->actionIndex();
    }

    public function actionPartyWiseSale() {
        $this->report = 'PartyWiseSale';
        return $this->actionIndex();
    }

    public function actionEmployeeAttendanceNew() {
        $this->report = 'EmployeeAttendanceNew';
        return $this->actionIndex();
    }

    public function actionComplaintVsMachineMisMatch() {
        $this->report = 'ComplaintVsMachineMisMatch';
        return $this->actionIndex();
    }

    public function actionTotalApprovUpdate() {
        $this->report = 'TotalApprovUpdate';
        return $this->actionIndex();
    }

    public function actionComplaintVsSpareChange() {
        $this->report = 'ComplaintVsSpareChange';
        return $this->actionIndex();
    }

    public function actionInstVsMachineMisMatch() {
        $this->report = 'InstVsMachineMisMatch';
        return $this->actionIndex();
    }

    public function actionComplVsSpareMisMatch() {
        $this->report = 'ComplVsSpareMisMatch';
        return $this->actionIndex();
    }

    public function actionTravelKmInfo() {
        $this->report = 'TravelKmInfo';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'TravelKmInfoConsolidate';
            }
        }
        return $this->actionIndex();
    }

    public function actionExpenseAnalysis() {
        $this->report = 'ExpenseAnalysis';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'ExpenseAnalysisUserWise';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '2') {
                $this->report = 'ExpenseBranchWiseAll';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '3') {
                $this->report = 'ExpenseUserWiseAll';
            }
        }
        return $this->actionIndex();
    }

    public function actionAttendanceVerification() {
        $this->report = 'AttendanceVerification';
        return $this->actionIndex();
    }

    public function actionComplaintMachine() {
        $this->report = 'ComplaintMachine';
        return $this->actionIndex();
    }

    public function actionLateRecordsDetail() {
        $this->report = 'LateRecordsDetail';
        return $this->actionIndex();
    }

    public function actionComplaintWiseExpense() {
        $this->report = 'ComplaintWiseExpense';
        return $this->actionIndex();
    }

    public function actionUserWiseSpare() {
        $this->report = 'UserWiseSpare';
        return $this->actionIndex();
    }

    public function actionSpareConsumption() {
        $this->report = 'SpareConsumptionBranchWise';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'SpareConsumptionPartyWise';
            }
        }
        return $this->actionIndex();
    }

    public function actionBranchDayWiseComplaintStatusCount() {
        $this->report = 'BranchDayWiseComplaintStatusCount';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'BranchWiseComplaintStatusCountConsolidated';
            }
        }
        return $this->actionIndex();
    }

    public function actionPartyDayWiseComplaintStatusCount() {
        $this->report = 'PartyDayWiseComplaintStatusCount';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'PartyWiseComplaintStatusCountConsolidated';
            }
        }
        return $this->actionIndex();
    }

    public function actionSupplyVsInstallation() {
        $this->report = 'SupplyVsInstallation';
        return $this->actionIndex();
    }

    public function actionUserWiseSpareSummary() {
        $this->report = 'UserWiseSpareSummary';
        return $this->actionIndex();
    }

    public function actionAmcDetails() {
        $this->report = 'AmcDetails';
        return $this->actionIndex();
    }

    public function actionComplaintNewSecond() {
        $this->report = 'ComplaintNewSecond';
        return $this->actionIndex();
    }

    public function actionExpenseFor() {
        $this->report = 'ExpenseFor';
        return $this->actionIndex();
    }

    public function actionBranchSpareTransferSerialNumberWise() {
        $this->report = 'BranchSpareTransferSerialNumberWise';
        return $this->actionIndex();
    }

    public function actionEngineerWiseStock() {
        $this->report = 'EngineerWiseStock';
        return $this->actionIndex();
    }

    public function actionBranchWiseStock() {
        $this->report = 'BranchWiseStock';
        return $this->actionIndex();
    }

    public function actionEmployeeSpare() {
        $this->report = 'EmployeeSpare';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '0') {
                $this->report = 'EmployeeWiseSpareWiseStockSummary';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'EmployeeWiseSpareWiseDateWiseStock';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '2') {
                $this->report = 'EmployeeWiseSpareWiseConsumptionSummary';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '3') {
                $this->report = 'EmployeeWiseSpareWiseDateWiseConsumption';
            }
        }
        return $this->actionIndex();
    }

    public function actionBranchSpare() {
        $this->report = 'BranchSpare';
        if (Yii::$app->request->queryParams) {
            if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '0') {
                $this->report = 'BranchWiseSpareWiseStockSummary';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '1') {
                $this->report = 'BranchWiseSpareWiseDateWiseStock';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '2') {
                $this->report = 'BranchWiseSpareWiseConsumptionSummary';
            } else if (Yii::$app->request->queryParams['ReportsModel']['report_type'] == '3') {
                $this->report = 'BranchWiseSpareWiseDateWiseConsumption';
            }
        }
        return $this->actionIndex();
    }

    public function actionApplicationReinstallation() {
        $this->report = 'ApplicationReinstallation';
        return $this->actionIndex();
    }

    public function actionTotalDispatchSpareSerialNoWise() {
        $this->report = 'TotalDispatchSpareSerialNoWise';
        return $this->actionIndex();
    }

    public function actionStockReport() {
        $this->report = 'StockReport';
        return $this->actionIndex();
    }

    public function actionPmsDetails() {
        $this->report = 'pmsDetails';
        return $this->actionIndex();
    }

    public function actionBranchPerformanceUserWise() {
        $this->report = 'BranchPerformanceUserWise';
        return $this->actionIndex();
    }

    public function actionPaymentRequest() {
        $this->report = 'PaymentRequest';
        return $this->actionIndex();
    }

    public function actionDispatchVlcc() {
        $this->report = 'DispatchVlcc';
        return $this->actionIndex();
    }

    public function actionSrWiseStock() {
        $this->report = 'SrWiseStock';
        return $this->actionIndex();
    }

    public function actionUwSystemSummary() {
        $this->report = 'UwSystemSummary';
        return $this->actionIndex();
    }

    /* Jasper Call */

    private function LoadReport($model) {
        $controls = [];
        $param = explode(',', $this->data['param']);
        if (isset($this->data['session_user_filter']) && $this->data['session_user_filter'] == TRUE) {
            $controls['session_user'] = Yii::$app->session->get('UserCode');
        }
        foreach ($param as $key => $value) {
            $value_array = explode(':', $value);
            $value = $value_array[0];
            if (isset($value_array[1]) && $value_array[1] == 'string') {
                $model->{$value} = !empty($model->{$value}) ? date('Y-m-d', strtotime($model->{$value})) : date('Y-m-d');
                if (isset($value_array[2])) {
                    $shift = !empty($model->{$value_array[2]}) ? \Yii::$app->general->getshift($model->{$value_array[2]}) : '00:00:00';
                    $model->{$value} .= ' ' . $shift . '.000';
                }
            }
            $controls[$value] = is_array($model->{$value}) ? ',' . implode(',', $model->{$value}) . ',' : $model->{$value};
        }
        $sp_name = $this->data['sp_name'];
        $output = \Yii::$app->general->getSpData($sp_name, $controls);
        if (isset($model->from_date)) {
            $model->from_date = !empty($model->from_date) ? date('d-m-Y', strtotime($model->from_date)) : date('d-m-Y');
        }
        if (isset($model->to_date)) {
            $model->to_date = !empty($model->to_date) ? date('d-m-Y', strtotime($model->to_date)) : date('d-m-Y');
        }
        if (isset($model->p_date)) {
            $model->p_date = !empty($model->p_date) ? date('d-m-Y', strtotime($model->p_date)) : date('d-m-Y');
        }
        $this->output = $output;
        if ($model->output_type !== 'VIEW') {
            $this->downloadData($model, $this->data['scenario']);
        }
//        if (!empty($output)) {
//            $attr = '';
//            foreach ($output[0] as $att => $value) {
//                $attr .= "'" . $att . "',";
//            }
//            $this->dataProvider = new ArrayDataProvider([
//                'allModels' => $output,
//                'pagination' => false,
//                'sort' => [
//                    'defaultOrder' => [],
//                    'attributes' => [
//                        $attr
//                    ],
//                ],
//            ]);
//        }
    }

    /* Reports Configuration */

    private function getLabels($l) {
        $label = [
            'ExpenseDetail' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_user_wise_expense',
                'scenario' => 'ExpenseDetail',
                'title' => 'Expense Detail',
                'session_user_filter' => TRUE,
                'view' => true,
                'view_url' => 'expense-master-detail',
                'search_params' => ['expense_master_code']
            ],
            'Installation' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_installationReport',
                'scenario' => 'installation',
                'title' => 'Installation',
                'download_only' => false,
                'download_type' => 'txt',
                'session_user_filter' => TRUE,
            ],
            'Complaint' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code,user_code:org_master_code',
                'sp_name' => 'sp_rpt_mis_complaintReport',
                'scenario' => 'complaint',
                'title' => 'Complaint',
                'session_user_filter' => TRUE,
            ],
            'TravelDetails' => [
                'param' => 'from_date:string,to_date:string,org_master_code,user_code:org_master_code',
                'sp_name' => 'sp_rpt_mis_travelDetailReport',
                'scenario' => 'traveldetails',
                'title' => 'Travel Details',
                'session_user_filter' => TRUE,
            ],
            'AppInstallation' => [
                'param' => 'org_master_code',
                'sp_name' => 'sp_rpt_mis_app_activation',
//                'scenario' => 'AppInstallation',
                'title' => 'App Installation',
                'session_user_filter' => TRUE,
            ],
            'EmployeeAttendance' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'erp_daily_employee_attendance',
                'scenario' => 'EmployeeAttendance',
                'title' => 'Employee Attendance',
                'session_user_filter' => TRUE,
            ],
            'AppInstaAnalysis' => [
                'param' => 'org_master_code',
                'sp_name' => 'sp_mis_application_installation',
//                'scenario' => 'AppInstaAnalysis',
                'title' => 'App Installation Analysis',
                'session_user_filter' => TRUE,
            ],
            'EmployeeAttendanceSummary' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'erp_daily_total_employee_attendance_details',
                'scenario' => 'EmployeeAttendanceSummary',
                'title' => 'Employee Attendance Summary',
                'session_user_filter' => TRUE,
            ],
            'ComplaintNew' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code:multi:org_master_code,user_code:org_master_code,complaint_status,approval_status',
                'sp_name' => '',
                'scenario' => 'ComplaintNew',
                'report_type_radio' => [Yii::t('app', 'With Complaint Date'), Yii::t('app', 'With Consumption Date'), Yii::t('app', 'With Resolved Date')],
                'title' => 'Complaint-New',
                'session_user_filter' => TRUE,
            ],
            'LeaveDetail' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_user_wise_leave_details',
                'scenario' => 'LeaveDetail',
                'title' => 'Leave Detail',
                'session_user_filter' => TRUE,
            ],
            'BranchPerformance' => [
                'param' => 'org_master_code,p_date:string',
                'sp_name' => 'sp_rpt_mis_branch_performance',
                'scenario' => 'BranchPerformance',
                'title' => 'Branch Performance',
                'session_user_filter' => TRUE,
            ],
            'ExpenseMasterDetail' => [
                'param' => 'expense_master_code',
                'sp_name' => 'sp_rpt_mis_user_wise_sub_expense',
                'scenario' => 'ExpenseMasterDetail',
                'title' => 'Expense Master Detail',
                'submit_btn' => FALSE
            ],
            'MaterialStock' => [
                'param' => 'from_date:string,to_date:string,org_master_code,user_code,product_code,type',
                'sp_name' => '',
                'scenario' => 'MaterialStock',
                'title' => 'Matrial Stock',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Engineer Wise'), Yii::t('app', 'Product Wise')],
                'session_user_filter' => TRUE,
            ],
            'MaterialStockDateWise' => [
                'param' => 'from_date:string,to_date:string,org_master_code,user_code,product_code,type',
                'sp_name' => '',
                'scenario' => 'MaterialStock',
                'title' => 'Matrial Stock',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Engineer Wise'), Yii::t('app', 'Product Wise')],
                'session_user_filter' => TRUE,
            ],
            'MaterialStockUserWise' => [
                'param' => 'from_date:string,to_date:string,org_master_code,user_code,product_code,type',
                'sp_name' => '',
                'scenario' => 'MaterialStock',
                'title' => 'Matrial Stock',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Engineer Wise'), Yii::t('app', 'Product Wise')],
                'session_user_filter' => TRUE,
            ],
            'MaterialStockProductWise' => [
                'param' => 'from_date:string,to_date:string,org_master_code,user_code,product_code,type:static_drop:type',
                'sp_name' => '',
                'scenario' => 'MaterialStock',
                'title' => 'Matrial Stock',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Engineer Wise'), Yii::t('app', 'Product Wise')],
                'session_user_filter' => TRUE,
            ],
            'ExpenseSummary' => [
                'param' => 'org_master_code,from_date:string,to_date:string,user_code:org_master_code#from_date#to_date:expense_user,status,exp_type:static_drop:exp_type',
                'sp_name' => 'sp_portal_list_expense',
                'scenario' => 'ExpenseNew',
                'title' => 'Expense Summary',
                'session_user_filter' => TRUE,
                'view' => true,
                'select_only' => ['org_master_code', 'user_code'],
                'view_url' => '/expense/tbl-expense-master/update-expense-detail',
                'add_url' => ['icon' => '<i id="arrow" class="mdi-content-add"></i>', 'url' => ['/expense/tbl-expense-master/create-portal'], 'options' => ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Expense', 'class' => 'btn btn-fab btn-raised btn-danger add myButton']],
                'search_params' => ['org_master_code', 'user_code', 'from_date', 'to_date', 'status', 'exp_type']
            ],
            'CurrentMaterialStock' => [
                'param' => 'org_master_code,user_code:org_master_code,type:static_drop:type,product_name:txt',
                'sp_name' => 'sp_rpt_mis_current_material_stock',
                'scenario' => 'CurrentMaterialStock',
                'title' => 'Material Stock',
                'session_user_filter' => TRUE,
            ],
            'SalesData' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,spare_code:multi:machine_type,invoice_no,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_sales_record',
                'scenario' => 'SalesData',
                'title' => 'Sales Data',
                'session_user_filter' => TRUE,
            ],
            'PartyWiseSale' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_party_wise_sale',
                'scenario' => 'PartyWiseSale',
                'title' => 'Party Wise Sale',
                'session_user_filter' => TRUE,
            ],
            'EmployeeAttendanceNew' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'erp_daily_employee_attendance_second',
                'scenario' => 'EmployeeAttendanceNew',
                'title' => 'Employee Attendance-2 (Salary Cycle 26th - 25th)',
                'session_user_filter' => TRUE,
            ],
            'ComplaintVsMachineMisMatch' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_complaint_machine_mis_match',
                'scenario' => 'ComplaintVsMachineMisMatch',
                'title' => 'Complaint vs Machine Mismatch',
                'session_user_filter' => TRUE,
            ],
            'TotalApprovUpdate' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_total_approval_updated',
                'scenario' => 'TotalApprovUpdate',
                'title' => 'Total vs Approval vs Updated',
                'session_user_filter' => TRUE,
            ],
            'ComplaintVsSpareChange' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,from_date:string,to_date:string,spare_code:multi:spare_type',
                'sp_name' => 'sp_mis_complaint_spare_changed',
                'scenario' => 'ComplaintVsSpareChange',
                'title' => 'Complaint vs Spare Changed',
                'session_user_filter' => TRUE,
            ],
            'InstVsMachineMisMatch' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_installation_machine_mis_match',
                'scenario' => 'InstVsMachineMisMatch',
                'title' => 'Installation vs Machine Mismatch',
                'session_user_filter' => TRUE,
            ],
            'ComplVsSpareMisMatch' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_complaint_spare_mis_match',
                'scenario' => 'ComplVsSpareMisMatch',
                'title' => 'Complaint vs Spare Mismatch',
                'session_user_filter' => TRUE,
            ],
            'TravelKmInfo' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_travel_detail_date_wise',
                'scenario' => 'TravelKmInfo',
                'title' => 'Travel Kilometer Info',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'TravelKmInfoConsolidate' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_travel_detail_consolidated',
                'scenario' => 'TravelKmInfo',
                'title' => 'Travel Kilometer Info',
                'report_type' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'ExpenseAnalysis' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_expense_branch_wise',
                'scenario' => 'ExpenseAnalysis',
                'title' => 'Expense Analysis',
                'report_type' => [Yii::t('app', 'Project-Branch Wise'), Yii::t('app', 'Project-User Wise'), Yii::t('app', 'All-Branch Wise'), Yii::t('app', 'All-User Wise')],
                'session_user_filter' => TRUE,
            ],
            'ExpenseAnalysisUserWise' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_expense_user_wise',
                'scenario' => 'ExpenseAnalysis',
                'title' => 'Expense Analysis',
                'report_type' => [Yii::t('app', 'Project-Branch Wise'), Yii::t('app', 'Project-User Wise'), Yii::t('app', 'All-Branch Wise'), Yii::t('app', 'All-User Wise')],
                'session_user_filter' => TRUE,
            ],
            'ExpenseBranchWiseAll' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_expense_branch_wise_all',
                'scenario' => 'ExpenseAnalysis',
                'title' => 'Expense Analysis',
                'report_type' => [Yii::t('app', 'Project-Branch Wise'), Yii::t('app', 'Project-User Wise'), Yii::t('app', 'All-Branch Wise'), Yii::t('app', 'All-User Wise')],
                'session_user_filter' => TRUE,
            ],
            'ExpenseUserWiseAll' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_expense_user_wise_all',
                'scenario' => 'ExpenseAnalysis',
                'title' => 'Expense Analysis',
                'report_type' => [Yii::t('app', 'Project-Branch Wise'), Yii::t('app', 'Project-User Wise'), Yii::t('app', 'All-Branch Wise'), Yii::t('app', 'All-User Wise')],
                'session_user_filter' => TRUE,
            ],
            'AttendanceVerification' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'erp_daily_employee_attendance_verification',
                'scenario' => 'AttendanceVerification',
                'title' => 'Attendance Verification',
                'session_user_filter' => TRUE,
            ],
            'ComplaintMachine' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,from_date:string,to_date:string,spare_code:multi:machine_type',
                'sp_name' => 'sp_mis_complaint_product_changed',
                'scenario' => 'ComplaintMachine',
                'title' => 'Complaint Machine',
                'session_user_filter' => TRUE,
            ],
            'BranchWiseSpare' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_spare',
                'scenario' => 'branchwisespare',
                'title' => 'Branch Wise Spare',
                'session_user_filter' => TRUE,
            ],
            'LateRecordsDetail' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_late_records_table_wise',
                'scenario' => 'LateRecordsDetail',
                'title' => 'Late Records Detail',
                'session_user_filter' => TRUE,
            ],
            'ComplaintWiseExpense' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string,product_code,machine_sr_no:multi:product_code',
                'sp_name' => 'sp_rpt_mis_complaint_wise_expense',
                'scenario' => 'ComplaintWiseExpense',
                'title' => 'Complaint Wise Expense',
            ],
            'UserWiseSpare' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_user_wise_spare',
                'scenario' => 'UserWiseSpare',
                'title' => 'User Wise Spare',
                'session_user_filter' => TRUE,
            ],
            'SpareConsumptionBranchWise' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_spare_consumption_branchwise',
                'scenario' => 'SpareConsumption',
                'title' => 'Spare Consumption',
                'report_type' => [Yii::t('app', 'Branch Wise'), Yii::t('app', 'Party Wise')],
                'session_user_filter' => TRUE,
            ],
            'SpareConsumptionPartyWise' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_spare_consumption_partywise',
                'scenario' => 'SpareConsumption',
                'title' => 'Spare Consumption',
                'report_type' => [Yii::t('app', 'Branch Wise'), Yii::t('app', 'Party Wise')],
                'session_user_filter' => TRUE,
            ],
            'BranchDayWiseComplaintStatusCount' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_and_day_wise_complaint_status_count',
                'scenario' => 'BranchAndDayWiseComplaintStatusCount',
                'title' => 'Branch And Day Wise Complaint Count',
                'report_type' => [Yii::t('app', 'Day Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'BranchWiseComplaintStatusCountConsolidated' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_complaint_status_count_consolidated',
                'scenario' => 'BranchAndDayWiseComplaintStatusCount',
                'title' => 'Branch Wise Complaint Count Consolidated',
                'report_type' => [Yii::t('app', 'Day Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'PartyDayWiseComplaintStatusCount' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_party_and_day_wise_complaint_status_count',
                'scenario' => 'PartyDayWiseComplaintStatusCount',
                'title' => 'Party And  Day Wise Complaint Count',
                'report_type' => [Yii::t('app', 'Day Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'PartyWiseComplaintStatusCountConsolidated' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_party_wise_complaint_status_count_consolidated',
                'scenario' => 'PartyDayWiseComplaintStatusCount',
                'title' => 'Party Wise Complaint Count Consolidated',
                'report_type' => [Yii::t('app', 'Day Wise'), Yii::t('app', 'Consolidated')],
                'session_user_filter' => TRUE,
            ],
            'SupplyVsInstallation' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_supply_vs_installation',
                'scenario' => 'SupplyVsInstallation',
                'title' => 'Supply Vs Installation',
            ],
            'UserWiseSpareSummary' => [
                'param' => 'org_master_code,user_code:org_master_code,year:year,p_date:string',
                'sp_name' => 'sp_rpt_mis_user_wise_spare_summary',
                'scenario' => 'UserWiseSpareSummary',
                'title' => 'User Wise Spare Summary',
                'session_user_filter' => TRUE,
            ],
            'AmcDetails' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,invoice_no,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_amc_data',
                'scenario' => 'AmcDetails',
                'title' => 'AMC Details',
                'session_user_filter' => TRUE,
            ],
            'ComplaintNewSecond' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code,user_code:org_master_code,complaint_status',
                'sp_name' => 'sp_rpt_mis_complaintReport_second_backup',
                'scenario' => 'ComplaintNewSecond',
                'title' => 'Complaint-New-Second',
                'session_user_filter' => TRUE,
            ],
            'ExpenseFor' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string,expense_type:static_drop:expense_type',
                'sp_name' => 'sp_rpt_mis_expense_for',
                'scenario' => 'ExpenseFor',
                'title' => 'Expense For',
                'session_user_filter' => TRUE,
            ],
            'BranchSpareTransferSerialNumberWise' => [
                'param' => 'org_master_code,spare_code:multi:spare_type,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_spare_transfer_serial_number_wise',
                'scenario' => 'BranchSpareTransferSerialNumberWise',
                'title' => 'Branch Spare Transfer Serial Number Wise',
                'session_user_filter' => TRUE,
            ],
            'EngineerWiseStock' => [
                'param' => 'org_master_code,user_code:org_master_code,spare_code::spare_type,year:year,p_date:string',
                'sp_name' => 'sp_rpt_mis_user_wise_stock_consolidation',
                'scenario' => 'EngineerWiseStock',
                'title' => 'Engineer Wise Stock',
                'session_user_filter' => TRUE,
            ],
            'BranchWiseStock' => [
                'param' => 'org_master_code,year:year,p_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_stock',
                'scenario' => 'BranchWiseStock',
                'title' => 'Branch Wise Stock',
                'session_user_filter' => TRUE,
            ],
            'EmployeeSpare' => [
                'param' => 'branch_master_code,user_refference_code:branch_master_code,from_date:string,to_date:string',
                'sp_name' => '',
                'scenario' => 'EmployeeSpare',
                'title' => 'Employee Spare',
                'report_type' => [Yii::t('app', 'Employee Wise Spare Wise Stock Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Employee Wise Spare Wise Consumption Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'EmployeeWiseSpareWiseStockSummary' => [
                'param' => 'branch_master_code,user_refference_code:branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_employee_wise_spare_wise_stock_report',
                'scenario' => 'EmployeeSpare',
                'title' => 'Employee Spare',
                'report_type' => [Yii::t('app', 'Employee Wise Spare Wise Stock Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Employee Wise Spare Wise Consumption Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'EmployeeWiseSpareWiseDateWiseStock' => [
                'param' => 'branch_master_code,user_refference_code:branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_employee_wise_date_wise_spare_wise_stock_report',
                'scenario' => 'EmployeeSpare',
                'title' => 'Employee Spare',
                'report_type' => [Yii::t('app', 'Employee Wise Spare Wise Stock Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Employee Wise Spare Wise Consumption Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'EmployeeWiseSpareWiseConsumptionSummary' => [
                'param' => 'branch_master_code,user_refference_code:branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_employee_wise_spare_wise_consumption_and_branch_sale',
                'scenario' => 'EmployeeSpare',
                'title' => 'Employee Spare',
                'report_type' => [Yii::t('app', 'Employee Wise Spare Wise Stock Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Employee Wise Spare Wise Consumption Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'EmployeeWiseSpareWiseDateWiseConsumption' => [
                'param' => 'branch_master_code,user_refference_code:branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_employee_wise_date_wise_spare_wise_consumption_and_branch_sale',
                'scenario' => 'EmployeeSpare',
                'title' => 'Employee Spare',
                'report_type' => [Yii::t('app', 'Employee Wise Spare Wise Stock Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Employee Wise Spare Wise Consumption Summary'), Yii::t('app', 'Employee Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'BranchSpare' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => '',
                'scenario' => 'BranchSpare',
                'title' => 'Branch Spare',
                'report_type' => [Yii::t('app', 'Branch Wise Spare Wise Stock Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Branch Wise Spare Wise Consumption Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'BranchWiseSpareWiseStockSummary' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_spare_wise_stock_report',
                'scenario' => 'BranchSpare',
                'title' => 'Branch Spare',
                'report_type' => [Yii::t('app', 'Branch Wise Spare Wise Stock Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Branch Wise Spare Wise Consumption Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'BranchWiseSpareWiseDateWiseStock' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_date_wise_spare_wise_stock_report',
                'scenario' => 'BranchSpare',
                'title' => 'Branch Spare',
                'report_type' => [Yii::t('app', 'Branch Wise Spare Wise Stock Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Branch Wise Spare Wise Consumption Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'BranchWiseSpareWiseConsumptionSummary' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_spare_wise_consumption_and_branch_sale',
                'scenario' => 'BranchSpare',
                'title' => 'Branch Spare',
                'report_type' => [Yii::t('app', 'Branch Wise Spare Wise Stock Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Branch Wise Spare Wise Consumption Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'BranchWiseSpareWiseDateWiseConsumption' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_branch_wise_date_wise_spare_wise_consumption_and_branch_sale',
                'scenario' => 'BranchSpare',
                'title' => 'Branch Spare',
                'report_type' => [Yii::t('app', 'Branch Wise Spare Wise Stock Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Stock'), Yii::t('app', 'Branch Wise Spare Wise Consumption Summary'), Yii::t('app', 'Branch Wise Spare Wise Date Wise Consumption')],
                'session_user_filter' => TRUE,
            ],
            'ComplaintNewWithOutResolvedDate' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code:multi:org_master_code,user_code:org_master_code,complaint_status,approval_status',
                'sp_name' => 'sp_rpt_mis_complaintReport_second',
                'scenario' => 'ComplaintNew',
                'report_type_radio' => [Yii::t('app', 'With Complaint Date'), Yii::t('app', 'With Consumption Date'), Yii::t('app', 'With Resolved Date')],
                'title' => 'Complaint-New',
                'session_user_filter' => TRUE,
            ],
            'ComplaintNewWithResolvedDate' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code:multi:org_master_code,user_code:org_master_code,complaint_status,approval_status',
                'sp_name' => 'sp_rpt_mis_complaint_report_resolved_date_wise',
                'scenario' => 'ComplaintNew',
                'report_type_radio' => [Yii::t('app', 'With Complaint Date'), Yii::t('app', 'With Consumption Date'), Yii::t('app', 'With Resolved Date')],
                'title' => 'Complaint-New',
                'session_user_filter' => TRUE,
            ],
            'ComplaintNewWithConsumptionDate' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code:multi:org_master_code,user_code:org_master_code,complaint_status,approval_status',
                'sp_name' => 'sp_rpt_mis_complaint_report_transaction_date_wise',
                'scenario' => 'ComplaintNew',
                'report_type_radio' => [Yii::t('app', 'With Complaint Date'), Yii::t('app', 'With Consumption Date'), Yii::t('app', 'With Resolved Date')],
                'title' => 'Complaint-New',
                'session_user_filter' => TRUE,
            ],
            'ApplicationReinstallation' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_application_reinstallation',
                'scenario' => 'ApplicationReinstallation',
                'title' => 'Application Reinstallation',
                'session_user_filter' => TRUE,
            ],
            'TotalDispatchSpareSerialNoWise' => [
                'param' => 'from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_total_dispatch_spare_serial_no_wise',
                'scenario' => 'TotalDispatchSpareSerialNoWise',
                'title' => 'Total Dispatch Spare Serial No. Wise',
                'session_user_filter' => TRUE,
            ],
            'StockReport' => [
                'param' => 'branch_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_rpt_mis_stock_report',
                'scenario' => 'StockReport',
                'title' => 'Stock Report',
                'session_user_filter' => TRUE,
            ],
            'pmsDetails' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_pms_details',
                'scenario' => 'pmsDetails',
                'title' => 'PMS Details',
                'download_only' => false,
                'download_type' => 'txt',
                'session_user_filter' => TRUE,
            ],
            'BranchPerformanceUserWise' => [
                'param' => 'org_master_code,user_code:org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_branch_performance_user_wise',
                'scenario' => 'BranchPerformanceUserWise',
                'title' => 'Branch Performance User Wise',
                'session_user_filter' => TRUE,
            ],
            'PaymentRequest' => [
                'param' => 'org_master_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_payment_request',
                'scenario' => 'PaymentRequest',
                'title' => 'Payment Request',
                'session_user_filter' => TRUE,
            ],
            'DispatchVlcc' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,from_date:string,to_date:string',
                'sp_name' => 'sp_mis_disptch_vlcc',
                'scenario' => 'DispatchVlcc',
                'title' => 'Dispatch VlCC',
                'session_user_filter' => TRUE,
            ],
            'SrWiseStock' => [
                'param' => 'org_master_code,user_code:org_master_code,spare_code:multi:spare_type',
                'sp_name' => 'sp_rpt_mis_employee_wise_serial_no_wise_stock',
                'scenario' => '',
                'title' => 'Employee Wise Serial No Wise Stock',
                'session_user_filter' => TRUE,
            ],
            'UwSystemSummary' => [
                'param' => 'project_code:dropdown:project,org_master_code,from_date:string,to_date:string,p_date:string',
                'sp_name' => 'sp_rpt_mis_uw_system_summary',
                'scenario' => 'UwSystemSummary',
                'title' => 'UW System Summary',
                'session_user_filter' => TRUE,
            ],
        ];
        return $label[$l];
    }

    public function downloadData($model = [], $scenario = '') {
        $show_header_for = ['EngineerWiseStock', 'BranchWiseStock'];
        $header = [
            'mime' => '	application/vnd.ms-excel',
            'extension' => 'xls',
            'writer' => 'Excel2007',
        ];
        $objPHPExcel = new PHPExcel();
        $sheet = $objPHPExcel->getActiveSheet();
        /* $objPHPExcel->getDefaultStyle()
          ->getNumberFormat()
          ->setFormatCode(
          \PHPExcel_Style_NumberFormat::FORMAT_TEXT
          ); */
        $i = 0;
        // $column = 'A'.$i;
        $file_header = !empty($this->output) ? array_keys($this->output[0]) : [];
        if (in_array($scenario, $show_header_for)) {
            $from_date = !empty($model) ? (isset($model->from_date) ? $model->from_date : '') : [];
            $to_date = !empty($model) ? (isset($model->from_date) ? $model->from_date : '') : [];

            $year = !empty($model) ? (isset($model->year) ? $model->year : '') : [];
            $p_date = !empty($model) ? (isset($model->p_date) ? $model->p_date : '') : [];
            $file_top_row = [];
            $file_top_row_data = (!empty($from_date) && !empty($to_date) ? 'From :' . $from_date . ' To:' . $to_date : (!empty($year) && !empty($p_date) ? 'From :' . $year . ' To:' . $p_date : '' ));

            array_push($file_top_row, $file_top_row_data);
            $sheet->fromArray(
                    $file_top_row, // The data to set
                    NULL, // Array values with this value will not be set
                    'A' . ++$i       // Top left coordinate of the worksheet range where
                    //    we want to set these values (default is A1)
            );
        }
        // array_push($file_header, $file_top_row_data);
        /* $file_header = array_map(function($file_header) {
          return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $file_header))));
          }, array_values($file_header)); */

        $sheet->fromArray(
                $file_header, // The data to set
                NULL, // Array values with this value will not be set
                'A' . ++$i         // Top left coordinate of the worksheet range where
                //    we want to set these values (default is A1)
        );
        $sheet->fromArray(
                $this->output, // The data to set
                NULL, // Array values with this value will not be set
                'A' . ++$i         // Top left coordinate of the worksheet range where
                //    we want to set these values (default is A1)
        );
        $fileName = $this->data['title'] . '-' . date('Ymdhis') . '.' . $header['extension'] .
                header('Content-Type: ' . $header['mime']);
        header('Content-Disposition: attachment;filename=' . $fileName);
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, $header['writer']);
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

}
