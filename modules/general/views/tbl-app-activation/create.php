<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\webservice\models\TblAppActivation */

$this->title = Yii::t('app', 'Create Tbl App Activation');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl App Activations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-app-activation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
