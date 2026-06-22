<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;
?>


<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $location_detail = html::encode($model->location_detail);
            $loc_detail = strlen($location_detail) >= 17 ? substr($location_detail, 0, 17) . '...' : $location_detail;
                    
            $fullRemarks = html::encode($model->remarks);
            $remarks = strlen($fullRemarks) >= 17 ? substr($fullRemarks, 0, 17) . '...' : $fullRemarks;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('from_org_master_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->fromOrgMasterCode, 'organisation_name')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('from_user_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->fromUserCode, 'name')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('to_org_master_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->toOrgMasterCode, 'organisation_name')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('to_user_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->toUserCode, 'name')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('invoice_no') ?>: </b><?= html::encode($model->invoice_no) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('location_detail') ?>: </b><span  title='<?= $location_detail ?>'><?= html::encode($loc_detail) ?></span>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('dispatch_date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->dispatch_date)) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('remarks') ?>: </b><span  title='<?= $fullRemarks ?>'><?= html::encode($remarks) ?></span>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-material-dispatch/view', 'id' => $model->material_dispatch_code], $options)
            ?>  
        </div>
    </div>
</div>

