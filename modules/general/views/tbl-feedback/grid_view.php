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
        ['attribute' => 'feedback_code', 'enableSorting' => false],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
        ['attribute' => 'master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
            }],
        ['attribute' => 'feedback_detail', 'enableSorting' => false],
        ['attribute' => 'review', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'feedback-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
