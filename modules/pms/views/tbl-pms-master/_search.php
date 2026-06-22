<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\TblPmsMasterSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-pms-master-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'pms_master_code') ?>

    <?= $form->field($model, 'project_code') ?>

    <?= $form->field($model, 'state_code') ?>

    <?= $form->field($model, 'district_code') ?>

    <?= $form->field($model, 'plant_code') ?>

    <?php // echo $form->field($model, 'mcc_code') ?>

    <?php // echo $form->field($model, 'bmc_code') ?>

    <?php // echo $form->field($model, 'vlcc_code') ?>

    <?php // echo $form->field($model, 'vlcc_name') ?>

    <?php // echo $form->field($model, 'pms_datetime') ?>

    <?php // echo $form->field($model, 'pms_status') ?>

    <?php // echo $form->field($model, 'pms_remarks') ?>

    <?php // echo $form->field($model, 'contact_person') ?>

    <?php // echo $form->field($model, 'contact_person_no') ?>

    <?php // echo $form->field($model, 'location_code') ?>

    <?php // echo $form->field($model, 'org_master_code') ?>

    <?php // echo $form->field($model, 'location_detail') ?>

    <?php // echo $form->field($model, 'pms_performance') ?>

    <?php // echo $form->field($model, 'lat_long') ?>

    <?php // echo $form->field($model, 'device_id') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'other1') ?>

    <?php // echo $form->field($model, 'other2') ?>

    <?php // echo $form->field($model, 'location_name') ?>

    <?php // echo $form->field($model, 'approval_status') ?>

    <?php // echo $form->field($model, 'approval_remarks') ?>

    <?php // echo $form->field($model, 'update_status') ?>

    <?php // echo $form->field($model, 'pms_at') ?>

    <?php // echo $form->field($model, 'entry_type') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
