<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\trip\models\TblTripRequest */

$this->title = $model->trip_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Trip Requests'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-trip-request-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->trip_code], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->trip_code], [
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
            'trip_code',
            'user_code',
            'status',
            'device_id',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'lat_long',
            'from_date',
            'to_date',
            'remarks',
            'purpose',
            'status_remarks',
            'travelling_mode',
            'advance_amount',
        ],
    ]) ?>

</div>
