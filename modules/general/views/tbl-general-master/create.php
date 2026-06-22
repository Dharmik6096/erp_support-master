<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Create General Master');
$this->params['backUrl'] = Url::to(['/general/tbl-general-master/index']);
?>
<div class="tbl-complaint-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ])
    ?>

</div>
