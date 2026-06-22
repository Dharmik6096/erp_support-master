<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeAttendanceSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-employee-attendance-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'employee_attendance_code') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'in_time') ?>

    <?= $form->field($model, 'out_time') ?>

    <?= $form->field($model, 'day_count') ?>

    <?php // echo $form->field($model, 'employee_code') ?>

    <?php // echo $form->field($model, 'in_lat_long') ?>

    <?php // echo $form->field($model, 'out_lat_long') ?>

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
