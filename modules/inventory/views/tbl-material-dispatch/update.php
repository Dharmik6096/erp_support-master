<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\TblMaterialDispatch */

$this->title = Yii::t('app', 'Update Tbl Material Dispatch: ' . $model->material_dispatch_code, [
    'nameAttribute' => '' . $model->material_dispatch_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Material Dispatches'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->material_dispatch_code, 'url' => ['view', 'id' => $model->material_dispatch_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-material-dispatch-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
