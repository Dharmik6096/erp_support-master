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
            $company_name = Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            $comp_name = strlen($company_name) >= 17 ? substr($company_name, 0, 17) . '...' : $company_name;
            ?>
            <?php
            $location_detail = Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
            $loc_detail = strlen($location_detail) >= 17 ? substr($location_detail, 0, 17) . '...' : $location_detail;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('dispatch_code') ?>: </b><?= html::encode($model->dispatch_code) ?>
            </div>
            <?php
            $project_name = html::encode(Yii::$app->general->getforeignkey($model->projectCode, 'project_name'));
            $prj_name = strlen($project_name) >= 17 ? substr($project_name, 0, 17) . '...' : $project_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_code') ?>: </b><span  title='<?= $project_name ?>'><?= html::encode($prj_name) ?></span>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $company_name ?>'><?= html::encode($comp_name) ?></span>
            </div>
            <!--<div class="clearfix"></div>-->
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('location_code') ?>: </b><span  title='<?= $location_detail ?>'><?= html::encode($loc_detail) ?></span>
            </div>

            <div class="col-md-6"></div>
            <div class="clearfix"></div>          

            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('dispatch_datetime') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->dispatch_datetime)) ?>
            </div>
            <?php
            $invoice = html::encode($model->invoice_no);
            $invoiceNo = strlen($invoice) >= 4 ? substr($invoice, 0, 4) . '...' : $invoice;
            ?>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('invoice_no') ?>: </b><span  title='<?= $invoice ?>'><?= html::encode($invoiceNo) ?></span>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <div class="push-bit-top action-btn-gorup">

                <?php
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success'];
                echo GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-dispatch/view', 'id' => $model->dispatch_code], $options)
                ?>

            </div>

        </div>
    </div>
</div>

