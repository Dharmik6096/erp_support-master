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
            $org_name = strlen($model->organisation_name) >= 25 ? substr($model->organisation_name, 0, 25) . '...' : $model->organisation_name;
            $org_type = Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value');
            ?>
            <div class="col-md-12">
                <div class="col-sm-10 no-left-padding mt15">
                    <b> <?= $model->getAttributeLabel('org_master_code') ?>: </b><?= html::encode($model->org_master_code) ?>
                </div>
                <div class="col-sm-2 no-right-padding">
                    <?php
                    $class = strtolower($org_type) == 'company' ? '' : 'disabled';
                    $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Project Group', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center ' . $class];
                    echo GhostHtml::a('<i class="fa fa-cubes"></i>', ['/organisation/tbl-organisation-master/project-group-mapping', 'id' => $model->org_master_code], $options);
                    ?>
                </div>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('org_master_type') ?>: </b><?= Yii::t('app', html::encode($org_type)) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('organisation_name') ?>: </b><span  title='<?= $model->organisation_name ?>'><?= html::encode($org_name) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-md-12">         

            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/organisation/tbl-organisation-master/view', 'id' => $model->org_master_code], $options)
            ?>

            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-organisation-master/update', 'id' => $model->org_master_code], $options);
            ?>
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Delete', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-right delete-record', 'data-val' => $model->org_master_code, 'data-name' => $model->organisation_name];
            echo GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/organisation/tbl-organisation-master/delete', 'id' => $model->org_master_code], $options);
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