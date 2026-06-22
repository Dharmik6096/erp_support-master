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
<div class="hide_search_filter">
    <div class="block-title"><h2><?= Yii::t('app', 'User Expense Summary') ?></h2></div>

    <?php
    $attribute = [
        ['attribute' => 'user_name', 'enableSorting' => false],
        ['attribute' => 'branch', 'enableSorting' => false],
        ['attribute' => 'total_complaint', 'enableSorting' => false],
        ['attribute' => 'total_installation', 'enableSorting' => false],
        ['attribute' => 'total_trip', 'enableSorting' => false],
        ['attribute' => 'other', 'enableSorting' => false],
        ['attribute' => 'total_advance', 'enableSorting' => false],
        ['attribute' => 'expense_amount', 'enableSorting' => false],
        ['attribute' => 'total_reviewed', 'enableSorting' => false],
        ['attribute' => 'total_approved', 'enableSorting' => false],
        ['attribute' => 'total_rejected', 'enableSorting' => false],
        ['attribute' => 'pending_amount', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'expense-detail-summary',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
