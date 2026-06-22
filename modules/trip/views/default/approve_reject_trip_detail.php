<?php

use kartik\detail\DetailView;
use yii\helpers\Url;
use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
use yii\helpers\ArrayHelper;
use yii\widgets\ListView;
use yii\widgets\ActiveForm;

$this->title = Yii::t('app', 'Trip Request');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/index']);
?>
<div class="tbl-employee-master-index">
    <?php
    $status = Yii::$app->general->getGeneralMasterName($model->status);
    $loginUser = Yii::$app->session->get('UserCode');
    $allowEdit = strtolower($status) == 'created' && $user_code == $model->approval_authority ? true : false;
    $tripDetailData = $dataProvider->getModels();
    $statusRecords = ArrayHelper::map($tripDetailData, 'trip_detail_code', 'status');
    $uniqueStatusRecord = array_values(array_unique($statusRecords));
    if ($allowEdit && count($uniqueStatusRecord) <= 1) {
        $iconClass = 'glyphicon-check';
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => Yii::t('app', 'Trip Status'), 'data-trip_code' => $model->trip_code, 'data-user_code' => $user_code, 'class' => 'approve-trip ap btn btn-fab btn-raised btn-danger add myButton approve_reject_remove'];
        echo Html::a('<i class="glyphicon ' . $iconClass . '"></i>', null, $options);
    } else if (strtolower($status) == 'approved' && $loginUser == $model->user_code) {
        $iconClass = 'glyphicon-remove-circle';
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => Yii::t('app', 'Trip Status'), 'data-trip_code' => $model->trip_code, 'data-user_code' => $user_code, 'class' => 'approve-trip ap btn btn-fab btn-raised btn-danger add myButton approve_reject_remove'];
        echo Html::a('<i class="glyphicon ' . $iconClass . '"></i>', null, $options);
    }
    ?>
