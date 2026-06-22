<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\web\View;

$this->title = Yii::t('app', ' Employee Attendance List');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-attendance/index']);
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Attendance Detail</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'employee_attendance_code', 'enableSorting' => false],
        ['attribute' => 'employee_code', 'enableSorting' => false, 'value' => function($model) {
                $employee_name = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'first_name');
                $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') : '';
                $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') : '';
                return $employee_name;
            }],
                ['attribute' => 'date', 'enableSorting' => false, 'value' => function($model) {
                        return Yii::$app->controls->view_date($model->date);
                    }],
                ['attribute' => 'in_time', 'enableSorting' => false, 'value' => function($model) {
                        return Yii::$app->controls->view_time($model->in_time);
                    }],
                ['attribute' => 'out_time', 'enableSorting' => false, 'value' => function($model) {
                        return Yii::$app->controls->view_time($model->out_time);
                    }],
                ['attribute' => 'in_desc', 'enableSorting' => false],
                ['attribute' => 'out_desc', 'enableSorting' => false],
            ];
            $grid_option = [
                'id' => 'attendance-detail',
                'attributes' => $attribute,
                'active_column' => false,
            ];
            Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
            ?>

</div>