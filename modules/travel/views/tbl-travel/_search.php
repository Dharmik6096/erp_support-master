<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\TblTravelSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-travel-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'travel_code') ?>

    <?= $form->field($model, 'start_datetime') ?>

    <?= $form->field($model, 'device_id') ?>

    <?= $form->field($model, 'job_id') ?>

    <?= $form->field($model, 'job_type') ?>

    <?php // echo $form->field($model, 'vehicle_type') ?>

    <?php // echo $form->field($model, 'user_code') ?>

    <?php // echo $form->field($model, 'start_lat_long') ?>

    <?php // echo $form->field($model, 'end_lat_long') ?>

    <?php // echo $form->field($model, 'end_datettime') ?>

    <?php // echo $form->field($model, 'remarks') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
