<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\expense\models\TblExpenseQuery */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tbl-expense-query-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'expense_query_code')->textInput() ?>

    <?= $form->field($model, 'expense_master_code')->textInput() ?>

    <?= $form->field($model, 'status')->textInput() ?>

    <?= $form->field($model, 'remarks')->textInput() ?>

    <?= $form->field($model, 'narration')->textInput() ?>

    <?= $form->field($model, 'lat_long')->textInput() ?>

    <?= $form->field($model, 'device_id')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
