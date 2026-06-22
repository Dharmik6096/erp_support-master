<?php

namespace app\modules\jasperreports\controllers;

use yii\web\Controller;
use yii;
use Jaspersoft\Client\Client;
use app\modules\jasperreports\models\ReportsModel;

/**
 * Default controller for the `JasperReports` module
 */
class DefaultController extends \app\controllers\ChildController {

    /**
     * Renders the index view for the module
     * @return string
     */
    private $data = [], $type = 'html', $output = '', $report = '';

    public function actionIndex() {
        $model = new ReportsModel();
        if ($this->report != '') {
            $this->data = $this->getLabels($this->report);
            isset($this->data['scenario']) ? $model->scenario = $this->data['scenario'] : NULL;
            if (strpos($this->data['param'], 'p_milk_type') !== FALSE) {
                $model->p_milk_type = 0;
            }
            if (!empty($this->data['check_days'])) {
                $model->check_days = $this->data['check_days'];
            }
        }
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $this->LoadReport($model);
        }
        return $this->render('index', ['result' => $this->output, 'report' => $this->report, 'data' => $this->data, 'model' => $model]);
    }

    /* Milk Collection Reports */

    public function actionServiceExpense() {
        $this->report = 'ServiceExpenseWith';
        if (Yii::$app->request->post()) {
            if (Yii::$app->request->post('ReportsModel')['report_type'] == '1') {
                $this->report = 'ServiceExpenseWithout';
            }
        }
        return $this->actionIndex();
    }

    public function actionBranchPerformance() {
        $this->report = 'BranchWiseConsolidate';
        if (Yii::$app->request->post()) {
            if (Yii::$app->request->post('ReportsModel')['report_type'] == '1') {
                $this->report = 'BranchWiseDateWise';
            } else if (Yii::$app->request->post('ReportsModel')['report_type'] == '2') {
                $this->report = 'BranchWiseUserWise';
            }
        }
        return $this->actionIndex();
    }

    public function actionStockSummary() {
        $this->report = 'StockSummaryDatewise';
        if (Yii::$app->request->post()) {
            if (Yii::$app->request->post('ReportsModel')['report_type2'] == '1') {
                $this->report = 'StockSummaryWise';
            }
        }
        return $this->actionIndex();
    }

    public function actionPrintService() {
        $this->report = 'PrintService';
        return $this->actionIndex();
    }

    public function actionTripMeetingMinutes() {
        $this->report = 'TripMeetingMinutes';
        return $this->actionIndex();
    }

    public function actionPrintInstallation() {
        $this->report = 'PrintInstallation';
        return $this->actionIndex();
    }

    public function actionPrintPreventiveCalibration() {
        $this->report = 'PrintPreventiveCalibration';
        return $this->actionIndex();
    }

    /* Jasper Call */

    private function LoadReport($model) {
        $this->type = Yii::$app->request->post('submit_jasper');
        $controls = [];
        $param = explode(',', $this->data['param']);
        if (isset($this->data['session_user_filter']) && $this->data['session_user_filter'] == TRUE) {
            $controls['p_user_code'] = Yii::$app->session->get('UserCode');
        }
        foreach ($param as $key => $value) {
            $value_array = explode(':', $value);
            $value = $value_array[0];
            if (isset($value_array[1]) && $value_array[1] == 'string') {
                $model->{$value} = date('Y-m-d', strtotime($model->{$value}));
                if (isset($value_array[2])) {
                    $shift = \Yii::$app->general->getshift($model->{$value_array[2]});
                    $model->{$value} .= ' ' . $shift . '.000';
                }
            }
            if ($value == 'p_dcs_payment') {
                $pay_cycle = explode(':', $model->{$value});
                $controls[$value] = (int) $pay_cycle[1];
                $controls['p_dcs_payment_date'] = $pay_cycle[0];
            } else {
                $controls[$value] = $model->{$value};
            }
        }
//      var_dump($controls);die;
        $clientJasper = new Client(\Yii::$app->params['jasper_server'], \Yii::$app->params['jasper_username'], \Yii::$app->params['jasper_password']);

        $this->output = $clientJasper->reportService()->runReport(\Yii::$app->params['report_path'] . $this->data['path'], $this->type, null, null, $controls);
        if ($this->type != 'html') {
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Description: File Transfer');
            header('Content-Disposition: attachment; filename=' . $this->report . '.' . $this->type);
            header('Content-Transfer-Encoding: binary');
            header('Content-Length: ' . strlen($this->output));
            header('Content-Type: application/' . $this->type);
            echo $this->output;
        }
    }

    /* Reports Configuration */

    private function getLabels($l) {
        $label = [
            'ServiceExpenseWith' => [
                'param' => 'p_project_code,p_company_code:p_project_code,p_party_code:p_company_code,p_from_date:string,p_to_date:string',
                'path' => '/ServiceWithExpense',
                'scenario' => 'ServiceExpenseWith',
                'title' => 'Service Expense',
                'report_type' => [Yii::t('app', 'With Expense'), Yii::t('app', 'Without Expense')],
            ],
            'ServiceExpenseWithout' => [
                'param' => 'p_project_code,p_company_code:p_project_code,p_party_code:p_company_code,p_from_date:string,p_to_date:string',
                'path' => '/ServiceWithoutExpense',
                'scenario' => 'ServiceExpenseWithout',
                'title' => 'Service Expense',
                'report_type' => [Yii::t('app', 'With Expense'), Yii::t('app', 'Without Expense')],
            ],
            'BranchWiseConsolidate' => [
                'param' => 'p_from_date:string,p_to_date:string,org_master_code,user_code:org_master_code',
                'path' => '/BranchPerformance',
                'scenario' => 'BranchPerformance',
                'title' => 'Branch Wise Consolidate',
                'session_user_filter' => TRUE,
                'report_type' => [Yii::t('app', 'Branch Wise Consolidate'), Yii::t('app', 'Branch Wise Date Wise')],
            ],
            'BranchWiseDateWise' => [
                'param' => 'p_from_date:string,p_to_date:string,org_master_code,user_code:org_master_code',
                'path' => '/BranchPerformanceDateWise',
                'scenario' => 'BranchPerformance',
                'title' => 'Branch Wise Date Wise',
                'session_user_filter' => TRUE,
                'report_type' => [Yii::t('app', 'Branch Wise Consolidate'), Yii::t('app', 'Branch Wise Date Wise')],
            ],
            'BranchWiseUserWise' => [
                'param' => 'p_from_date:string,p_to_date:string,org_master_code,user_code:org_master_code',
                'path' => '/BranchPerformanceUserWise',
                'scenario' => 'BranchPerformance',
                'title' => 'Branch Wise User Wise',
                'session_user_filter' => TRUE,
                'report_type' => [Yii::t('app', 'Branch Wise Consolidate'), Yii::t('app', 'Branch Wise Date Wise')],
            ],
            'StockSummaryDatewise' => [
                'param' => 'p_from_date:string,p_to_date:string,org_master_code,user_code:org_master_code',
                'path' => '/StockProcudtWiseDateWise',
                'scenario' => 'StockSummary',
                'title' => 'Stock Summary Date Wise',
                'session_user_filter' => TRUE,
                'report_type' => [Yii::t('app', 'Product Wise')],
                'report_type2' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Summary Wise')],
            ],
            'StockSummaryWise' => [
                'param' => 'p_from_date:string,p_to_date:string,org_master_code,user_code:org_master_code',
                'path' => '/StockProcudtWiseSummaryWise',
                'scenario' => 'StockSummary',
                'title' => 'Stock Summary Wise',
                'session_user_filter' => TRUE,
                'report_type' => [Yii::t('app', 'Product Wise')],
                'report_type2' => [Yii::t('app', 'Date Wise'), Yii::t('app', 'Summary Wise')],
            ],
            'PrintService' => [
                'param' => 'p_project_code,p_company_code:p_project_code,p_party_code:p_company_code,p_org_master_code,p_product_code,p_from_date:string,p_to_date:string',
                'path' => '/ServiceMultipleReport',
                'scenario' => 'PrintService',
                'session_user_filter' => TRUE,
                'title' => 'Print Service',
                'check_days' => 60,
            ],
            'TripMeetingMinutes' => [
                'param' => 'p_trip_party',
                'path' => '/Travelmom',
                'title' => 'Trip Minutes of Meeting',
            ],
            'PrintInstallation' => [
                'param' => 'p_project_code,p_company_code:p_project_code,p_party_code:p_company_code,p_org_master_code,p_product_code,p_from_date:string,p_to_date:string',
                'path' => '/InstallmentMultipleReport',
                'scenario' => 'PrintInstallation',
                'session_user_filter' => TRUE,
                'title' => 'Print Installation',
                'check_days' => 60,
            ],
            'PrintPreventiveCalibration' => [
                'param' => 'p_project_code,p_company_code:p_project_code,p_party_code:p_company_code,p_org_master_code,user_code:p_org_master_code,p_from_date:string,p_to_date:string',
                'path' => '/PreventiveCalibrationMultiple',
                'scenario' => 'PrintPreventiveCalibration',
                'session_user_filter' => TRUE,
                'title' => 'Print PMS',
            ],
        ];
        return $label[$l];
    }

}
