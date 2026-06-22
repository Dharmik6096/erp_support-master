
<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */

$this->title = Yii::t('app', 'Update Employee Leave Detail');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-leave-detail/index']);
?>
<div class="tbl-project-update">

    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>
