<?php

use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$allowEdit = true;
?>
<div class="block shadow-z-1 paddingview hide_search_filter hide_kv-panel-before kartik-grid-view-form-fields">
    <div class="block-title"><h2>Trip Detail</h2></div> 
    <?php
    $form = ActiveForm::begin([
                'validateOnBlur' => true,
                'errorCssClass' => 'error',
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'help-block'],
                    'options' => ['class' => 'form-group col-md-12'],
                ],
    ]);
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
            ['attribute' => 'priority', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) use ($form, $allowEdit) {
                $dataLock = Yii::$app->general->getforeignkey($model->tripCode, 'data_lock');
                $status = Yii::$app->general->getGeneralMasterName($model->status);
                return ($allowEdit && ($status == '' || strtolower($status) == 'created') && (empty($dataLock) || $dataLock == 'N/A')) ? '<span class="trip_update" id="trip_priority_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->generalMaster('trip_priority', $model, $form, 'priority', '', '') . '</span>' : Yii::$app->general->getforeignkey($model->priorityType, 'field_value');
            }, 'filter' => false],
            ['attribute' => 'substitute', 'format' => 'raw', 'enableSorting' => false, 'value' => function($model) use ($form, $allowEdit) {
                $dataLock = Yii::$app->general->getforeignkey($model->tripCode, 'data_lock');
                $status = Yii::$app->general->getGeneralMasterName($model->status);
                return ($allowEdit && ($status == '' || strtolower($status) == 'created') && (empty($dataLock) || $dataLock == 'N/A')) ? '<span class="trip_update" id="trip_substitute_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">' . Yii::$app->dropdown->OrganizationUserWithoutRls($model, $form, '[' . $model->trip_detail_code . ']substitute', 'Select ' . $model->getAttributeLabel('substitute'), '', '', false, false, true) . '</span>' : Yii::$app->general->getforeignkey($model->user, 'name');
            }, 'filter' => false],
            ['attribute' => 'is_visited', 'enableSorting' => false, 'value' => function($model) {
                return $model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No');
            }, 'filter' => false],
            ['attribute' => 'remarks', 'enableSorting' => false, 'filter' => false],
            ['attribute' => 'status', 'enableSorting' => false, 'filter' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->statusCode, 'field_value');
            }],
            ['attribute' => 'status_remarks', 'format' => 'raw', 'value' => function($model) use ($form, $allowEdit, $allowApprove) {
                $dataLock = Yii::$app->general->getforeignkey($model->tripCode, 'data_lock');
                $status = Yii::$app->general->getGeneralMasterName($model->status);
                if ($allowEdit && ($status == '' || strtolower($status) == 'created')) {
                    $title = Yii::t('app', 'Approve');
                    $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'approve_trip_details ', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                    $reject_title = Yii::t('app', 'Reject');
                    $reject_options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $reject_title, 'class' => 'reject_trip_details ', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                    $dispFields = '<span class="approve_trip form_grid_input_with_icons" id="span_approve_' . $model->trip_detail_code . '" data-trip_detail_code="' . $model->trip_detail_code . '">';
                    if (empty($dataLock) || $dataLock == 'N/A') {
                        $dispFields .= Html::activeTextInput($model, 'status_remarks', ['class' => 'form-control', 'id' => 'tbltripdetail-' . $model->trip_detail_code . '-status_remarks']);
                    } else {
                        $dispFields .= $model->status_remarks;
                    }
                    if ($allowApprove) {
                        $dispFields .= '<div>' . GhostHtml::a_alert('<i class="fa fa-check" data-trip_detail_code="' . $model->trip_detail_code . '"></i>', ['/trip/tbl-trip-request/approve-trip-detail', 'trip_detail_code' => $model->trip_detail_code], $options) . GhostHtml::a_alert('<i class="fa fa-times" data-trip_detail_code="' . $model->trip_detail_code . '"></i>', ['/trip/tbl-trip-request/reject-trip-detail', 'trip_detail_code' => $model->trip_detail_code], $reject_options) . '</div>';
                    }
                    $dispFields .= '</span>';
                    return $dispFields;
                } else {
                    return $model->status_remarks;
                }
            }, 'enableSorting' => false, 'filter' => false],
    ];
    $array = [];
    $array['id'] = 'trip-detail-grid';
    $array['attributes'] = $attribute;
    $array['active_column'] = false;
    if ($actions) {
        $array['actions'] = [
            'edit_trip_detail' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $title = 'Edit';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'edit_trip_detail', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                return GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/trip/tbl-trip-request/get-trip-detail-record', 'trip_detail_code' => $model->trip_detail_code], $options);
            },
            'add_trip_detail_txn' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $title = 'MOM';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'add_trip_detail_txn_grid ml15', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                return GhostHtml::a_alert('<i class="fa fa-users"></i>', ['/trip/tbl-trip-request/trip-detail-transaction', 'trip_detail_code' => $model->trip_detail_code], $options);
            },
            'delete_trip_detail' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $title = 'Delete';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_trip_detail ml15', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/trip/tbl-trip-request/delete-trip-detail-record', 'trip_detail_code' => $model->trip_detail_code], $options);
            },
        ];
    } else {
        $array['actions'] = [
            'trip_detail_txn_view' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $title = 'MOM';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'add_trip_detail_txn_grid ml15', 'data-trip_detail_code' => $model->trip_detail_code, 'disabled' => ''];
                return GhostHtml::a_alert('<i class="fa fa-users"></i>', ['/trip/tbl-trip-request/trip-detail-view', 'trip_detail_code' => $model->trip_detail_code], $options);
            },
        ];
    }
    $grid_option = $array;
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
    <?php ActiveForm::end(); ?>
