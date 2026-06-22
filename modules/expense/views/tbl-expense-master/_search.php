<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocationsSearch */
/* @var $form yii\widgets\ActiveForm */
$request = Yii::$app->request->queryParams;
$model->f_from_date = !empty($model->f_from_date) ? $model->f_from_date : date('d-m-Y');
$model->f_to_date = !empty($model->f_to_date) ? $model->f_to_date : date('d-m-Y');
$org_master_code = !empty($request['org_master_code']) ? $request['org_master_code'] : '';
?>


<?php
$form = ActiveForm::begin([
            'method' => 'get',
        ]);
?>
<div class="col-sm-12 padding-left-0 padding-right-0">
    <?php echo Html::hiddenInput('org_master_code', $org_master_code, ['id' => 'org_master_code']); ?>
    <div class="col-sm-3">
        <?= Yii::$app->controls->date($model, $form, 'f_from_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_from_date'); ?>
    </div>
    <div class="col-sm-3">
        <?= Yii::$app->controls->date($model, $form, 'f_to_date', 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, 'f_to_date'); ?>
    </div>
    <?= Yii::$app->dropdown->depend_dropdown('expense_user', $model, $form, 'org_master_code,tblexpensemastersearch-f_from_date,tblexpensemastersearch-f_to_date', 'form-group col-md-3', false, 'user_code', 'org_master_code'); ?>
    <?= Yii::$app->dropdown->generalMaster('leave_status', $model, $form, 'status', 'fa fa-exclamation-circle fa-1halfx text-muted', 'col-md-3', false, '', 'master_code', ['Half Approved']); ?>
    <?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search mt20 ml15']) ?>
</div>

<?php ActiveForm::end(); ?>

