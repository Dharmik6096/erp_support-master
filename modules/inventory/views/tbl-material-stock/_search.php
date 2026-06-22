<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocationsSearch */
/* @var $form yii\widgets\ActiveForm */
?>



<?php
$form = ActiveForm::begin([
            'action' => $action,
            'method' => 'get',
        ]);
?>
<?=
$form->field($model, 'product_code', ['options' => ['class' => 'col-md-3'],
    'template' => '<div class="detail-icon"><i class="fa fa-cog fa-1halfx text-muted"></i></div>{input}{error}{hint}'
])->textInput(['placeholder' => $model->getAttributeLabel('product_code'), 'class' => 'form-control floating-label required'])
?>
<?php // Yii::$app->dropdown->generalMaster('machine_type', $model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'product_code', 'master_code', [''], FALSE, [''], [''], 'item_code'); ?>
<?php // Yii::$app->dropdown->generalMaster('spare_type', $model, $form, 'spare_type', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'spare_type', 'master_code', [''], FALSE, [''], [''], 'item_code', TRUE, 'parent_id', TRUE, 'parentMaster', 'field_value'); ?>
<?=
$form->field($model, 'sr_no', ['options' => ['class' => 'col-md-3'],
    'template' => '<div class="detail-icon"><i class="fa fa-ellipsis-v fa-1halfx text-muted"></i></div>{input}{error}{hint}'
])->textInput(['placeholder' => $model->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
?>
<div class="col-md-3">
    <?= Yii::$app->dropdown->dropdownStatic('type', $model, $form, '', false, false) ?> 
</div>
<?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search text-left mt20 ml15']) ?>

<?php ActiveForm::end(); ?>

