<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Create Material Stock Opening');
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-dispatch/index']);
?>

<div class="tbl-employee-master-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create',
        'trModel' => $trModel
    ])
    ?>

</div>
