<?php

use yii\helpers\Url;

$this->title = Yii::t('app', 'Create Dispatch VLCC');
$this->params['backUrl'] = Url::to(['/inventory/tbl-dispatch-vlcc/index']);
?>
<div class="tbl-complaint-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'detail_model' => $detail_model, 'detail_data' => $detail_data, 'type' => 'create'
    ])
    ?>

</div>
