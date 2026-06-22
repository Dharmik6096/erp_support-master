<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeLeaveDetailSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-employee-leave-detail-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'leave_detail_code') ?>

    <?= $form->field($model, 'leave_date') ?>

    <?= $form->field($model, 'leave_type') ?>

    <?= $form->field($model, 'day_type') ?>

    <?= $form->field($model, 'day_count') ?>

    <?php // echo $form->field($model, 'employee_code') ?>

    <?php // echo $form->field($model, 'salary_done') ?>

    <?php // echo $form->field($model, 'approved_by') ?>

    <?php // echo $form->field($model, 'leave_reason') ?>

    <?php // echo $form->field($model, 'leave_status') ?>

    <?php // echo $form->field($model, 'reject_reason') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'leave_from') ?>

    <?php // echo $form->field($model, 'leave_to') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
