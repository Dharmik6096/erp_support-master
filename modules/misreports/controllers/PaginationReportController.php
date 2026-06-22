<?php

namespace app\modules\misreports\controllers;

use yii\web\Controller;
use yii;
use app\modules\misreports\models\ReportsModel;
use yii\data\ArrayDataProvider;

class PaginationReportController extends \app\controllers\ChildController {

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
        // var_dump(Yii::$app->request->queryParams);die;
        if (($model->load(Yii::$app->request->queryParams) || $allow_load) && $model->validate()) {
            $this->LoadReport($model);
            if (empty($this->output)) {
                $this->output = Yii::t('app', 'No Data Available.');
            }
        }
        return $this->render('index', ['result' => $this->output, 'report' => $this->report, 'data' => $this->data, 'model' => $model, 'dataProvider' => $this->dataProvider]);
    }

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
            } elseif (isset($value_array[1]) && $value_array[1] == 'multi') {
                $model->{$value} = !empty($model->{$value}) ? ',' . implode(",", $model->{$value}) . ',' : NULL;
            }
            $controls[$value] = $model->{$value};
        }
        $sp_name = $this->data['sp_name'];
        $controls['p_off_set'] = 0;
        $controls['p_limit'] = 100;
        $controls['p_pass_off_set'] = 1;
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
        if (!empty($output)) {
            //var_dump(array_keys($output[0]));die;
            $attr = '';
            foreach ($output[0] as $att => $value) {
                $attr .= "'" . $att . "',";
            }
            $this->dataProvider = new ArrayDataProvider([
                'allModels' => $output,
                'key' => 'seq_no',
                // 'totalCount' => count($output),
                'sort' => [
                    'attributes' => [
                        'seq_no'
                    ],
                ],
                'pagination' => [
                    'pageSize' => 100
                ],
            ]);
        }
    }

    public function actionComplaintNew() {
        $this->report = 'ComplaintNew';
        return $this->actionIndex();
    }

    /* Reports Configuration */

    private function getLabels($l) {
        $label = [
            'ComplaintNew' => [
                'param' => 'project_code:dropdown:project,company_code:project_code,party_code:company_code,plant_code:party_code,mcc_code:plant_code,location_code:project_code,from_date:string,to_date:string,org_master_code,user_code:org_master_code,complaint_status',
                'sp_name' => 'sp_rpt_mis_complaintReport_second_pagination',
                'scenario' => 'ComplaintNew',
                'title' => 'Complaint-New-Pagination',
                'session_user_filter' => TRUE,
            ],
        ];
        return $label[$l];
    }

}
