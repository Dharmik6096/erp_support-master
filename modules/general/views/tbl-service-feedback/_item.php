<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $master = Yii::$app->general->getmultiforeignkey($model->moduleCode, ['projectCode'], 'project_name');
            $master_detail = strlen($master) >= 25 ? substr($master, 0, 25) . '...' : $master;
            ?>
            <?php
            $feedback = html::encode($model->question);
            $feed_detail = strlen($feedback) >= 22 ? substr($feedback, 0, 22) . '...' : $feedback;
            ?>
            <?php
            $review = html::encode($model->remarks);
            $review_detail = strlen($review) >= 22 ? substr($review, 0, 22) . '...' : $review;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('Code') ?>: </b><?= html::encode($model->module_code) ?>
            </div> 

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('Project Name') ?>: </b><span  title='<?= $master ?>'><?= html::encode($master_detail) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('question') ?>: </b><span  title='<?= $feedback ?>'><?= html::encode($feed_detail) ?></span>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('answer') ?>: </b><?= html::encode($model->answer) ?>
            </div> 

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('remarks') ?>: </b><span  title='<?= $review ?>'><?= html::encode($review_detail) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

            <?php
            ?>
        </div>
    </div>
</div>