</div>

<div id="TripRequestDetailTransactionView"></div>
<?php
$script = "
//        $(document).on('click','.add_trip_detail_txn_grid',function(e){
        $('.add_trip_detail_txn_grid').on('click',function(e){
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
        });
        $(document).on('change','.trip_update select',function(e){
            var select_class = $(this).closest('span').attr('id');
            var priority = $(this).val();
            var trip_detail_code = $('#'+select_class).attr('data-trip_detail_code');
            updateTripDetail(trip_detail_code);
        });
        function updateTripDetail(trip_detail_code){
            var select_priority = $('#trip_priority_'+trip_detail_code+' select').val();
            var select_substitute = $('#trip_substitute_'+trip_detail_code+' select').val();
            $.ajax({
                type: 'post',
                url: '" . Url::to(['update-trip-detail-record']) . "',
                data:{'priority':select_priority,'substitute':select_substitute,'trip_detail_code':trip_detail_code},
                success: function(data) {
                    if(data.status == 'success'){
                        
                    }
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        }

$(document).on('click','.reject_trip_details',function(e){
    $('#pageloader').show();
    $('#loadercontent').show();
    var trip_detail_code= $(this).attr('data-trip_detail_code');
    var statusId = 'tbltripdetail-'+trip_detail_code+'-status_remarks';
    var status_remarks = $('#'+statusId).val();
    if(status_remarks == '') {
        var msg = '" . Yii::t('app', 'Status Remarks is required') . "';
        bootbox.alert(\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-times-circle aria-hidden=\\\"true\\\"'></i></div><div class='col-sm-10 padding-left-0'>\"+msg+\"</div></div>\");
    } else {
        $.ajax({
            type: 'post',
            url: '" . Url::to(['/trip/tbl-trip-request/reject-trip-detail']) . "',
            data:{'trip_detail_code':trip_detail_code, 'status_remarks': status_remarks},
            success: function(data) {     
                if (data.status == 'success'){
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.message+'</div></div>');
                    $('#span_approve_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_remove').remove();
                } else {
                    var errorMsg = '" . Yii::t('app', 'Trip Detail not Rejected') . "';
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+errorMsg+'</div></div>');
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    }
});


$(document).on('click','.approve_trip_details',function(e){
    $('#pageloader').show();
    $('#loadercontent').show();
    var trip_detail_code= $(this).attr('data-trip_detail_code');
    var statusId = 'tbltripdetail-'+trip_detail_code+'-status_remarks';
    var status_remarks = $('#'+statusId).val();
    if(status_remarks == '') {
        var msg = '" . Yii::t('app', 'Status Remarks is required') . "';
        bootbox.alert(\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-times-circle aria-hidden=\\\"true\\\"'></i></div><div class='col-sm-10 padding-left-0'>\"+msg+\"</div></div>\");
    } else {
        $.ajax({
            type: 'post',
            url: '" . Url::to(['/trip/tbl-trip-request/approve-trip-detail']) . "',
            data:{'trip_detail_code':trip_detail_code, 'status_remarks': status_remarks},
            success: function(data) {     
                if (data.status == 'success'){
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.message+'</div></div>');
                    $('#span_approve_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_remove').remove();
                } else {
                    var errorMsg = '" . Yii::t('app', 'Trip Detail not Approved') . "';
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+errorMsg+'</div></div>');
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    }
});
";
$this->registerJs($script, View::POS_END, 'update-trip-detail-form-priority-substitute');
?>