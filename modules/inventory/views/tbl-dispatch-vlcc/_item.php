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
            $state = Yii::$app->general->getforeignkey($model->stateCode, 'state_name');
            $state_name = strlen($state) >= 10 ? substr($state, 0, 10) . '...' : $state;
            ?>

            <?php
            $district = Yii::$app->general->getforeignkey($model->districtCode, 'district_name');
            $district_name = strlen($district) >= 9 ? substr($district, 0, 9) . '...' : $district;
            ?>
            <strong><?php // html::encode($model->first_name)                  ?></strong>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('dispatch_vlcc_code') ?>: </b><?= html::encode($model->dispatch_vlcc_code) ?>
            </div>
            <?php
            $project_name = html::encode(Yii::$app->general->getforeignkey($model->projectCode, 'project_name'));
            $prj_name = strlen($project_name) >= 23 ? substr($project_name, 0, 23) . '...' : $project_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_code') ?>: </b><span  title='<?= $project_name ?>'><?= html::encode($prj_name) ?></span>
            </div>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('location_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->locationCode, 'location_name')) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('state_code') ?>: </b><span  title='<?= $state ?>'><?= html::encode($state_name) ?></span> </div>
            <!--<div class="clearfix"></div>-->
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('district_code') ?>: </b><span  title='<?= $district ?>'><?= html::encode($district_name) ?></span>  </div>

            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <div class="push-bit-top action-btn-gorup">

                <?php
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success'];
                echo GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-dispatch-vlcc/view', 'id' => $model->dispatch_vlcc_code], $options)
                ?>

            </div>

        </div>
    </div>
</div>

