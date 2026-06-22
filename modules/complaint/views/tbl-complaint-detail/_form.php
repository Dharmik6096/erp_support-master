<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintDetail */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-complaint-detail-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'complaint_detail_code')->textInput() ?>

    <?= $form->field($model, 'complaint_code')->textInput() ?>

    <?= $form->field($model, 'machine_code')->textInput() ?>

    <?= $form->field($model, 'machine_sr_no')->textInput() ?>

    <?= $form->field($model, 'remarks')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
