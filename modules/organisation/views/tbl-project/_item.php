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
            $company_name = Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            $comp_name = strlen($company_name) >= 17 ? substr($company_name, 0, 17) . '...' : $company_name;
            ?>
            <?php
            $project_name = html::encode($model->project_name);
            $prj_name = strlen($project_name) >= 20 ? substr($project_name, 0, 20) . '...' : $project_name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_code') ?>: </b><?= html::encode($model->project_code) ?>
            </div>   

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('project_name') ?>: </b><span  title='<?= $project_name ?>'><?= html::encode($prj_name) ?></span>
            </div>

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $company_name ?>'><?= html::encode($comp_name) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-left'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-project/update', 'id' => $model->project_code], $options)
            ?>

            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'locations', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right'];
            echo GhostHtml::a('<i class="gi gi-google_maps"></i>', ['/organisation/tbl-project/location-map', 'id' => $model->project_code], $options)
            ?>
            <?php /*
              <a href="<?=
              Url::to(['#', 'id' => $model->project_code], [
              'data' => [
              'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
              'method' => 'post',
              ]])
              ?>" title="<?= Yii::t('app', 'Delete'); ?>" class="btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right"><i class='fa fa-trash'></i></a>
             */
            ?>

        </div>
    </div>
</div>
<!--</div>
</div>-->