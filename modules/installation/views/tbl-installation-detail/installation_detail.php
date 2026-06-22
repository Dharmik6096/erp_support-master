<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Product Details</h2></div>
    <?php
    $attribute = [
            ['attribute' => 'inst_detail_code', 'enableSorting' => false],
            ['attribute' => 'product_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            }],
            ['attribute' => 'sr_no', 'value' => function ($model) {
                return strtoupper($model->sr_no);
            }, 'enableSorting' => false],
            ['attribute' => 'warranty_period', 'enableSorting' => false, 'value' => function($model) {
                // return Yii::$app->general->getWarranty($model->product_code, $model->sr_no, Yii::$app->general->getforeignkey($model->installationCode, 'installation_datetime'));
                $data = $model->getInstallationWarranty($model->product_code, $model->sr_no,date('Y-m-d'));
                return isset($data['days']) ? $data['days']:'0 Days';
            }],
            ['attribute' => 'warranty_end_date', 'enableSorting' => false, 'value' => function($model) {
                return $model->getWarrantyTill();
            }],
            ['attribute' => 'attachment', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getAttachment($model->tableSchema->name, $model->inst_detail_code, TRUE);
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