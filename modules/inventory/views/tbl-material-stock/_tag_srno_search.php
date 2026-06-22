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
        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-2', FALSE, 'org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch'); ?>
        <?= Html::hiddenInput('user_filter', TRUE, ['id' => 'tblmaterialstocksearch-user_filter']); ?>
        <?= Yii::$app->dropdown->orgUser($model, $form, 'tblmaterialstocksearch-org_master_code,tblmaterialstocksearch-user_filter', 'user_code', false, false, 'form-group col-sm-2', 'fa fa-user fa-1halfx text-muted', 'Select User', TRUE); ?>
        <div class="col-sm-2">
            <?= Yii::$app->controls->date($model, $form, 'f_from_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_from_date'); ?>
        </div>
        <div class="col-sm-2">
            <?= Yii::$app->controls->date($model, $form, 'f_to_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_to_date'); ?>
        </div>
        <?php //Yii::$app->dropdown->dropdown('spare_code', $model, $form, 'fa fa-cogs fa-1halfx text-muted', 'col-md-2', $model->getAttributeLabel('product_code'), false, 'product_code', TRUE);
            echo Yii::$app->dropdown->generalMaster('spare_type', $model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-2', false, 'product_code', 'master_code', '', FALSE, '', '', '', True, '', FALSE,'', '',true, true);
        ?>
        <div class="col-sm-2">
            <?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search mt20 ml15']) ?>
        </div>
        <?php \yii\widgets\ActiveForm::end(); ?>
    </div>
</div>