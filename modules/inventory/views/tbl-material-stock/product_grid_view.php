<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Installation List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'material_stock_code', 'enableSorting' => false],
        ['attribute' => 'product_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            }],
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
        ['attribute' => 'type', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->dropdown->getRecords('type')['data'][$model->type];
            }],
        ['attribute' => 'dispatch_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->dispatch_date);
            }],
        ['attribute' => 'sr_no', 'enableSorting' => false],
        ['attribute' => 'invoice_no', 'enableSorting' => false],
        ['attribute' => 'grep_no', 'enableSorting' => false],
        ['attribute' => 'qty', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'material-product-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0'];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-material-stock/view', 'id' => $model->material_stock_code], $options);
            },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>
