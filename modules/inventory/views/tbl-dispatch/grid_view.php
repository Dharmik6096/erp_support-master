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
            ['attribute' => 'dispatch_code', 'enableSorting' => false],
            ['attribute' => 'project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
            }],
            ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
//        ['attribute' => 'location_code', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
//            }],
        ['attribute' => 'location_detail', 'enableSorting' => false],
            ['attribute' => 'dispatch_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->dispatch_datetime);
            }],
            ['attribute' => 'invoice_no', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'sales-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) use($searchModel) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-dispatch/view', 'id' => $model->dispatch_code, 'sr_no' => $searchModel->sr_no, 'product_code' => $searchModel->master_types], $options);
            },
            'update' => true,
//                       'edit' => function ($url, $model) {
//                $class = Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') == 'Approved' ? '' : ' disabled ';
//                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class];
//                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/installation/tbl-dispatch-vlcc/update', 'id' => $model->dispatch_vlcc_code], $options);
//            },
//                      'update_all' => function ($url, $model) {
//                $options = ['title' => Yii::t('app', 'Update All'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update All', 'class' => 'btn margin0_10 pd0 '];
//                return GhostHtml::a('<i class="fa fa-edit"></i>', ['/complaint/tbl-complaint/update-all', 'id' => $model->complaint_code], $options);
//            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
