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
/* @var $searchModel app\modules\complaint\models\TblComplaintLogSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Complaint List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'ticket_no', 'enableSorting' => false],
        ['attribute' => 'branch_code','value' => 'orgMasterCode.organisation_name', 'enableSorting' => false],
        ['attribute' => 'village_name', 'enableSorting' => false],
        ['attribute' => 'contact_no', 'enableSorting' => false],
        ['attribute' => 'product_code','value' => 'productCode.field_value','enableSorting' => false],
        ['attribute' => 'sr_no', 'enableSorting' => false],
        ['attribute' => 'problem_type','value' => 'complaintSubType.field_value', 'enableSorting' => false],
        ['attribute' => 'customer_remark', 'enableSorting' => false],
        ['attribute' => 'status',
            'value' => function($model) {
                return isset(Yii::$app->dropdown->getRecords('complaint_log_status')['data'][$model->status]) ? Yii::$app->dropdown->getRecords('complaint_log_status')['data'][$model->status] : '';
            },'enableSorting' => false],
        ['attribute' => 'remark', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'complaint-log-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint-log/view', 'id' => $model->id], $options);
            },
            'edit' => function ($url, $model) {
                $class ='';
                $class = Yii::$app->dropdown->getRecords('complaint_log_status')['data'][$model->status] == 'Complain Rejected' ? ' disabled' : '';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/complaint/tbl-complaint-log/update', 'id' => $model->id], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
