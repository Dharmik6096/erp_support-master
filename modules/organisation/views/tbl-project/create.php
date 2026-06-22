<?php

use yii\helpers\Html;
use yii\helpers\Url;



/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
$this->title = Yii::t('app', 'Create project');
$this->params['backUrl'] = Url::to(['/organisation/tbl-project/index']);

?>
<div class="tbl-project-create">

  

    <?= $this->render('_form', [
        'model' => $model,'type' => 'create'
    ]) ?>

</div>
