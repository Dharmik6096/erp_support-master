<?php

use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;

$allowChange = empty($tripReqMdel->data_lock) ? true : false;
$script = "";
?>
<div class="block-title"><h2>Trip Detail</h2></div> 
<?php
$attribute = [
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'filter' => false, 'value' => function($model) {
            return $model->getPartyName();
        }],
        ['attribute' => 'from_date', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->controls->view_date($model->from_date);
        }, 'filter' => false],
        ['attribute' => 'to_date', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->controls->view_date($model->to_date);
        }, 'filter' => false],
        ['attribute' => 'purpose', 'enableSorting' => false, 'filter' => false],
        ['attribute' => 'region_code', 'enableSorting' => false, 'value' => function($model) {
            $regionName = Yii::$app->general->getGeneralMasterName($model->region_code);
            return !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
        }],
        ['attribute' => 'travelling_mode', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->general->getGeneralMasterName($model->travelling_mode);
        }],
        ['attribute' => 'priority', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->general->getforeignkey($model->priorityType, 'field_value');
        }, 'filter' => false],
        ['attribute' => 'substitute', 'enableSorting' => false, 'value' => function($model) {
            return Yii::$app->general->getforeignkey($model->user, 'name');
        }, 'filter' => false],
        ['attribute' => 'is_visited', 'enableSorting' => false, 'value' => function($model) {
            return $model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No');
        }, 'filter' => false],
        ['attribute' => 'remarks', 'enableSorting' => false, 'visible' => FALSE],
];
$array = [];
$array['id'] = 'trip-detail-grid';
$array['attributes'] = $attribute;
$array['active_column'] = false;
if ($actions) {
    $array['actions'] = [
        'edit_trip_detail' => function ($url, $model) use($allowChange) {
            $class = ' btn margin0_10 pd0 ';
            $title = 'Edit';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'edit_trip_detail', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
            return $allowChange ? GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/trip/tbl-trip-request/get-trip-detail-record', 'trip_detail_code' => $model->trip_detail_code], $options) : '';
        },
        'add_trip_detail_txn' => function ($url, $model) {
            $class = ' btn margin0_10 pd0 ';
            $disable = ($model->from_date > date('Y-m-d')) ? 'disabled_div' : '';
            $title = 'MOM';
            $status = Yii::$app->general->getmultiforeignkey($model->tripCode, ['statusCode'], 'field_value');
            $detailStatus = Yii::$app->general->getforeignkey($model->statusCode, 'field_value');
            if (strtolower($status) == 'approved' || strtolower($detailStatus) == 'approved') {
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'add_trip_detail_txns ml15 ' . $disable, 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                return GhostHtml::a('<i class="fa fa-users"></i>', ['/trip/tbl-trip-request/trip-detail-transaction', 'trip_code' => $model->trip_code, 'org_master_code' => $model->org_master_code], $options);
            } else {
                return '';
            }
        },
        'delete_trip_detail' => function ($url, $model) use($allowChange) {
            $class = ' btn margin0_10 pd0 ';
            $disable = (Yii::$app->general->getmultiforeignkey($model->tripCode, ['statusCode'], 'field_value')) == 'Created' ? '' : 'disabled_div';
            $title = 'Delete';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_trip_detail ml15 ' . $disable, 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
            return $allowChange ? GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/trip/tbl-trip-request/delete-trip-detail-record', 'trip_detail_code' => $model->trip_detail_code], $options) : '';
        },
    ];
} else {
    $array['actions'] = [
        'trip_detail_txn_view' => function ($url, $model) {
            $class = ' btn margin0_10 pd0 ';
            $title = 'MOM';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'add_trip_detail_txn ml15', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
            return GhostHtml::a_alert('<i class="fa fa-users"></i>', ['/trip/tbl-trip-request/trip-detail-view', 'trip_detail_code' => $model->trip_detail_code], $options);
        },
    ];

    $script .= "
        $(document).on('click','.add_trip_detail_txn',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_detail_code= $(this).attr('data-trip_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/tbl-trip-request/trip-detail-view']) . "',
                data:{'trip_detail_code':trip_detail_code},
                success: function(data) {     
                    $('#TripRequestDetailTransactionView').html(data);
                    $('#TripRequestDetailTransactionViewModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });";
}
$grid_option = $array;
Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
?>

<?php
$this->registerJs($script, View::POS_END, 'edit-trip-detail-form');
?>