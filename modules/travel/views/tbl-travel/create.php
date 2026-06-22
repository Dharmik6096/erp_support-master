<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\TblTravel */

$this->title = Yii::t('app', 'Create Tbl Travel');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Travels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-travel-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
