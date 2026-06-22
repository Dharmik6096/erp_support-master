<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\webservice\models\TblAppActivation */

$this->title = Yii::t('app', 'Update Tbl App Activation: ' . $model->activation_id, [
    'nameAttribute' => '' . $model->activation_id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl App Activations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->activation_id, 'url' => ['view', 'id' => $model->activation_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-app-activation-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
