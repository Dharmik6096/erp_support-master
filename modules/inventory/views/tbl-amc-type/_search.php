<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\TblAmcTypeSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-amc-type-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'amc_type_code') ?>

    <?= $form->field($model, 'amc_type') ?>

    <?= $form->field($model, 'project_code') ?>

    <?= $form->field($model, 'org_master_code') ?>

    <?= $form->field($model, 'location_detail') ?>

    <?php // echo $form->field($model, 'dispatch_datetime') ?>

    <?php // echo $form->field($model, 'vehicle_no') ?>

    <?php // echo $form->field($model, 'mode_of_transport') ?>

    <?php // echo $form->field($model, 'arriving_detail') ?>

    <?php // echo $form->field($model, 'driver_detail') ?>

    <?php // echo $form->field($model, 'received_detail') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'invoice_no') ?>

    <?php // echo $form->field($model, 'location_code') ?>

    <?php // echo $form->field($model, 'remarks') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
