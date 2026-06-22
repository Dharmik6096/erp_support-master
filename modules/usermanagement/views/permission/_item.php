<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $group_name = html::encode($model->description);
            $grp_name = strlen($group_name) >= 20 ? substr($group_name, 0, 20) . '...' : $group_name;
            ?>
            <?php
            $name = html::encode($model->name);
            $prm_name = strlen($name) >= 25 ? substr($name, 0, 25) . '...' : $name;
            ?>
            <?php
            $group_code = html::encode($model->group_code);
            $grp_code = strlen($group_code) >= 27 ? substr($group_code, 0, 27) . '...' : $group_code;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('name') ?>: </b><span  title='<?= $name ?>'><?= html::encode($prm_name) ?></span>
            </div>  
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('description') ?>: </b><span  title='<?= $group_name ?>'><?= html::encode($grp_name) ?></span>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('group_code') ?>: </b><span  title='<?= $group_code ?>'><?= html::encode($grp_code) ?></span>
            </div>  

        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Set Rights', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-key"></i>', ['/usermanagement/permission/view', 'id' => $model->name], $options)
            ?>
        </div>
    </div>
</div>
