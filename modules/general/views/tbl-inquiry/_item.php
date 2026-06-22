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
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('inquiry_code') ?>: </b><?= html::encode($model->inquiry_code) ?>
            </div> 
            <?php
            $device = Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
            $device_type = strlen($device) >= 25 ? substr($device, 0, 25) . '...' : $device;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('mobile_no') ?>: </b><?= html::encode($model->mobile_no) ?>
            </div> 
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('device_type') ?>: </b><span  title='<?= $device ?>'><?= html::encode($device_type) ?></span>
            </div>  
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('quantity') ?>: </b><?= html::encode($model->quantity) ?>
            </div> 
            <?php
            $rema = $model->remarks;
            $remark = strlen($rema) >= 25 ? substr($rema, 0, 25) . '...' : $rema;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('remarks') ?>: </b><span  title='<?= $rema ?>'><?= html::encode($remark) ?></span>
            </div>  


        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

        </div>
    </div>
</div>
