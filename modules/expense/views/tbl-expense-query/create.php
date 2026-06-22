<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\expense\models\TblExpenseQuery */

$this->title = Yii::t('app', 'Create Tbl Expense Query');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Expense Queries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-expense-query-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
