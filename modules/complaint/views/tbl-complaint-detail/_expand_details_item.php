<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-3 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <strong><?php // html::encode($model->first_name)    ?></strong>
            <div class="clearfix"></div>
            <b> <?= $model->getAttributeLabel('complaint_detail_code') ?>: </b><?= html::encode($model->complaint_detail_code) ?>
            <div class="clearfix"></div>
            <b> <?= $model->getAttributeLabel('machine_sr_no') ?>: </b><?= html::encode($model->machine_sr_no) ?>
            <div class="clearfix"></div>
            <b> <?= $model->getAttributeLabel('remarks') ?>: </b><?= html::encode($model->remarks) ?>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<!--</div>
</div>-->