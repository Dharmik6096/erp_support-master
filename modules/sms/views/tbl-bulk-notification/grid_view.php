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
    <?php
    $attribute = [
        ['attribute' => 'bulk_notification_id', 'enableSorting' => false],
        ['attribute' => 'app_type', 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->apiMaster, 'api_name');
            }, 'vAlign' => 'middle'],
        'user_type',
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
        ['attribute' => 'department_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->departmentCode, 'field_value');
            }],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
        [
            'attribute' => 'wef_date',
            'filterType' => GridView::FILTER_DATE,
            'filterWidgetOptions' => [
                'pluginOptions' => ['format' => 'dd-mm-yyyy',
                    'autoclose' => true]
            ],
            'value' => function($model) {
                return Yii::$app->controls->view_date($model->wef_date);
            }],
        [
            'attribute' => 'status',
//            'filter' => Yii::$app->dropdown->dropdownfilterStatic('data_status', $searchModel, 'status'),
            'value' => function($model) {
                return isset(Yii::$app->dropdown->getRecords('data_status')['data'][$model->status]) ? Yii::$app->dropdown->getRecords('data_status')['data'][$model->status] : '';
            }],
        'campaign_name',
        'title',
        'message',
    ];
    $grid_option = [
        'id' => 'bulk-notification-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view' => TRUE,
            'edit' => function ($url, $model) {
                $class = $model->status == 0 ? '' : 'disabled';
                $options = ['title' => Yii::t('app', 'Edit'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/sms/tbl-bulk-notification/update', 'id' => $model->bulk_notification_id], $options);
            },
            'delete' => ['option' => 'bulk_notification_id,bulk_notification_id,tbl-bulk-notification/delete,disableDelete()'],
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
