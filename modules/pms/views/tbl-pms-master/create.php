<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\TblPmsMaster */

$this->title = Yii::t('app', 'Create Tbl Pms Master');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Pms Masters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-pms-master-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
