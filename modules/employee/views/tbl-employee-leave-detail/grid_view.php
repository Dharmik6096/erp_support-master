<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Complaint List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'leave_detail_code', 'enableSorting' => false],
        ['attribute' => 'employee_code', 'enableSorting' => false, 'value' => function($model) {
                $fName = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'first_name');
                $mName = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name');
                $lName = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name');
                $name = $fName;
                $name .= $mName != 'N/A' ? ' ' . $mName : '';
                $name .= $lName != 'N/A' ? ' ' . $lName : '';
                return $name;
            }],
        ['attribute' => 'leave_date', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->leave_date) ? date('d-m-Y', strtotime($model->leave_date)) : $model->leave_date;
            }],
        ['attribute' => 'leave_type', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->leaveType, 'field_value');
            }],
        ['attribute' => 'day_type', 'enableSorting' => false, 'value' => function($model) {
                return (!empty($model->day_type) || $model->day_type == '0') ? Yii::$app->dropdown->getRecords('day_type')['data'][$model->day_type] : 'N/A';
            }],
        ['attribute' => 'leave_status', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value');
            }],
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode', 'branchCode'], 'organisation_name');
            }],
    ];
    $grid_option = [
        'id' => 'employee-leave-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view-leave-status' => function ($url, $model) {
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View Leave Status', 'class' => 'leave-detail btn margin0_10 pd0', 'data-employee_code' => $model->employee_code,];
                return GhostHtml::a_alert('<i class="fa fa-search"></i>', ['/employee/tbl-employee-leave-detail/view', 'employee_code' => $model->employee_code], $options);
            },
            'update-leave-status' => function ($url, $model) {
                $disable_assign = Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value') == 'Pending' ? false : true;
                $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update Leave Status', 'class' => 'status-update btn margin0_10 pd0 ' . $assign_icon_class, 'data-leave_detail_code' => $model->leave_detail_code, 'disabled' => $disable_assign];
                return GhostHtml::a_alert('<i class="fa fa-user"></i>', ['/employee/tbl-employee-leave-detail/update-leave-status', 'leave_detail_code' => $model->leave_detail_code], $options);
            },
        ]
    ];

    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
