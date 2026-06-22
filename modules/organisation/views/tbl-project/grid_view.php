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
            ['attribute' => 'project_code', 'enableSorting' => false],
            ['attribute' => 'project_name', 'enableSorting' => false],
            ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
    ];
    $grid_option = [
        'id' => 'project-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'edit' => function ($url, $model) {
                $class = '';
                $options = ['title' => Yii::t('app', 'Edit'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-project/update', 'id' => $model->project_code], $options);
            },
            'locations' => function ($url, $model) {
                $options = ['target' => '_blank', 'title' => Yii::t('app', 'locations'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Locations', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="gi gi-google_maps"></i>', ['/organisation/tbl-project/location-map', 'id' => $model->project_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
