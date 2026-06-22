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
        ['attribute' => 'org_master_code', 'enableSorting' => false],
        ['attribute' => 'organisation_name', 'enableSorting' => false],
        ['attribute' => 'org_master_type', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value'));
            }],
        ['attribute' => 'nearest_branch', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->nearestBranchCode, 'organisation_name');
            }],
        ['attribute' => 'location_code', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'organization-detail',
        'url' => 'delete',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view' => function ($url, $model) {
                $class = '';
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/organisation/tbl-organisation-master/view', 'id' => $model->org_master_code], $options);
            },
                    'edit' => function ($url, $model) {
                $class = '';
                $options = ['title' => Yii::t('app', 'Edit'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/organisation/tbl-organisation-master/update', 'id' => $model->org_master_code], $options);
            },
                    'delete-transaction' => function ($url, $model) {
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Delete', 'class' => 'btn margin0_10 pd0 delete-record', 'data-val' => $model->org_master_code, 'data-name' => $model->organisation_name];
                return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/organisation/tbl-organisation-master/delete', 'id' => $model->org_master_code], $options);
            },
                    'project-group-map' => function ($url, $model) {
                $class = strtolower(Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value')) == 'company' ? '' : 'disabled';
                $options = ['title' => Yii::t('app', 'Project Group'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Project Group', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-cubes"></i>', ['/organisation/tbl-organisation-master/project-group-mapping', 'id' => $model->org_master_code], $options);
            },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

        </div>
