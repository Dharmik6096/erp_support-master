<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            $status = Yii::$app->general->getGeneralMasterName($model->status);
            ?>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('trip_code') ?>: </b><?= html::encode($model->trip_code) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('trip_no') ?>: </b><?= html::encode($model->trip_no) ?>
            </div>
            <div class="col-md-12">
                <b> <?= Yii::t('app', 'Date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->from_date) . ' To ' . Yii::$app->controls->view_date($model->to_date)) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('user_code') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($model->userCode, 'name')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('purpose') ?>: </b><?= html::encode(Yii::$app->general->getGeneralMasterName($model->purpose)) ?>
            </div>
            <div class="col-md-12">
                <?php
                $regionName = Yii::$app->general->getGeneralMasterName($model->region_code);
                $regionName = !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
                ?>
                <b> <?= $model->getAttributeLabel('region_code') ?>: </b><?= html::encode($regionName) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('status') ?>: </b><?= html::encode($status) ?>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $class = ' btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-left ';
//            $class .= Yii::$app->session->get('UserCode') == $model->user_code ? ' disabled ' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'View'), 'class' => 'trip-request-modal ' . $class, 'data-trip_code' => $model->trip_code, 'data-view_type' => 'approve'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/trip/tbl-trip-request/trip-view', 'trip_code' => $model->trip_code], $options);
            ?>
            <?php
            $class = ' btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center ';
            $class .= $status == 'Closed' || $status == 'Rejected' || Yii::$app->session->get('UserCode') != $model->user_code ? ' disabled ' : '';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Edit'), 'class' => 'trip-request-modal-a ' . $class, 'data-trip_code' => $model->trip_code, 'data-view_type' => 'view'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/trip/tbl-trip-request/update', 'trip_code' => $model->trip_code], $options);
            ?>
            <?php
            $class = ' btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-right ';
//            $class .= $status == 'Approved' ? ' ' : ' disabled';
            $ref_type = 'TRIP';
            $id = $model->getExpenseMasterCode();
            $expStatus = $model->getExpenseStatus($id);
            $org_master_code = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'org_master_code');
            $org_master_code = ($org_master_code == 'N/A') ? '' : $org_master_code;
            $from_date = Yii::$app->controls->view_date($model->from_date);
            $to_date = Yii::$app->controls->view_date($model->to_date);
            $url = ['/expense/tbl-expense-master/create', 'id' => $id, 'ref_type' => 'TRIP', 'ref_code' => $model->trip_code];
            $url = !empty($id) && $status == 'Closed' ? ['/expense/tbl-expense-master/update-expense-detail', 'org_master_code' => $org_master_code, 'user_code' => $model->user_code, 'from_date' => $from_date, 'to_date' => $to_date, 'status' => $expStatus, 'exp_type' => 1] : $url;
            $class .=!empty($id) && $status == 'Closed' ? '' : ($status == 'Approved' ? ' ' : ' disabled');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Expence'), 'class' => 'close-trip-modal ' . $class, 'data-trip_code' => $model->trip_code];
            !empty($id) && $status == 'Closed' ? $options['target'] = '_blank' : '';
            echo GhostHtml::a('<i class="fa fa-money"></i>', $url, $options);
            ?>
        </div>
    </div>
</div>