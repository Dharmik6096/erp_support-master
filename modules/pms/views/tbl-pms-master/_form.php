<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\TblPmsMaster */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-pms-master-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'pms_master_code')->textInput() ?>

    <?= $form->field($model, 'project_code')->textInput() ?>

    <?= $form->field($model, 'state_code')->textInput() ?>

    <?= $form->field($model, 'district_code')->textInput() ?>

    <?= $form->field($model, 'plant_code')->textInput() ?>

    <?= $form->field($model, 'mcc_code')->textInput() ?>

    <?= $form->field($model, 'vlcc_code')->textInput() ?>

    <?= $form->field($model, 'vlcc_name')->textInput() ?>

    <?= $form->field($model, 'pms_datetime')->textInput() ?>

    <?= $form->field($model, 'pms_status')->textInput() ?>

    <?= $form->field($model, 'pms_remarks')->textInput() ?>

    <?= $form->field($model, 'contact_person')->textInput() ?>

    <?= $form->field($model, 'contact_person_no')->textInput() ?>

    <?= $form->field($model, 'location_code')->textInput() ?>

    <?= $form->field($model, 'org_master_code')->textInput() ?>

    <?= $form->field($model, 'location_detail')->textInput() ?>

    <?= $form->field($model, 'pms_performance')->textInput() ?>

    <?= $form->field($model, 'lat_long')->textInput() ?>

    <?= $form->field($model, 'device_id')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($model, 'other1')->textInput() ?>

    <?= $form->field($model, 'other2')->textInput() ?>

    <?= $form->field($model, 'location_name')->textInput() ?>

    <?= $form->field($model, 'approval_status')->textInput() ?>

    <?= $form->field($model, 'approval_remarks')->textInput() ?>

    <?= $form->field($model, 'update_status')->textInput() ?>

    <?= $form->field($model, 'pms_at')->textInput() ?>

    <?= $form->field($model, 'entry_type')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
