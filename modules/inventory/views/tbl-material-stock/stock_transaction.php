<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Transfer Stock');
$action = Url::to(['transffer-stock']);
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-stock/index']);
?>
<div class="block shadow-z-1 paddingview search-filters">

    <?=
    $this->render('stock_trans_detail', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
        'txnModel' => $txnModel,
        'model' => $model
    ])
    ?>
</div>






