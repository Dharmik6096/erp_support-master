<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Create Complaint');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/index']);
?>
<div class="tbl-complaint-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'detail_model' => $detail_model, 'detail_data' => $detail_data, 'type' => 'create'
    ])
    ?>

</div>
