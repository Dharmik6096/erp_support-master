<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\TblDispatchMasterSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-dispatch-master-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'dispatch_code') ?>

    <?= $form->field($model, 'project_code') ?>

    <?= $form->field($model, 'org_master_code') ?>

    <?= $form->field($model, 'location_detail') ?>

    <?= $form->field($model, 'dispatch_datetime') ?>

    <?php // echo $form->field($model, 'vehicle_no') ?>

    <?php // echo $form->field($model, 'mode_of_transport') ?>

    <?php // echo $form->field($model, 'arriving_detail') ?>

    <?php // echo $form->field($model, 'driver_detail') ?>

    <?php // echo $form->field($model, 'received_detail') ?>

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
