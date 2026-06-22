<?php

use yii\helpers\Html;
?>

<div class="block shadow-z-1 paddingview search-filters">
    <div class="row panel-body">
        <?php
        $form = \yii\widgets\ActiveForm::begin([
                    'options' => [
                        'id' => 'search-filters',
                        'field-class' => 'form-group col-sm-3'
                    ],
                    'method' => 'get',
        ]);
        ?>
        <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'to_org_master_code', '', false); ?>
        <?= Html::hiddenInput('user_filter', TRUE, ['id' => 'tblmaterialintransitsearch-user_filter']); ?>
        <?= Yii::$app->dropdown->orgUser($model, $form, 'tblmaterialintransitsearch-to_org_master_code,tblmaterialintransitsearch-user_filter', 'to_user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User'); ?>
        <!--        <div class="col-md-3">
                    //<? Yii::$app->controls->date($model, $form, 'dispatch_date', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, 'Transaction Date'); ?>
                </div>-->
        <div class="col-sm-2">
            <?= Yii::$app->controls->date($model, $form, 'from_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_from_date'); ?>
        </div>
        <div class="col-sm-2">
            <?= Yii::$app->controls->date($model, $form, 'to_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_to_date'); ?>
        </div>
        <div class="col-sm-3">
            <?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search mt20 ml15']) ?>
        </div>
        <?php \yii\widgets\ActiveForm::end(); ?>
    </div>
</div>