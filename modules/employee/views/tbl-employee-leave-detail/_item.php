<?php

use yii\helpers\Url;
use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $employee_name = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'first_name');
            $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'middle_name') : '';
            $employee_name .=(Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'last_name') : '';
            $employee = strlen($employee_name) >= 18 ? substr($employee_name, 0, 18) . '...' : $employee_name;
            ?>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('leave_detail_code') ?>: </b><?= html::encode($model->leave_detail_code) ?>
                <div class="clearfix"></div>          
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('employee_code') ?>: </b><span  title='<?= $employee_name ?>'><?= html::encode($employee) ?></span>
            </div> 
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('leave_date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->leave_date)) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('leave_type') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->leaveType, 'field_value')) ?>
            </div> 

            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('day_type') ?>: </b><?= html::encode((!empty($model->day_type) || $model->day_type == '0') ? Yii::$app->dropdown->getRecords('day_type')['data'][$model->day_type] : 'N/A') ?>
            </div>  

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('leave_status') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value')) ?>
            </div> 
            <?php
            $branch = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode', 'branchCode'], 'organisation_name');
            $branch_name = strlen($branch) >= 17 ? substr($branch, 0, 17) . '...' : $branch;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $branch ?>'><?= html::encode($branch_name) ?></span>
            </div>   

        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View Leave Status', 'class' => 'leave-detail btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left', 'data-employee_code' => $model->employee_code,];
            echo GhostHtml::a_alert('<i class="fa fa-search"></i>', ['/employee/tbl-employee-leave-detail/view', 'employee_code' => $model->employee_code], $options)
            ?>    

            <?php
            $disable_assign = Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value') == 'Pending' ? false : true;
            $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update Leave Status', 'class' => 'status-update btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-right ' . $assign_icon_class, 'data-leave_detail_code' => $model->leave_detail_code, 'disabled' => $disable_assign];
            echo GhostHtml::a_alert('<i class="fa fa-user"></i>', ['/employee/tbl-employee-leave-detail/update-leave-status', 'leave_detail_code' => $model->leave_detail_code], $options);
            ?>
        </div>
    </div>
</div>
