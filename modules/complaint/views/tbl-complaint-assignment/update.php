<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintAssignment */

$this->title = Yii::t('app', 'Update Tbl Complaint Assignment: ' . $model->complaint_assignmnet_code, [
    'nameAttribute' => '' . $model->complaint_assignmnet_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Complaint Assignments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->complaint_assignmnet_code, 'url' => ['view', 'id' => $model->complaint_assignmnet_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-complaint-assignment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
