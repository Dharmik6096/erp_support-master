<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Employee Leave Detail');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-leave-detail/index']);
?>

<div class="modal modal-default fade" id="LeaveDetailModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Employee Leave Detail') ?></h4>
            </div>
            <div class="block shadow-z-1 paddingview hide_search_filter">
                <?php
                $attribute = [
                    ['attribute' => 'leave_detail_code', 'enableSorting' => false],
                    ['attribute' => 'employee_code', 'enableSorting' => false, 'value' => function($model) {
                            $employee_name = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'first_name');
                            $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') : '';
                            $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') : '';
                            return $employee_name;
                        }],
                            ['attribute' => 'leave_date', 'enableSorting' => false, 'value' => function($model) {
                                    return Yii::$app->controls->view_date($model->leave_date);
                                }],
                            ['attribute' => 'leave_from', 'enableSorting' => false, 'value' => function($model) {
                                    return Yii::$app->controls->view_date($model->leave_from);
                                }],
                            ['attribute' => 'leave_to', 'enableSorting' => false, 'value' => function($model) {
                                    return Yii::$app->controls->view_date($model->leave_to);
                                }],
                            ['attribute' => 'leave_type', 'enableSorting' => false, 'value' => function($model) {
                                    return Yii::$app->general->getforeignkey($model->leaveType, 'field_value');
                                }],
                            ['attribute' => 'day_count', 'enableSorting' => false],
                            ['attribute' => 'leave_reason', 'enableSorting' => false],
                        ];
                        $grid_option = [
                            'id' => 'attendance-detail',
                            'attributes' => $attribute,
                            'active_column' => false,
                        ];
                        Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
                        ?>

        </div>
    </div>
</div>