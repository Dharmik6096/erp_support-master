<?php

use webvimark\modules\UserManagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;
use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>
<?php
//    $attribute = [
//            ['attribute' => 'org_master_code', 'enableSorting' => false, 'filter' => false, 'value' => function($model) {
//                return $model->getPartyName();
//            }],
//            ['attribute' => 'from_date', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->controls->view_date($model->from_date);
//            }, 'filter' => false],
//            ['attribute' => 'to_date', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->controls->view_date($model->to_date);
//            }, 'filter' => false],
//            ['attribute' => 'purpose', 'enableSorting' => false, 'filter' => false],
//            ['attribute' => 'region_code', 'enableSorting' => false, 'value' => function($model) {
//                $regionName = Yii::$app->general->getGeneralMasterName($model->region_code);
//                return !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
//            }],
//            ['attribute' => 'travelling_mode', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getGeneralMasterName($model->travelling_mode);
//            }],
//            ['attribute' => 'priority', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) use ($form, $allowEdit) {
//                return $allowEdit ? '<span class="trip_update" id="trip_priority_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->generalMaster('trip_priority', $model, $form, 'priority', '', '') . '</span>' : Yii::$app->general->getforeignkey($model->priorityType, 'field_value');
//            }, 'filter' => false],
//            ['attribute' => 'substitute', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) use ($form, $allowEdit) {
//                return $allowEdit ? '<span class="trip_update" id="trip_substitute_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->OrganizationUserWithoutRls($model, $form, '[' . $model->trip_detail_code . ']substitute', 'Select ' . $model->getAttributeLabel('substitute'), '', '', false, false, true) . '</span>' : Yii::$app->general->getforeignkey($model->user, 'name');
//            }, 'filter' => false],
//            ['attribute' => 'is_visited', 'enableSorting' => false, 'value' => function($model) {
//                return $model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No');
//            }, 'filter' => false],
//            ['attribute' => 'remarks', 'enableSorting' => false, 'filter' => false],
//            ['attribute' => 'status_remarks', 'format' => 'raw', 'value' => function($model) use ($form, $allowEdit, $user_code) {
//                $status = Yii::$app->general->getGeneralMasterName($model->status);
//                if ($allowEdit && ($status == '' || strtolower($status) == 'created')) {
//                    $title = Yii::t('app', 'Approve');
//                    $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'approve_trip_details ', 'data-trip_detail_code' => $model->trip_detail_code, 'data-user_code' => $user_code, 'disabled' => ''];
//                    $reject_title = Yii::t('app', 'Reject');
//                    $reject_options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $reject_title, 'class' => 'reject_trip_details ', 'data-trip_detail_code' => $model->trip_detail_code, 'data-user_code' => $user_code, 'disabled' => ''];
//                    return '<span class="approve_trip form_grid_input_with_icons" id="span_approve_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '">' . Html::activeTextInput($model, 'status_remarks', ['class' => 'form-control', 'id' => 'tbltripdetail-' . $model->trip_detail_code . '-status_remarks']) . Html::a('<i class="fa fa-check" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '"></i>', null, $options) . Html::a('<i class="fa fa-times" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '"></i>', null, $reject_options) . '</span>';
//                } else {
//                    return $model->status_remarks;
//                }
//            }, 'enableSorting' => false, 'filter' => false],
//    ];
//    $array = [];
//    $array['id'] = 'trip-detail-grid';
//    $array['attributes'] = $attribute;
//    $array['active_column'] = false;
//    $grid_option = $array;
//    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
?>
<?php
$form = ActiveForm::begin([
            'validateOnBlur' => true,
            'errorCssClass' => 'error',
            'id' => $model->trip_detail_code,
            'fieldConfig' => [
                'errorOptions' => ['class' => 'help-block'],
                'options' => ['class' => 'form-group col-md-12'],
            ],
        ]);
