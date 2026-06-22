<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Create Employee Attendance');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-attendance/index']);
?>




<div class="tbl-employee-master-create">



    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ])
    ?>

</div>
