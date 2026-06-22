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
            ['attribute' => 'material_dispatch_code', 'enableSorting' => false],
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
            ['attribute' => 'dispatch_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->dispatch_date);
            }],
            ['attribute' => 'location_detail', 'enableSorting' => false],
            ['attribute' => 'remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'material-dispatch-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) use($searchModel) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0'];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-material-dispatch/view', 'id' => $model->material_dispatch_code, 'sr_no' => $searchModel->sr_no], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
