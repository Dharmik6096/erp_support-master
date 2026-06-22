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
            <?php
           
            $name = Yii::$app->general->getforeignkey($model->userCode, 'name');
            $usr_name = strlen($name) >= 17 ? substr($name, 0, 17) . '...' : $name;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('name') ?>: </b><span  title='<?= $name ?>'><?= html::encode($usr_name) ?></span>
            </div>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('mobile_no') ?>: </b><?= html::encode($model->mobile_no) ?>
            </div> 
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('code') ?>: </b><?= html::encode($model->code) ?>
            </div> 
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('activation_id') ?>: </b><?= html::encode($model->activation_id) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('orignating_timestamp') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->orignating_timestamp)) ?>
            </div> 
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $block = FALSE;
            $title = 'Block Login';
            $icon = '<i class="fa fa-life-ring"></i>';
            $class = 'btn-primary';
            if ($model->is_block == 1) {
                $block = TRUE;
                $title = 'Un-block Login';
                $icon = '<i class="fa fa-ban"></i>';
                $class = 'btn-danger';
            }
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'block-unblock btn btn-effect-ripple btn-fab btn-fab-xs pull-right ' . $class, 'data-id' => $model->activation_id, 'data-val' => $title . ' of ' . $model->activation_id];
            echo GhostHtml::a_alert($icon, ['/general/tbl-app-activation/block-unblock', 'id' => $model->activation_id], $options)
            ?>
            <?php
            if (!$block) {
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Allow Re-Login', 'class' => 'update-activation btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left', 'data-id' => $model->activation_id, 'data-val' => $model->activation_id];
                echo GhostHtml::a_alert('<i class="fa fa-refresh"></i>', ['/general/tbl-app-activation/update-activation', 'id' => $model->activation_id], $options);
            }
            ?>
        </div>
    </div>
</div>
