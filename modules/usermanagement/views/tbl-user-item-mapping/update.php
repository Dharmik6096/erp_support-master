<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Complaint Log');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint-log/index']);
?>
<div class="tbl-complaint-update">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'update'
    ])
    ?>

</div>
