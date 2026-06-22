<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Edit Trip Request');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/index']);
?>
<div class="tbl-complaint-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'detail_model' => $detail_model,
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider, 'type' => 'edit',
        'partyModel' => $partyModel, 'subord_model' => $subord_model
    ])
    ?>

</div>