<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\webservice\models\TblAppActivation */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-app-activation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'type')->textInput() ?>

    <?= $form->field($model, 'code')->textInput() ?>

    <?= $form->field($model, 'mobile_no')->textInput() ?>

    <?= $form->field($model, 'imei_no')->textInput() ?>

    <?= $form->field($model, 'orignating_timestamp')->textInput() ?>

    <?= $form->field($model, 'posting_timestamp')->textInput() ?>

    <?= $form->field($model, 'sms_sent')->textInput() ?>

    <?= $form->field($model, 'sms_log')->textInput() ?>

    <?= $form->field($model, 'otp_code')->textInput() ?>

    <?= $form->field($model, 'token')->textInput() ?>

    <?= $form->field($model, 'is_active')->textInput() ?>

    <?= $form->field($model, 'is_delete')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'is_expired')->textInput() ?>

    <?= $form->field($model, 'expired_datetime')->textInput() ?>

    <?= $form->field($model, 'device_id')->textInput() ?>

    <?= $form->field($model, 'version_no')->textInput() ?>

    <?= $form->field($model, 'identity_code')->textInput() ?>

    <?= $form->field($model, 'language_code')->textInput() ?>

    <?= $form->field($model, 'mobile_details')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
