<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Material Stock Transaction</h2></div>
    <?php
    $attribute = [
//        ['attribute' => 'stock_transaction_code', 'enableSorting' => false],
//        ['attribute' => 'product_code', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
//            }],
//        ['attribute' => 'sr_no', 'enableSorting' => false],
//        ['attribute' => 'grep_no', 'enableSorting' => false],
        ['attribute' => 'old_qty', 'enableSorting' => false],
        ['attribute' => 'new_qty', 'enableSorting' => false],
        ['attribute' => 'qty', 'enableSorting' => false],
        ['attribute' => 'type', 'value' => function($model) {
                return Yii::$app->dropdown->getRecords('type')['data'][$model->type];
            }, 'enableSorting' => false],
        ['attribute' => 'from_user_code', 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }, 'filter' => false],
        ['attribute' => 'to_user_code', 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->toUserCode, 'name');
            }, 'filter' => false],
        ['attribute' => 'from_org_master_code', 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }, 'filter' => false],
        ['attribute' => 'to_org_master_code', 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->toOrgMasterCode, 'organisation_name');
            }, 'filter' => false],
        ['attribute' => 'transaction_type', 'enableSorting' => false],
        ['attribute' => 'transaction_date', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->transaction_date) ? date('d-m-Y', strtotime($model->transaction_date)) : $model->transaction_date;
            }],
        ['attribute' => 'remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'transaction-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
    ?>



</div>