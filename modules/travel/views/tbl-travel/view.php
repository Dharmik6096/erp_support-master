<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\TblTravel */

$this->title = $model->travel_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Travels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-travel-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->travel_code], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->travel_code], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'travel_code',
            'start_datetime',
            'device_id',
            'job_id',
            'job_type',
            'vehicle_type',
            'user_code',
            'start_lat_long',
            'end_lat_long',
            'end_datettime',
            'remarks',
        ],
    ]) ?>

</div>
