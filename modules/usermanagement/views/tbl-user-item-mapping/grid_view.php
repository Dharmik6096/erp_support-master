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
/* @var $searchModel app\modules\usermanagement\models\TblUserItemMappingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!-- <div class="block-title"><h2></h2></div> -->

    <?php
    $attribute = [
        ['attribute' => 'role_name', 'enableSorting' => false],
        ['attribute' => 'product_count', 'label'=> 'Total Items', 'value' => function($model) {
            return $model->countFromRole;
        }, 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'usermanagement-item-mapping-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/usermanagement/tbl-user-item-mapping/view', 'id' => $model->role_name], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