$status = Yii::$app->general->getGeneralMasterName($model->status);
?>
<div class="view media col-sm-6 col-lg-4 col-md-4 col-xs-12 job_container card_view_controls">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('org_master_code') ?>: </b><?= html::encode($model->getPartyName()) ?>
            </div>
            <div class="col-md-12">
                <b> <?= Yii::t('app', 'Date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($model->from_date) . ' To ' . Yii::$app->controls->view_date($model->to_date)) ?>
            </div>
            <div class="col-md-12">
                <?php
                $regionName = Yii::$app->general->getGeneralMasterName($model->region_code);
                $regionName = !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
                ?>
                <b> <?= $model->getAttributeLabel('region_code') ?>: </b> <?= html::encode($regionName) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('travelling_mode') ?>: </b> <?= html::encode(Yii::$app->general->getGeneralMasterName($model->travelling_mode)) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('purpose') ?>: </b><?= html::encode($model->purpose) ?>
            </div>
            <?php if ($allowEdit) { ?>
                <div class="col-md-12 control_wrapper_width_100-60">
                    <b class="pull-left margin_top_5"> <?= $model->getAttributeLabel('priority') ?>: </b> <?= '<span class="trip_update" id="trip_priority_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->generalMaster('trip_priority', $model, $form, 'priority', '', '') . '</span>' ?>
                </div>
                <div class="col-md-12 control_wrapper_width_100-80">
                    <b class="pull-left margin_top_5"> <?= $model->getAttributeLabel('substitute') ?>: </b> <?= '<span class="trip_update" id="trip_substitute_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->OrganizationUserWithoutRls($model, $form, '[' . $model->trip_detail_code . ']substitute', 'Select ' . $model->getAttributeLabel('substitute'), '', '', false, false, true) . '</span>' ?>
                </div>
            <?php } else { ?>
                <div class="col-md-12">
                    <b> <?= $model->getAttributeLabel('priority') ?>: </b> <?= html::encode(Yii::$app->general->getforeignkey($model->priorityType, 'field_value')) ?>
                </div>
                <div class="col-md-12">
                    <b> <?= $model->getAttributeLabel('substitute') ?>: </b> <?= html::encode(Yii::$app->general->getforeignkey($model->user, 'name')) ?>
                </div>
            <?php } ?>
            <div class="clearfix"></div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('is_visited') ?>: </b> <?= html::encode($model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No')) ?>
            </div>
            <div class="col-md-12">
                <b> <?= $model->getAttributeLabel('remarks') ?>: </b> <?= html::encode($model->remarks) ?>
            </div>
            <?php if ($allowEdit && ($status == '' || strtolower($status) == 'created')) { ?>
                <div class="col-md-12 control_wrapper_width_100-110">
                    <b class="pull-left"> <?= $model->getAttributeLabel('status_remarks') ?>: </b> <?= '<span class="approve_trip " id="span_approve_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '">' . Html::activeTextInput($model, 'status_remarks', ['class' => 'form-control', 'id' => 'tbltripdetail-' . $model->trip_detail_code . '-status_remarks']) ?>
                </div>
            <?php } else { ?>
                <div class="col-md-12">
                    <b> <?= $model->getAttributeLabel('status_remarks') ?>: </b> <?= html::encode($model->status_remarks) ?>
                </div>
            <?php } ?>
            <div class="clearfix"></div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">
            <?php
            $appendClass = " disabled_div ";
            if ($allowEdit && ($status == '' || strtolower($status) == 'created')) {
                $appendClass = "";
            }
            $title = Yii::t('app', 'Approve');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'approve_trip_details approve_reject_' . $model->trip_detail_code . ' btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-left ' . $appendClass, 'data-trip_detail_code' => $model->trip_detail_code, 'data-user_code' => $user_code];
            $reject_title = Yii::t('app', 'Reject');
            $reject_options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $reject_title, 'class' => 'reject_trip_details approve_reject_' . $model->trip_detail_code . ' btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-right ' . $appendClass, 'data-trip_detail_code' => $model->trip_detail_code, 'data-user_code' => $user_code];
            echo Html::a('<i class="fa fa-check" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '"></i>', null, $options);
            echo Html::a('<i class="fa fa-times" data-trip_detail_code="' . $model->trip_detail_code . '" data-user_code="' . $user_code . '"></i>', null, $reject_options);
            ?>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
