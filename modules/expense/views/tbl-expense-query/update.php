<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\expense\models\TblExpenseQuery */

$this->title = Yii::t('app', 'Update Tbl Expense Query: ' . $model->expense_query_code, [
    'nameAttribute' => '' . $model->expense_query_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Expense Queries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->expense_query_code, 'url' => ['view', 'id' => $model->expense_query_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-expense-query-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
