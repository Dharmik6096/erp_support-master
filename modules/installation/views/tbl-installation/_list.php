<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $contact_person = html::encode($model->contact_person);

            $cont_per = strlen($contact_person) >= 20 ? substr($contact_person, 0, 20) . '...' : $contact_person;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('installation_code') ?>: </b><?= html::encode($model->installation_code) ?>
                <div class="clearfix"></div>          
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('installation_datetime') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->installation_datetime)) ?>
            </div>
            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('installation_type') ?>: </b><?= html::encode(($model->installation_type == '2') ? 'Re-installation' : 'Installation') ?>
            </div>
            <?php
            $project_name = html::encode(Yii::$app->general->getforeignkey($model->projectCode, 'project_name'));
            $prj_name = strlen($project_name) >= 17 ? substr($project_name, 0, 17) . '...' : $project_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_code') ?>: </b><span  title='<?= $project_name ?>'><?= html::encode($prj_name) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('vlcc_detail') ?>: </b><?= html::encode($model->vlcc_detail) ?>
            </div>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('contact_person') ?>: </b><span  title='<?= $contact_person ?>'><?= html::encode($cont_per) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code1') ?>: </b><?= Yii::t('app',html::encode(Yii::$app->general->getmultiforeignkey($model->organisationMasterCode, ['orgMasterType'], 'field_value'))) ?>
            </div>  
            <?php
            $organi = Yii::$app->general->getforeignkey($model->organisationMasterCode, 'organisation_name');
            $organi_name = strlen($organi) >= 22 ? substr($organi, 0, 22) . '...' : $organi;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code') ?>:  </b><span  title='<?= $organi ?>'><?= html::encode($organi_name) ?></span>
            </div>

        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/installation/tbl-installation/view', 'id' => $model->installation_code], $options)
            ?>
            <?php
            $options = ['target' => '_blank', 'title' => Yii::t('app', 'Print'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Print', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-print"></i>', ['/installation/tbl-installation/print-installation', 'id' => $model->installation_code], $options)
            ?>
            <?php
            $disable_assign = $model->status == '1' ? false : true;
            $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
            $class = ' btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-right ' . $assign_icon_class;
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Allow Re-installation', 'class' => 'assign-status ' . $class, 'data-val' => $model->installation_code, 'data-machine_code' => '', 'disabled' => $disable_assign];
            echo GhostHtml::a_alert('<i class="fa fa-repeat"></i>', ['/installation/tbl-installation/update-status', 'id' => $model->installation_code], $options);
            ?>
        </div>
    </div>
</div>

