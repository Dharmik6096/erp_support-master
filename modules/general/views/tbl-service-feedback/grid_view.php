<?php

use yii\helpers\Html;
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
            ['label' => 'Code', 'attribute' => 'module_code', 'enableSorting' => false],
            ['label' => 'Project Name', 'attribute' => 'module_code', 'value' => function ($model) {
                return Yii::$app->general->getmultiforeignkey($model->moduleCode, ['projectCode'], 'project_name');
            }, 'visible' => true, 'filter' => false, 'enableSorting' => false],
            ['attribute' => 'question', 'enableSorting' => false],
            ['attribute' => 'answer', 'enableSorting' => false],
            ['attribute' => 'remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'feedback-detail',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
