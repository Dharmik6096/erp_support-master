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
        ['attribute' => 'master_code', 'enableSorting' => false],
        ['attribute' => 'master_type', 'value' => function($model) {
        $data = Yii::$app->general->getDependKey();
                return !empty($data[$model->master_type]) ? $data[$model->master_type]['disp_value'] : $model->master_type;
            }, 'enableSorting' => false],
        ['attribute' => 'field_value', 'enableSorting' => false],
        ['attribute' => 'parent_id', 'enableSorting' => false, 'value' => function($model) {
                return isset($model->parent_id) ? Yii::$app->general->getforeignkey($model->parentMaster, 'field_value') : ' N/A';
            }],
        ['attribute' => 'item_code', 'enableSorting' => false],
        [
            'attribute' => 'is_serial_no', 'filter' => false,
            'value' => function($model) {
                return ($model->is_serial_no == 1) ? 'Yes' : 'No';
            },
        ],
    ];
    $grid_option = [
        'id' => 'master-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
