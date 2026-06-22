<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */
$this->title = Yii::t('app', 'Update Employee');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-master/index']);

//$this->title = Yii::t('app', 'Update Tbl Employee Master: ' . $model->employee_code, [
//            'nameAttribute' => '' . $model->employee_code,
//        ]);
//$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Employee Masters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->employee_code, 'url' => ['view', 'id' => $model->employee_code]];
//$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-employee-master-update">

    

    <?=
    $this->render('_form', [
        'model' => $model, 'userHirarchyLevel' => $userHirarchyLevel, 'userHirarchyModel' => $userHirarchyModel, 'type' => 'edit'
    ])
    ?>

</div>
