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
        ['attribute' => 'stock_opening_code', 'enableSorting' => false],
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
        }],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->general->getforeignkey($model->userCode, 'name');
        }],
        ['attribute' => 'product_code', 'enableSorting' => false, 'value' => 'productCode.field_value'],
        ['attribute' => 'sr_no', 'enableSorting' => false],
        ['attribute' => 'qty', 'enableSorting' => false],
        ['attribute' => 'grep_no', 'enableSorting' => false],
        ['attribute' => 'type', 'enableSorting' => false,  'value' => function($model) {
                return isset(Yii::$app->dropdown->getRecords('type')['data'][$model->type]) ? Yii::$app->dropdown->getRecords('type')['data'][$model->type] : 'N/A';
            }],
        ['attribute' => 'opening_date', 'enableSorting' => false ,'value' => function($model) {
                return Yii::$app->controls->view_date($model->opening_date);
            }],
        // ['attribute' => 'remarks', 'enableSorting' => false],
        ['attribute' => 'status', 'enableSorting' => false ,'value' => function($model) {
            return ($model->status == 1 ? 'Process': ($model->status == 2 ? 'Success': ($model->status==3 ?'Error': 'New')));
        }],
        ['attribute' => 'status_datetime', 'enableSorting' => false ,'value' => function($model) {
            return Yii::$app->controls->view_date($model->status_datetime);
        }],
        ['attribute' => 'stock_remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'material-dispatch-detail',
        'attributes' => $attribute,
        'active_column' => false,
        // 'actions' => [
            // 'view_list' => function ($url, $model) {
            //     $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0'];
            //     return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-branch-sale/view', 'id' => $model->branch_sale_code], $options);
            // },
            // 'edit' => function ($url, $model) {
            //     $class = !empty($model->invoice_no) ? 'disabled' : '';
            //     $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 '.$class ];//. $class
            //     return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/inventory/tbl-branch-sale/update', 'id' => $model->branch_sale_code], $options);
            // },
                // ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>
