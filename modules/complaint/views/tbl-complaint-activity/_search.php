<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintActivitySearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-complaint-activity-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'complaint_activity_code') ?>

    <?= $form->field($model, 'complaint_detail_code') ?>

    <?= $form->field($model, 'complaint_code') ?>

    <?= $form->field($model, 'complaint_remarks') ?>

    <?= $form->field($model, 'warranty_status') ?>

    <?php // echo $form->field($model, 'status_datetime') ?>

    <?php // echo $form->field($model, 'complaint_status') ?>

    <?php // echo $form->field($model, 'user_code') ?>

    <?php // echo $form->field($model, 'is_spare_required') ?>

    <?php // echo $form->field($model, 'is_spare_changed') ?>

    <?php // echo $form->field($model, 'parent_item') ?>

    <?php // echo $form->field($model, 'spare_item') ?>

    <?php // echo $form->field($model, 'old_sr_no') ?>

    <?php // echo $form->field($model, 'new_sr_no') ?>

    <?php // echo $form->field($model, 'spare_detail') ?>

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
