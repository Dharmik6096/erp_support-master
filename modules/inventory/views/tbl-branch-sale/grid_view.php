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
            ['attribute' => 'branch_sale_code', 'enableSorting' => false],
            ['attribute' => 'from_org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->fromOrgMasterCode, 'organisation_name');
            }],
            ['attribute' => 'from_user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->fromUserCode, 'name');
            }],
            ['attribute' => 'to_org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->toOrgMasterCode, 'organisation_name');
            }],
            ['attribute' => 'to_user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->toUserCode, 'name');
            }],
            ['attribute' => 'invoice_no', 'enableSorting' => false],
            ['attribute' => 'sale_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->sale_date);
            }],
            ['attribute' => 'location_detail', 'enableSorting' => false],
            ['attribute' => 'remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'material-dispatch-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0'];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-branch-sale/view', 'id' => $model->branch_sale_code], $options);
            },
            'edit' => function ($url, $model) {
                $class = !empty($model->invoice_no) ? 'disabled' : '';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class]; //. $class
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/inventory/tbl-branch-sale/update', 'id' => $model->branch_sale_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
