<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\TblTravel */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-travel-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'travel_code')->textInput() ?>

    <?= $form->field($model, 'device_id')->textInput() ?>

    <?= $form->field($model, 'job_id')->textInput() ?>

    <?= $form->field($model, 'job_type')->textInput() ?>

    <?= $form->field($model, 'vehicle_type')->textInput() ?>

    <?= $form->field($model, 'user_code')->textInput() ?>

    <?= $form->field($model, 'start_lat_long')->textInput() ?>

    <?= $form->field($model, 'end_lat_long')->textInput() ?>

    <?= $form->field($model, 'end_datettime')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
