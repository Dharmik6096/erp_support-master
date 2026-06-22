<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Dispatch Detail VLCC</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'dispatch_detail_vlcc_code', 'enableSorting' => false],
        ['attribute' => 'machine_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->machineType, 'field_value');
            }], ['attribute' => 'machine_sr_no', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'dispatch-vlcc-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
    ?>

</div>