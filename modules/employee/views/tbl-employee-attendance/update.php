<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeAttendance */

$this->title = Yii::t('app', 'Update Tbl Employee Attendance: ' . $model->employee_attendance_code, [
    'nameAttribute' => '' . $model->employee_attendance_code,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Employee Attendances'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->employee_attendance_code, 'url' => ['view', 'id' => $model->employee_attendance_code]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-employee-attendance-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
