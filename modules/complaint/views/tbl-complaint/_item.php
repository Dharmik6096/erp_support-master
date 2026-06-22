<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <strong><?php // html::encode($model->first_name)                      ?></strong>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('complaint_code') ?> : </b><?= html::encode($model->complaint_code) ?>
            </div>
            <?php
            $project_name = html::encode(Yii::$app->general->getforeignkey($model->projectCode, 'project_name'));
            $prj_name = strlen($project_name) >= 23 ? substr($project_name, 0, 23) . '...' : $project_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_code') ?>: </b><span  title='<?= $project_name ?>'><?= html::encode($prj_name) ?></span>
            </div>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('location_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->locationCode, 'location_name')) ?>
            </div>


            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('complaint_datetime') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->complaint_datetime)) ?>

            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('complaint_status') ?>: </b><?= html::encode($model->getCurrentCompaintStatus()) ?>
            </div>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code1') ?>: </b><?= Yii::t('app', html::encode(Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value'))) ?>
            </div>  
            <?php
            $organi = Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            $organi_name = strlen($organi) >= 22 ? substr($organi, 0, 22) . '...' : $organi;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code') ?>:  </b><span  title='<?= $organi ?>'><?= html::encode($organi_name) ?></span>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint/view', 'id' => $model->complaint_code], $options)
            ?>  
            <?php
            $class = strtoupper($model->getCurrentCompaintStatus()) == strtoupper('Resolved') ? '' : ' disabled ';
            $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center mr17_per ' . $class];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/complaint/tbl-complaint/update', 'id' => $model->complaint_code], $options);
            ?>
            <?php
            $options = ['target' => '_blank', 'title' => Yii::t('app', 'Print'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Print', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs pl5 btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-print"></i>', ['/complaint/tbl-complaint/print-complaint', 'id' => $model->complaint_code], $options)
            ?>
            <?php
            $disable_assign = !empty($model->complaintDetails) ? false : true;
            $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
            $class = ($model->complaint_status == '176') ? '' : ($model->complaint_status == '177' ? 'green_icon' : '');
            $class = $class . ' btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-right ' . $assign_icon_class;
            $title = $title = Yii::t('app', 'Assign'); //$model->getCurrentCompaintStatus(); //Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'applicability-modal ' . $class, 'data-complaint_code' => $model->complaint_code, 'data-machine_code' => '', 'disabled' => $disable_assign];
            echo GhostHtml::a_alert('<i class="fa fa-user"></i>', ['/complaint/tbl-complaint-assignment/assign-complaint', 'complaint_code' => $model->complaint_code], $options);
            ?>  


        </div>
    </div>
</div>