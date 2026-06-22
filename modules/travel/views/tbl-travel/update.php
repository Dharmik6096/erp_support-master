<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\TblTravel */

$this->title = Yii::t('app', 'Update Tbl Travel: ' . $model->travel_code, [
    'nameAttribute' => '' . $model->travel_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Travels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->travel_code, 'url' => ['view', 'id' => $model->travel_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-travel-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
