<?php

use app\modules\usermanagement\components\GhostHtml;
?>
<!--<div class=""><h4><?= Yii::t('app', 'Trip Transaction Details') ?></h4></div>-->
<?php
$attribute = [
        ['attribute' => 'meeting_date', 'value' => function($model) {
            return Yii::$app->controls->view_date($model->meeting_date);
        }, 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'time', 'value' => function($model) {
            return Yii::$app->controls->view_date($model->meeting_date, 'php:H:i');
        }, 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'to_time', 'value' => function($model) {
            return Yii::$app->controls->view_date($model->meeting_to_date, 'php:H:i');
        }, 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'location_detail', 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'purpose', 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'attachment', 'format' => 'raw', 'value' => function($model) {
            return Yii::$app->general->getAttachment($model->tableSchema->name, $model->trip_transaction_code, TRUE, false, NULL, TRUE);
        }, 'enableSorting' => false, 'filter' => false],
];
$array = [];
$array['id'] = 'trip-transaction-grid';
$array['attributes'] = $attribute;
$array['active_column'] = false;
if ($actions) {
    $array['actions'] = [
        'edit_trip_transaction' => function ($url, $model) {
            $allow_edit = Yii::$app->general->getforeignkey($model->tripDetailCode, 'is_visited');
            $class = ' allow_txn ';
            $class .= $allow_edit == 1 ? '' : ' disabled_div';
            $title = 'Edit'; //Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'edit_trip_transaction ' . $class, 'data-trip_transaction_code' => $model->trip_transaction_code, 'disabled' => ''];
            return GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/trip/tbl-trip-request/get-trip-transaction-record', 'trip_transaction_code' => $model->trip_transaction_code], $options);
        },
        'view_trip_transaction' => function ($url, $model) {
            $title = 'View';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'view_trip_txn ml15 ', 'data-trip_transaction_code' => $model->trip_transaction_code, 'disabled' => ''];
            return GhostHtml::a_alert('<i class="fa fa-eye"></i>', ['/trip/tbl-trip-request/view-trip-transaction-record', 'trip_transaction_code' => $model->trip_transaction_code], $options);
        },
        'delete_trip_transaction' => function ($url, $model) {
            $allow_edit = Yii::$app->general->getforeignkey($model->tripDetailCode, 'is_visited');
            $class = ' allow_txn ';
            $class .= $allow_edit == 1 ? '' : ' disabled_div';
            $title = 'Delete'; //Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_trip_txn ml15 ' . $class, 'data-trip_transaction_code' => $model->trip_transaction_code, 'disabled' => ''];
            return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/trip/tbl-trip-request/delete-trip-transaction-record', 'trip_transaction_code' => $model->trip_transaction_code], $options);
        },
    ];
}
$grid_option = $array;
Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
?>
