<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-complaint-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'complaint_code') ?>

    <?= $form->field($model, 'project_code') ?>

    <?= $form->field($model, 'state_code') ?>

    <?= $form->field($model, 'district_code') ?>

    <?= $form->field($model, 'plant_code') ?>

    <?php // echo $form->field($model, 'mcc_code') ?>

    <?php // echo $form->field($model, 'vlcc_name') ?>

    <?php // echo $form->field($model, 'complaint_datetime') ?>

    <?php // echo $form->field($model, 'complaint_type') ?>

    <?php // echo $form->field($model, 'complaint_status') ?>

    <?php // echo $form->field($model, 'complaint_remarks') ?>

    <?php // echo $form->field($model, 'contact_person') ?>

    <?php // echo $form->field($model, 'contact_person_no') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
