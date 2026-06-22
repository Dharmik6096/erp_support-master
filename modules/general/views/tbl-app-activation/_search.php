<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\webservice\models\TblAppActivationSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-app-activation-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'activation_id') ?>

    <?= $form->field($model, 'type') ?>

    <?= $form->field($model, 'code') ?>

    <?= $form->field($model, 'mobile_no') ?>

    <?= $form->field($model, 'imei_no') ?>

    <?php // echo $form->field($model, 'orignating_timestamp') ?>

    <?php // echo $form->field($model, 'posting_timestamp') ?>

    <?php // echo $form->field($model, 'sms_sent') ?>

    <?php // echo $form->field($model, 'sms_log') ?>

    <?php // echo $form->field($model, 'otp_code') ?>

    <?php // echo $form->field($model, 'token') ?>

    <?php // echo $form->field($model, 'is_active') ?>

    <?php // echo $form->field($model, 'is_delete') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'is_expired') ?>

    <?php // echo $form->field($model, 'expired_datetime') ?>

    <?php // echo $form->field($model, 'device_id') ?>

    <?php // echo $form->field($model, 'version_no') ?>

    <?php // echo $form->field($model, 'identity_code') ?>

    <?php // echo $form->field($model, 'language_code') ?>

    <?php // echo $form->field($model, 'lat_long') ?>

    <?php // echo $form->field($model, 'mobile_details') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