</div>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1> <?= $this->title ?></h1>
        </div>
        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                    [
                    'columns' => [
                            ['attribute' => 'trip_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('trip_no') . '"><i class="gi fa fa-tags fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('trip_no') . '</span><br/>' . $model->trip_no . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'trip_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('trip_code') . '"><i class="gi fa fa-tags fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('trip_code') . '</span><br/>' . $model->trip_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'user_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'from_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('from_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_date') . '</span><br/>' . Yii::$app->controls->view_date($model->from_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'to_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('to_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_date') . '</span><br/>' . Yii::$app->controls->view_date($model->to_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'advance_amount',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('advance_amount') . '"><i class="fa fa-inr fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('advance_amount') . '</span><br/>' . $model->advance_amount . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'purpose',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('purpose') . '"><i class="glyphicon glyphicon-question-sign fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('purpose') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->purpose) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'region_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('region_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('region_code') . '</span><br/>' . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'travelling_mode',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('travelling_mode') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('travelling_mode') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'status',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class="glyphicon glyphicon-info-sign fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->status) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'approval_authority',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('approval_authority') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_authority') . '</span><br/>' . Yii::$app->general->getforeignkey($model->approvalAuthorityCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:62%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'status_remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status_remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status_remarks') . '</span><br/>' . $model->status_remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['label' => 'status_remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . Yii::t('app', 'Sub Ordinates') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . Yii::t('app', 'Sub Ordinates') . '</span><br/>' . $model->getSubOrdinates() . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ]
        ])
        ?>
    </div>
</div>
<!--<div class="block shadow-z-1 paddingview hide_search_filter hide_kv-panel-before kartik-grid-view-form-fields">-->
<!--<div class="block-title"><h2>Trip Detail</h2></div>--> 

<?=
//ListView::widget([
//    'dataProvider' => $dataProvider,
//    'itemView' => 'trip_detail_view_grid_card',
//    'summary' => '',
//    'options' => [
//        'tag' => 'div',
//        'class' => 'list-wrapper',
//        'id' => 'list-wrapper',
//    ],
//]);
ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => function ($model, $key, $index, $widget) use ($allowEdit, $user_code) {
        return $this->render('trip_detail_view_grid_card', [
                    'model' => $model,
                    'actions' => false,
                    'allowEdit' => $allowEdit,
                    'user_code' => $user_code]);

        // or just do some echo
        // return $model->title . ' posted by ' . $model->author;
    },
    'summary' => ''
]);
//$this->render('trip_detail_view_grid', [
//    'searchModel' => $searchModel,
//    'dataProvider' => $dataProvider,
//    'actions' => false,
//    'allowEdit' => $allowEdit,
//    'user_code' => $user_code
//]);
?>
<!--</div>-->
<div id="TripApprove"></div>
<div id="ViewTripTransactionDetails"></div>
<?php
$script = " $(document).ready(function(){
        $('#sidebar').remove();
        $('.toggle_menu').remove();
        $('.detail-icon').remove();
        $('#jquery_back_btn').css('visibility', 'hidden');
        $('#main-container').css('margin-left','0px');
        $('#main-container').css('margin-right','0px');
        $('.btn.btn-fab.add').css('top','20px');
        $('.navbar-fixed-top').css('left','0px');
        $(document).on('click','.approve-trip',function(e){
            e.preventDefault();
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_code= $(this).attr('data-trip_code');
            var user_code= $(this).attr('data-user_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/default/approve-trip']) . "',
                data:{'trip_code':trip_code, 'user_code':user_code},
                success: function(data) {     
                    $('#TripApprove').html(data);
                    $('#TripApproveModal').modal('toggle');    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
        

        $(document).on('click','.view_trip_txn',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_transaction_code= $(this).attr('data-trip_transaction_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['view-trip-transaction-record']) . "',
                data:{'trip_transaction_code':trip_transaction_code},
                success: function(data) {
                    $('#ViewTripTransactionDetails').html(data);
                    $('#ViewTripTransactionDetailsModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
    });
    
$('.add_trip_detail_txn_grid').on('click',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_detail_code= $(this).attr('data-trip_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/default/trip-detail-view']) . "',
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
    e.preventDefault();
    $('#pageloader').show();
    $('#loadercontent').show();
    var trip_detail_code= $(this).attr('data-trip_detail_code');
    var approvedBy= $(this).attr('data-user_code');
    var statusId = 'tbltripdetail-'+trip_detail_code+'-status_remarks';
    var status_remarks = $('#'+statusId).val();
    if(status_remarks == '') {
        var msg = '" . Yii::t('app', 'Status Remarks is required') . "';
        bootbox.alert(\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-times-circle aria-hidden=\\\"true\\\"'></i></div><div class='col-sm-10 padding-left-0'>\"+msg+\"</div></div>\");
    } else {
        $.ajax({
            type: 'post',
            url: '" . Url::to(['/trip/default/reject-trip-detail']) . "',
            data:{'trip_detail_code':trip_detail_code, 'status_remarks': status_remarks, 'approvedBy': approvedBy},
            success: function(data) {     
                if (data.status == 'success'){
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.message+'</div></div>');
                    $('#span_approve_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_'+trip_detail_code).prop('disabled', true);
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
    e.preventDefault();
    $('#pageloader').show();
    $('#loadercontent').show();
    var trip_detail_code= $(this).attr('data-trip_detail_code');
    var approvedBy= $(this).attr('data-user_code');
    var statusId = 'tbltripdetail-'+trip_detail_code+'-status_remarks';
    var status_remarks = $('#'+statusId).val();
    if(status_remarks == '') {
        var msg = '" . Yii::t('app', 'Status Remarks is required') . "';
        bootbox.alert(\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-times-circle aria-hidden=\\\"true\\\"'></i></div><div class='col-sm-10 padding-left-0'>\"+msg+\"</div></div>\");
    } else {
        $.ajax({
            type: 'post',
            url: '" . Url::to(['/trip/default/approve-trip-detail']) . "',
            data:{'trip_detail_code':trip_detail_code, 'status_remarks': status_remarks, 'approvedBy': approvedBy},
            success: function(data) {     
                if (data.status == 'success'){
                    bootbox.alert('<div class=\"row\"><div class=\"col-sm-2\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.message+'</div></div>');
                    $('#span_approve_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_'+trip_detail_code).addClass('disabled_div');
                    $('.approve_reject_'+trip_detail_code).prop('disabled', true);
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
$this->registerJs($script, View::POS_END, 'trip-approve-popup');
?>