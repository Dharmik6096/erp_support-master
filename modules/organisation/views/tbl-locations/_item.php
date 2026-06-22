<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
?>

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $state = Yii::$app->general->getforeignkey($model->stateCode, 'state_name');
            $state_name = strlen($state) >= 10 ? substr(trim($state), 0, 10) . '...' : $state;
            ?>

            <?php
            $district = Yii::$app->general->getforeignkey($model->districtCode, 'district_name');
            $district_name = strlen($district) >= 7 ? substr($district, 0, 7) . '...' : $district;
            ?>

            <?php
            $location = $model->location_name;
            $location_name = strlen($location) >= 7 ? substr($location, 0, 7) . '...' : $location;
            ?>
            <?php
            $region = Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
            $region_code = strlen($region) >= 7 ? substr($region, 0, 7) . '...' : $region;
            ?>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('location_code') ?>: </b><?= html::encode($model->location_code) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('location_type') ?>: </b><?= html::encode($model->location_type) ?>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('location_name') ?>: </b><span  title='<?= $location ?>'><?= html::encode($location_name) ?></span>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('region_code') ?>: </b><span  title='<?= $region ?>'><?= html::encode($region_code) ?></span>
            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('state_code') ?>: </b><span  title='<?= $state ?>'><?= html::encode($state_name) ?></span>
            </div>

            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('district_code') ?>: </b><span  title='<?= $district ?>'><?= html::encode($district_name) ?></span>             </div>

        </div>

        <div class="push-bit-top action-btn-gorup">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-locations/update', 'id' => $model->location_code], $options)
            ?>
        </div>
    </div>
</div>