<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2><?= Yii::t('app', 'Expense Details') ?></h2></div> 
            <?php
            $attribute = [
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
                ['attribute' => 'value1', 'value' => function ($model) {
                        if (Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Boarding') {
                            return date('d-m-Y H:i', strtotime($model->value1));
                        } else {
                            return $model->value1;
                        }
                    }, 'enableSorting' => false],
                ['attribute' => 'value2', 'value' => function ($model) {
                        if (Yii::$app->general->getforeignkey($model->expenseType, 'field_value') == 'Boarding') {
                            return date('d-m-Y H:i', strtotime($model->value2));
                        } else {
                            return $model->value2;
                        }
                    }, 'enableSorting' => false],
                ['attribute' => 'value3', 'enableSorting' => false],
                ['attribute' => 'value4', 'enableSorting' => false],
                ['attribute' => 'expense_date', 'label' => Yii::t('app', 'Date'), 'enableSorting' => false, 'value' => function($model) {
                        return Yii::$app->controls->view_date($model->expense_date);
                    }],
                ['attribute' => 'taxable_amount', 'enableSorting' => false],
                ['attribute' => 'cgst_amount', 'enableSorting' => false],
                ['attribute' => 'sgst_amount', 'enableSorting' => false],
                ['attribute' => 'igst_amount', 'enableSorting' => false],
                ['attribute' => 'amount', 'enableSorting' => false],
                ['attribute' => 'attachment', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) {
                        return Yii::$app->general->getAttachment($model->tableSchema->name, $model->expense_detail_code, TRUE, false, NULL, TRUE);
                    }],
            ];
            $grid_option = [
                'id' => 'expense-detail',
                'attributes' => $attribute,
                'active_column' => false,
                'actions' => [
                    'edit' => function ($url, $model) {
                        $disable = (Yii::$app->general->getmultiforeignkey($model->expenseMasterCode, ['leaveStatus'], 'field_value') == 'Approved') ? 'disabled_div' : '';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'edit-record ' . $disable, 'data-val' => $model->expense_detail_code, 'data-name' => $model->expense_detail_code, 'title' => Yii::t('app', 'Edit')];
                        return GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/expense/tbl-expense-master/update-expense-detail'], $options);
                    },
                    'delete-detail' => function ($url, $model) {
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Delete', 'class' => 'ml15 delete-detail-record', 'data-val' => $model->expense_detail_code, 'data-name' => $model->expense_detail_code, 'title' => Yii::t('app', 'Delete')];
                        return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/expense/tbl-expense-master/delete-detail'], $options);
                    },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>

