<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\expense\models\TblExpenseQuery */

$this->title = $model->expense_query_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Expense Queries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-expense-query-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->expense_query_code], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->expense_query_code], [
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
            'expense_query_code',
            'expense_master_code',
            'status',
            'remarks',
            'narration',
            'lat_long',
            'device_id',
            'created_at',
            'created_by',
        ],
    ]) ?>

</div>
