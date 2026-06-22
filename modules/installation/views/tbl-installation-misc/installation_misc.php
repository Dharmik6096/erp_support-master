<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Other Details</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'inst_misc_code', 'enableSorting' => false],
        ['attribute' => 'master_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
            },
        ],
        ['attribute' => 'misc_detail', 'enableSorting' => false, 'value' => function($model) {
                return isset($model->misc_detail) ? Yii::$app->dropdown->getRecords('misc_detail')['data'][$model->misc_detail] : 'N/A';
            },],
        ['attribute' => 'remarks', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                return $model->remarks;
            }],
    ];

    $grid_option = [
        'id' => 'other-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($mdataProvider, $msearchModel, $grid_option);
    ?>
</div>

