<?php

use app\modules\complaint\models\TblComplaintTransaction;
use app\modules\usermanagement\components\GhostHtml;

?>
<?php

$attribute = [
        ['attribute' => 'product_code', 'enableSorting' => false,
        'value' => function ($model) {
            return Yii::$app->general->getforeignkey($model->productName, 'field_value');
        },
    ],
        ['attribute' => 'old_sr_no', 'enableSorting' => false],
        ['attribute' => 'old_pass', 'value' => function ($model) {
            return empty($model->old_pass) ? Yii::$app->general->getforeignkey($model->compDetailCode, 'old_pass') : $model->old_pass;
        }, 'enableSorting' => false],
        ['attribute' => 'old_grep_no', 'enableSorting' => false],
        ['attribute' => 'new_sr_no', 'enableSorting' => false],
        ['attribute' => 'new_pass', 'value' => function ($model) {
            return empty($model->new_pass) ? Yii::$app->general->getforeignkey($model->compDetailCode, 'new_pass') : $model->new_pass;
        }, 'enableSorting' => false],
        ['attribute' => 'new_grep_no', 'enableSorting' => false],
        ['attribute' => 'invoice_no', 'enableSorting' => false],
        ['attribute' => 'invoice_date', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->controls->view_date($model->invoice_date);
        }],
];
$array = [];
$array['id'] = 'transaction-grid';
$array['attributes'] = $attribute;
$array['active_column'] = false;
$array['actions'] = [
    'edit_transaction' => function ($url, $model) {
        $title = 'Edit';
        $txn_icon_class = !empty($model->invoice_no) ? 'disabled text-muted' : '';
        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'edit_transaction' . $txn_icon_class, 'data-complaint_transaction_code' => $model->complaint_transaction_code];
        return GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/complaint/tbl-complaint/get-transaction-record', 'id' => $model->complaint_transaction_code], $options);
    },
    'delete_transaction' => function ($url, $model) {
        $tbl_complaint_transaction = new TblComplaintTransaction();
        $disabled = $tbl_complaint_transaction->checkSpareDetails($model->user_code, $model->product_code, $model->old_sr_no);
        $title = 'Delete';
        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_txn ml15 btn ' . $disabled, 'data-complaint_transaction_code' => $model->complaint_transaction_code];
        return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/complaint/tbl-complaint/delete-transaction-record', 'id' => $model->complaint_transaction_code], $options);
    },
];

$grid_option = $array;
Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
?>
