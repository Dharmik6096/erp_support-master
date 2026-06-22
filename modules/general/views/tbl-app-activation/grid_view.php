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
        ['attribute' => 'name', 'enableSorting' => false, 'value' => function($model) {
                if ($model->type == 1) {
                    return Yii::$app->general->getforeignkey($model->userCode, 'name');
                } else {
                    return $model->vlc_name;
                }
            }],
        ['attribute' => 'mobile_no', 'enableSorting' => false],
        ['attribute' => 'code', 'enableSorting' => false],
        ['attribute' => 'activation_id', 'enableSorting' => false],
        ['attribute' => 'orignating_timestamp', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->orignating_timestamp);
            }],
    ];
    $grid_option = [
        'id' => 'activation-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'login' => function ($url, $model) {
                $block = FALSE;
                $title = 'Block Login';
                $icon = '<i class="fa fa-life-ring"></i>';
                $class = '';
                if ($model->is_block == 1) {
                    $block = TRUE;
                    $title = 'Un-block Login';
                    $icon = '<i class="fa fa-ban"></i>';
                    $class = '';
                }
                $options = ['title' => Yii::t('app', $title), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'btn margin0_10 pd0 block-unblock ' . $class, 'data-id' => $model->activation_id, 'data-val' => $title . ' of ' . $model->activation_id];
                return GhostHtml::a_alert($icon, ['/general/tbl-app-activation/block-unblock', 'id' => $model->activation_id], $options);
            },
                    'allow-re-login' => function ($url, $model) {
                $class = ($model->is_block == 1) ? 'disabled' : '';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Allow Re-Login', 'class' => 'update-activation btn margin0_10 pd0 ' . $class, 'data-id' => $model->activation_id, 'data-val' => $model->activation_id];
                return GhostHtml::a_alert('<i class="fa fa-refresh"></i>', ['/general/tbl-app-activation/update-activation', 'id' => $model->activation_id], $options);
            },
                    'in-active' => function ($url, $model) {
                $class = $model->is_block == 1 ? 'disabled' : ($model->type == 2 ? 'disabled' : '');
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'In Active User', 'class' => 'inactive-user btn margin0_10 pd0 ' . $class, 'data-id' => $model->activation_id, 'data-val' => $model->activation_id];
                return GhostHtml::a_alert('<i class="fa fa-ban"></i>', ['/general/tbl-app-activation/inactive-user', 'id' => $model->activation_id], $options);
            },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>
