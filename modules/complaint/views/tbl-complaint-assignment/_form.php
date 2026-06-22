<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintAssignment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-complaint-assignment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'complaint_assignmnet_code')->textInput() ?>

    <?= $form->field($model, 'complaint_detail_code')->textInput() ?>

    <?= $form->field($model, 'complaint_code')->textInput() ?>

    <?= $form->field($model, 'user_code')->textInput() ?>

    <?= $form->field($model, 'complaint_status')->textInput() ?>

    <?= $form->field($model, 'status_datetime')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
