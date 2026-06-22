<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $group_name = html::encode($model->name);
            $grp_name = strlen($group_name) >= 27 ? substr($group_name, 0, 27) . '...' : $group_name;
            ?>
            <?php
            $group_code = html::encode($model->code);
            $grp_code = strlen($group_code) >= 27 ? substr($group_code, 0, 27) . '...' : $group_code;
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('code') ?>: </b><span  title='<?= $group_code ?>'><?= html::encode($grp_code) ?></span>
            </div>  

            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('name') ?>: </b><span  title='<?= $group_name ?>'><?= html::encode($grp_name) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">


        </div>
    </div>
</div>
