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
            $state = str_replace(' ', '', $state);
            $state_name = strlen($state) >= 7 ? substr($state, 0, 7) . '...' : $state;
            ?>

            <?php
            $district = Yii::$app->general->getforeignkey($model->districtCode, 'district_name');
            $district_name = strlen($district) >= 7 ? substr($district, 0, 7) . '...' : $district;
            ?>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('region_code') ?>: </b><?= html::encode($model->region_code) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('region_name') ?>: </b><?= html::encode($model->region_name) ?>

            </div>
            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('state_code') ?>: </b><span  title='<?= $state ?>'><?= html::encode($state_name) ?></span>
            </div>

            <div class="col-md-6">
                <b> <?= $model->getAttributeLabel('district_code') ?>: </b><span  title='<?= $district ?>'><?= html::encode($district_name) ?></span>             </div>
            <?php
            $organisation = Yii::$app->general->getforeignkey($model->branchCode, 'organisation_name');
            $orgn_name = strlen($organisation) >= 27 ? substr($organisation, 0, 27) . '...' : $organisation;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $organisation ?>'><?= html::encode($orgn_name) ?></span>
            </div>
        </div>

        <div class="push-bit-top action-btn-gorup">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-regions/update', 'id' => $model->region_code], $options)
            ?>
        </div>
    </div>
</div>