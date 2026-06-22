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
            ['attribute' => 'dispatch_vlcc_code_temp', 'enableSorting' => false],
            ['attribute' => 'vlcc_code', 'enableSorting' => false],
            ['attribute' => 'vlcc_name', 'enableSorting' => false],
            ['attribute' => 'bmc_code', 'enableSorting' => false],
            ['attribute' => 'project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
            }],
            ['attribute' => 'org_master_code', 'label' => Yii::t('app', 'Organisation Name'), 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') != 'N/A' ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') : $model->org_master_code;
            }],
            ['attribute' => 'location_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
            ['attribute' => 'state_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->stateCode, 'state_name');
            }],
            ['attribute' => 'district_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->districtCode, 'district_name');
            }],
            ['attribute' => 'dispatch_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->dispatch_datetime);
            }],
            ['attribute' => 'contact_person', 'enableSorting' => false],
            ['attribute' => 'contact_person_no', 'enableSorting' => false],
            ['attribute' => 'status', 'enableSorting' => false, 'value' => function($model) {
                return $model->status == 1 ? 'Approved' : ($model->status == 2 ? 'Rejected' : 'Created');
            }],
    ];
    $grid_option = [
        'id' => 'dispatch-vlcc-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/inventory/tbl-dispatch-vlcc-temp/view', 'id' => $model->dispatch_vlcc_code_temp], $options);
            },
            'edit' => function ($url, $model) {
                $class = '';
                $class = $model->status == 1 || $model->status == 2 ? ' disabled ' : '';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/inventory/tbl-dispatch-vlcc-temp/update', 'id' => $model->dispatch_vlcc_code_temp], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
