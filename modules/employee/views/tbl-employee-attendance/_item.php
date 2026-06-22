<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $employee_name = Yii::$app->general->getforeignkey($model->employeeCode, 'first_name');
            $employee_name .=(Yii::$app->general->getforeignkey($model->employeeCode, 'middle_name') != 'N/A') ? ' ' . Yii::$app->general->getforeignkey($model->employeeCode, 'middle_name') : '';
            $employee_name .=(Yii::$app->general->getforeignkey($model->employeeCode, 'last_name') != 'N/A') ? ' ' . Yii::$app->general->getforeignkey($model->employeeCode, 'last_name') : '';
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('employee_attendance_code') ?>: </b><?= html::encode($model->employee_attendance_code) ?>
            </div> 

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('employee_code') ?>: </b><?= html::encode($employee_name) ?>
            </div>    

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->date)) ?>
            </div>    

            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('in_time') ?>: </b><?= html::encode(Yii::$app->controls->view_time($model->in_time)) ?>
            </div>    

            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('out_time') ?>: </b><?= html::encode(Yii::$app->controls->view_time($model->out_time)) ?>
            </div>    

        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

        </div>
    </div>
</div>
<!--</div>
</div>-->