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
            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('master_code') ?>: </b><?= html::encode($model->master_code) ?>
            </div>
            <div class="col-md-6">
                <b><?= $model->getAttributeLabel('item_code') ?>: </b><?= html::encode($model->item_code) ?>
            </div> 

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('master_type') ?>: </b><?= html::encode($model->master_type) ?>
            </div>    
            <?php
            $field = $model->field_value;
            $filed_detail = strlen($field) >= 25 ? substr($field, 0, 25) . '...' : $field;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('field_value') ?>: </b><span  title='<?= $field ?>'><?= html::encode($filed_detail) ?></span>
            </div>
            <?php
            $parent = isset($model->parent_id) ? Yii::$app->general->getforeignkey($model->parentId, 'field_value') : ' N/A';
            $parent_id = strlen($parent) >= 23 ? substr($parent, 0, 23) . '...' : $parent;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('parent_id') ?>:  </b><span  title='<?= $parent ?>'><?= html::encode($parent_id) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

        </div>
    </div>
</div>
