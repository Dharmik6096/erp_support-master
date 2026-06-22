<?php

use yii\helpers\Url;
use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('expense_master_code') ?>: </b><?= html::encode($model->expense_master_code) ?>
                <div class="clearfix"></div>          
            </div>
            <?php
            $user_name = Yii::$app->general->getforeignkey($model->userCode, 'name');
            $user = strlen($user_name) >= 26 ? substr($user_name, 0, 26) . '...' : $user_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('user_code') ?>: </b><span  title='<?= $user_name ?>'><?= html::encode($user) ?></span>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('expense_datetime') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->expense_datetime)) ?>
            </div>  
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('status') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value')) ?>
            </div>        
        </div>
        <div class="push-bit-top action-btn-gorup">            
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/expense/tbl-expense-master/view', 'id' => $model->expense_master_code], $options)
            ?>
        </div>
    </div>
</div>