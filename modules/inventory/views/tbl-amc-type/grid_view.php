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
            ['attribute' => 'amc_type_code', 'enableSorting' => false],
            ['attribute' => 'project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
            }],
            ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
            ['attribute' => 'amc_type', 'enableSorting' => false, 'value' => function($model) {
                //  return Yii::$app->general->getGeneralMasterName($model->amc_type);
                return Yii::$app->general->getforeignkey($model->amcType, 'field_value');
            }],
            ['attribute' => 'location_detail', 'enableSorting' => false],
            ['attribute' => 'amc_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->amc_datetime);
            }],
            ['attribute' => 'invoice_no', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'amc-type-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) use($searchModel) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-amc-type/view', 'id' => $model->amc_type_code, 'sr_no' => $searchModel->sr_no], $options);
            },
            'update' => true,
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
