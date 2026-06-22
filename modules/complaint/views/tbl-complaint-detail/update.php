<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintDetail */

$this->title = Yii::t('app', 'Update Tbl Complaint Detail: ' . $model->complaint_detail_code, [
    'nameAttribute' => '' . $model->complaint_detail_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Complaint Details'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->complaint_detail_code, 'url' => ['view', 'id' => $model->complaint_detail_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-complaint-detail-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
