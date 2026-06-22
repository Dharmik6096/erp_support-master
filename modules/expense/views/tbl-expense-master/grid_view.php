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
    <div class="block-title"><h2>Expense List</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'expense_master_code', 'enableSorting' => false],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
        ['attribute' => 'expense_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->expense_datetime);
            }],
        ['attribute' => 'status', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value');
            }],
    ];
    $grid_option = [
        'id' => 'expense-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/expense/tbl-expense-master/view', 'id' => $model->expense_master_code], $options);
            },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>
