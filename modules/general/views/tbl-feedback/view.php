<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Feedback</h2></div> 
    <?php
    $attribute = [
        ['attribute' => 'feedback_code', 'enableSorting' => false],
        ['attribute' => 'user_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            },
        ],
        ['attribute' => 'master_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
            },
        ],
        ['attribute' => 'feedback_detail', 'enableSorting' => false],
        ['attribute' => 'review', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'feedback',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($fdataProvider, $fsearchModel, $grid_option);
    ?>

</div>



