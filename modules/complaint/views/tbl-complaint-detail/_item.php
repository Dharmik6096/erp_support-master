<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <strong><?php // html::encode($model->first_name)    ?></strong>
            <div class="col-md-12">
            <b> <?= $model->getAttributeLabel('complaint_detail_code') ?>: </b><?= html::encode($model->complaint_detail_code) ?>
            </div>
            <div class="col-md-12">
            <b> <?= $model->getAttributeLabel('user_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->userCode, 'name')) ?>
            </div>
            <div class="col-md-12">
            <b> <?= $model->getAttributeLabel('machine_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->machineType, 'field_value')) ?>
            </div>
            <div class="col-md-6">
            <b> <?= $model->getAttributeLabel('machine_sr_no') ?>: </b><?= html::encode($model->machine_sr_no) ?>
            </div>
            <div class="col-md-6">
            <b> <?= $model->getAttributeLabel('complaint_status') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value')) ?>
            </div>
            <div class="col-md-12">
            <b> <?= $model->getAttributeLabel('remarks') ?>: </b><?= html::encode($model->remarks) ?>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup">
            <?php
            $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint-detail/expand-complaint-detail', 'complaint_code' => $model->complaint_code, 'complaint_detail_code' => $model->complaint_detail_code], $options)
            ?>  
            <?php
//            $class = ($model->complaint_status == '176') ? '' : ($model->complaint_status == '177' ? 'green_icon' : 'hidden_icon');
//            $class = $class . ' btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-right';
//            $title = ($model->complaint_status == '176') ? 'Assign' : ($model->complaint_status == '177' ? 'Re-Assign' : 'Closed');
//            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'applicability-modal ' . $class, 'data-complaint_code' => $model->complaint_code, 'data-machine_code' => ''];
//            echo GhostHtml::a_alert('<i class="fa fa-user"></i>', ['/complaint/tbl-complaint-assignment/assign-complaint', 'complaint_code' => $model->complaint_code], $options);
            ?>  


        </div>
    </div>
</div>
<!--</div>
</div>-->