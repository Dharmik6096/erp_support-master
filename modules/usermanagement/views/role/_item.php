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
            $name = html::encode($model->description);
            $rl_name = strlen($name) >= 20 ? substr($name, 0, 20) . '...' : $name;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('name') ?>: </b><span  title='<?= $name ?>'><?= html::encode($rl_name) ?></span>
            </div>   
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('description') ?>: </b><span  title='<?= $group_name ?>'><?= html::encode($grp_name) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Set Permission', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-key"></i>', ['/usermanagement/role/view', 'id' => $model->name], $options)
            ?>
        </div>
    </div>
</div>
