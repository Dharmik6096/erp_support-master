<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Create Material Dispatch');

if ($flag == 'party') {
    $this->title = Yii::t('app', 'Create Material Dispatch Party Wise');
}

$this->params['backUrl'] = Url::to(['/inventory/tbl-material-dispatch/index']);
?>

<div class="tbl-employee-master-create">
    <?=
    $this->render('_form', [
        'model' => $model,
        'type' => 'create',
        'trModel' => $trModel,
        'flag' => $flag
    ])
    ?>

</div>
