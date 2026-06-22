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
            <?php
            $master = Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
            $master_detail = strlen($master) >= 25 ? substr($master, 0, 25) . '...' : $master;
            ?>
            <?php
            $feedback = html::encode($model->feedback_detail);
            $feed_detail = strlen($feedback) >= 22 ? substr($feedback, 0, 22) . '...' : $feedback;
            ?>
             <?php
            $review = html::encode($model->review);
            $review_detail = strlen($review) >= 22 ? substr($review, 0, 22) . '...' : $review;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('feedback_code') ?>: </b><?= html::encode($model->feedback_code) ?>
            </div> 

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('user_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->userCode, 'name')) ?>
            </div>    

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('master_code') ?>: </b><span  title='<?= $master ?>'><?= html::encode($master_detail) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('feedback_detail') ?>: </b><span  title='<?= $feedback ?>'><?= html::encode($feed_detail) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('review') ?>: </b><span  title='<?= $review ?>'><?= html::encode($review_detail) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

            <?php
//            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center'];
//            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/general/tbl-feedback/view', 'id' => $model->feedback_code], $options)
            ?>
        </div>
    </div>
</div>
<!--</div>
</div>-->