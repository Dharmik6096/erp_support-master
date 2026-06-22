<?php

?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Product Details</h2></div>
    <?php
    $attribute = [
            ['attribute' => 'dispatch_detail_vlcc_code_temp', 'enableSorting' => false],
            ['attribute' => 'machine_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            }],
            ['attribute' => 'machine_sr_no', 'value' => function ($model) {
                return strtoupper($model->machine_sr_no);
            }, 'enableSorting' => false],
            ['attribute' => 'image', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getAttachment($model->tableSchema->name, $model->dispatch_detail_vlcc_code_temp, TRUE);
            }],
            ['attribute' => 'remarks', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                return $model->remarks;
            }],
    ];
    $grid_option = [
        'id' => 'product-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
    ?>



</div>