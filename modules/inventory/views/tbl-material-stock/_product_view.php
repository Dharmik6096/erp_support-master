	
<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('material_stock_code') ?> : </b><?= html::encode($model->material_stock_code) ?>
            </div>
            <?php
            $prd = Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            $prd_name = strlen($prd) >= 20 ? substr($prd, 0, 20) . '...' : $prd;
            ?>
            <?php
            $org = Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            $org_name = strlen($org) >= 20 ? substr($org, 0, 20) . '...' : $org;
            ?>
            <?php
            $user = Yii::$app->general->getforeignkey($model->userCode, 'name');
            $usr_name = strlen($user) >= 20 ? substr($user, 0, 20) . '...' : $user;
            ?>
             <?php
            $invoice = $model->invoice_no;
            $invoiceNo = strlen($invoice) >= 4 ? substr($invoice, 0, 4) . '...' : $invoice;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('product_code') ?>: </b><span  title='<?= $prd ?>'><?= html::encode($prd_name) ?></span>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $org ?>'><?= html::encode($org_name) ?></span>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('user_code') ?>: </b><span  title='<?= $user ?>'><?= html::encode($usr_name) ?></span>
            </div>
             <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('dispatch_date') ?>:</b><?= html::encode(Yii::$app->controls->view_date($model->dispatch_date)) ?> 
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('sr_no') ?>: </b><?= html::encode($model->sr_no) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('invoice_no') ?>: </b><span  title='<?= $invoice ?>'><?= html::encode($invoiceNo) ?></span>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('grep_no') ?>: </b><?= html::encode($model->grep_no) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('qty') ?>: </b><?= html::encode($model->qty) ?>
            </div>



        </div>

        <div class="push-bit-top action-btn-gorup">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-material-stock/view', 'id' => $model->material_stock_code], $options)
            ?>
        </div>
    </div>
</div>