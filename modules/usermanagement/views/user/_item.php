<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">

            <?php
            $name = $model->name;
            $VarName = strlen($name) >= 15 ? substr($name, 0, 15) . '...' : $name;
            ?>
            <div class="col-md-12">
                <div class="col-sm-10 no-left-padding mt15">
                    <b><?= $model->getAttributeLabel('name') ?>: </b>  <span  title='<?= $name ?>'><?= html::encode($VarName) ?></span>
                     <?php
                        $class = $model->is_active != 1 ? 'disabled' : '';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Roles'];
                        if(empty($class)){
                            echo GhostHtml::a('<i class="fa fa-key"></i>', ['/usermanagement/user-permission/set', 'id' => $model->id], $options);
                        }
                    ?>
                </div>
                <div class="col-sm-2 no-right-padding">
                    <?php
                    $class = $model->is_active != 1 ? 'disabled' : '';
                    $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-right '.$class];
                    echo GhostHtml::a('<i class="fa fa-eye"></i>', ['/usermanagement/user/user-view', 'id' => $model->id], $options)
                    ?>
                </div>
            </div>
            <?php
            $u_name = $model->username;
            $UserName = strlen($u_name) >= 20 ? substr($u_name, 0, 20) . '...' : $u_name;
            ?>
            <div class="col-sm-12">
                <b><?= $model->getAttributeLabel('username') ?>: </b><span  title='<?= $u_name ?>'><?= html::encode($UserName) ?></span>
            </div>





            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('user_code') ?>: </b><?= html::encode($model->user_code) ?>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('mobile_no') ?>: </b><?= html::encode($model->mobile_no) ?>
            </div>

            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('vendor_type') ?>: </b><?= html::encode($model->vendor_type) ?>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-md-12">
            <?php
            $class = $model->is_active != 1 ? 'disabled' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Organization', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left '.$class];
            echo GhostHtml::a('<i class="fa fa-link"></i>', ['/usermanagement/user/organization-map', 'id' => $model->id], $options)
            ?>

            <?php
            $class = $model->is_active != 1 ? 'disabled' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center '.$class];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/usermanagement/user/update', 'id' => $model->id], $options)
            ?>


            <?php /*
              <a href="#" title="<?= Yii::t('app', 'Delete'); ?>" class="btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right"><i class='fa fa-trash'></i></a>

             */ ?>

            <?php
            $class = $model->is_active != 1 ? 'disabled' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'locations', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right '.$class];
            echo GhostHtml::a('<i class="gi gi-google_maps"></i>', ['/usermanagement/user/location-map', 'id' => $model->id], $options)
            ?>


        </div>
    </div>
</div>
<!--</div>
</div>-->