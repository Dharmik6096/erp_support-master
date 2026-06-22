<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintDetail */

$this->title = Yii::t('app', 'Create Tbl Complaint Detail');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Complaint Details'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-complaint-detail-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
