<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Expense Detail</h2></div> 
    <?php
    $attribute = [
        ['attribute' => 'expense_detail_code', 'enableSorting' => false],
        ['attribute' => 'expense_type', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->expenseType, 'field_value');
            },
        ],
        ['attribute' => 'expense_sub_type', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->subExpenseType, 'field_value');
            },
        ],
        ['attribute' => 'value1', 'enableSorting' => false],
        ['attribute' => 'value2', 'enableSorting' => false],
        ['attribute' => 'value3', 'enableSorting' => false],
        ['attribute' => 'amount', 'enableSorting' => false],
        ['attribute' => 'texable_amount', 'enableSorting' => false],
        ['attribute' => 'discount', 'enableSorting' => false],
        ['attribute' => 'net_payable', 'enableSorting' => false],
//        [
//            'class' => 'kartik\grid\EditableColumn',
//            'attribute' => 'approved_amount',
//            'editableOptions' =>
//            [
//                'inputType' => kartik\editable\Editable::INPUT_TEXT,
//                'formOptions' => ['action' => ['tbl-expense-master/approved-detail']],
//            ],
//            'readonly' => function($model, $key, $index, $widget) {
//        return ((Yii::$app->general->getmultiforeignkey($model->expenseMasterCode, ['leaveStatus'], 'field_value')) == 'Pending' ? FALSE : TRUE);
//    },
//        ],
//        [
//            'class' => 'kartik\grid\EditableColumn',
//            'attribute' => 'approved_remarks',
//            'editableOptions' =>
//            [
//                'formOptions' => ['action' => ['tbl-expense-master/approved-detail']],
//            ],
//            'readonly' => function($model, $key, $index, $widget) {
//        return ((Yii::$app->general->getmultiforeignkey($model->expenseMasterCode, ['leaveStatus'], 'field_value')) == 'Pending' ? FALSE : TRUE);
//    },
//        ],
        ['attribute' => 'approved_amount', 'enableSorting' => false],
        ['attribute' => 'approved_remarks', 'enableSorting' => false],
        ['attribute' => 'remarks', 'enableSorting' => false],
        ['attribute' => 'narration', 'enableSorting' => false],
        ['attribute' => 'attachment', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getAttachment($model->tableSchema->name, $model->expense_detail_code, TRUE);
            }],
    ];
    $grid_option = [
        'id' => 'service-type',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
    ?>

</div>