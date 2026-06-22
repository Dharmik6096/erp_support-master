<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\detail\DetailView;
use yii\widgets\ActiveForm;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;

$tripDetailTxnClass = $model->is_visited ? 'allow_txn' : 'allow_txn disabled_div';
$allowChangeVistedFlag = '';
$this->title = Yii::t('app', 'Trip Details');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/update', 'trip_code' => $model->trip_code]);
?>

<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview pb10">
        <div class="block-title mb0">
            <h1> <?= Yii::t('app', 'Organization') ?></h1>
        </div>
        <?php
        $form = ActiveForm::begin([
                    'options' => [
                        'id' => 'get_trip_details_organisation',
                        'field-class' => 'form-group col-sm-3'
                    ],
                    'validateOnBlur' => false,
                    'errorCssClass' => 'error',
        ]);
        ?>
        <div class="form clearfix pb10 trip_transaction_form panel-body pd0 word_break_td">
            <?php Yii::$app->dropdown->depend_dropdown('trip_detail_org', $model, $form, 'tbltripdetail-trip_code', 'form-group col-md-3', false, 'org_master_code', 'tbltripdetail-trip_code'); ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>


<div id="trip_detail_mom_form">
    <?=
    $this->render('trip_detail_mom', [
        'model' => $model,
        'transactionModel' => $transactionModel,
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'txnDetailModel' => $txnDetailModel,
        'participantModel' => $participantModel
    ]);
    ?>
</div>
<div id="ViewTripTransactionDetails"></div>
<?php
$script = "
    $(document).on('change','#tbltripdetail-org_master_code',function(e){
        $('#pageloader').show();
        $('#loadercontent').show();
        var organisation_code = $(this).val();
        var trip_code = $('#tbltripdetail-trip_code').val();
        if(organisation_code == '') {
            $('#trip_detail_mom_form').hide();
            $('#loadercontent').hide();
            $('#pageloader').hide();
        } else {
            var url = '" . Url::to(['trip-detail-transaction']) . "';
            url = url + '?trip_code=' + trip_code + '&org_master_code=' + organisation_code;
            window.open(url, '_top');
        }
    });
    $(document).on('click','#tbltripdetail-is_visited',function(e){
        if($(this).is(':checked')){
            $('.allow_txn').removeClass('disabled_div');
        } else {
            $('.allow_txn').addClass('disabled_div');
        }
    });
    var j = 1;
    $(document).on('click','#add_meeting_note',function(e){
        var err = '';
        var machine_note = $('#tbltriptransactiondetail-mom').val();
        if(machine_note == ''){
            err += 'Description can not be Blank.<br/>';
        }
        var responsibility = $('#tbltriptransactiondetail-responsibility').val();
        var action_taken_by = $('#tbltriptransactiondetail-action_taken_by').val();
        var action_taken_by_text = $('#tbltriptransactiondetail-action_taken_by option:selected').text();
//        console.log(action_taken_by);
//        console.log(action_taken_by_text);
        if(action_taken_by == '') {
            action_taken_by_text = '';
        }
//        if(responsibility == ''){
//            err += 'Responsibility can not be Blank.<br/>';
//        }
        if(err == ''){
            var row_len = $('table.meeting_notes_table tr').length;
            var tr_class = 'meeting_note_'+j;
            j++;
            var append_data = '<tr class='+tr_class+'>';
            append_data += '<td>'+machine_note+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+tr_class+'][mom]\' value=\''+machine_note+'\'></td>';
            append_data += '<td>'+responsibility+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+tr_class+'][responsibility]\' value=\''+responsibility+'\'></td>';
            append_data += '<td>'+action_taken_by_text+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+tr_class+'][action_taken_by]\' value=\''+action_taken_by+'\'></td>';
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_meeting_note btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_meeting_notes').append(append_data);
            $('#tbltriptransactiondetail-mom').val('');
            $('#tbltriptransactiondetail-responsibility').val('');
            $('#tbltriptransactiondetail-action_taken_by').val('');
            $('#tbltriptransactiondetail-action_taken_by').trigger('change');
            $('#tbltriptransactiondetail-action_taken_by').trigger('select2:select');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }

    });
    $(document).on('click', '.remove_meeting_note', function () {
        $(this).closest('tr').remove();
    });
    
    $(document).on('click','.edit_trip_transaction',function(e){
        $('#pageloader').show();
        $('#loadercontent').show();
        $('.append_meeting_notes').empty();
        var trip_transaction_code= $(this).attr('data-trip_transaction_code');
        $.ajax({
            type: 'post',
            url: '" . Url::to(['get-trip-transaction-record']) . "',
            data:{'trip_transaction_code':trip_transaction_code},
            success: function(data) {
                if(data.status == 'success'){
                    $('#tbltriptransaction-location_detail').val(data.trip_transaction_data.location_detail);
                    $('#tbltriptransaction-contact_person').val(data.trip_transaction_data.contact_person);
                    $('#tbltriptransaction-designation_code').val(data.trip_transaction_data.designation_code);
                    $('#tbltriptransaction-purpose').val(data.trip_transaction_data.purpose);
                    $('#tbltriptransaction-mobile_no').val(data.trip_transaction_data.mobile_no);
                    $('#tbltriptransaction-email').val(data.trip_transaction_data.email);
                    $('#tbltriptransaction-trip_transaction_code').val(data.trip_transaction_data.trip_transaction_code);
                    $('#tbltriptransaction-trip_detail_code').val(data.trip_transaction_data.trip_detail_code);
                    $('#tbltriptransaction-trip_code').val(data.trip_transaction_data.trip_code);
                    $('#tbltriptransaction-meeting_date').val(data.trip_transaction_data.meeting_date);
                    $('#tbltriptransaction-time').val(data.time);
                    $('#tbltriptransaction-to_time').val(data.to_time);
                    $('.trip_detail_form input').trigger('blur');
                    $('#submit_trip_transaction').text('Update Trip Trasaction');
                    var appendData = '';
                    $.each(data.trip_transaction_detail_data, function(key, val) {
                        var tr_class = 'meeting_note_'+val.trip_transaction_detail_code;
                        appendData += '<tr class='+tr_class+'>';
                        appendData += '<td>'+val.mom+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+val.trip_transaction_detail_code+'][mom]\' value='+val.mom+'></td>';
                        appendData += '<td>'+val.responsibility+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+val.trip_transaction_detail_code+'][responsibility]\' value='+val.responsibility+'></td>';
                        appendData += '<td>'+val.action_taken_by_text+'<input type=\'hidden\' name=\'tbltriptransactiondetail['+val.trip_transaction_detail_code+'][action_taken_by]\' value='+val.action_taken_by+'></td>';
                        appendData += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_meeting_note btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
                        appendData += '</tr>';
                    });
                    if(appendData != '') {
                        $('.append_meeting_notes').html('');
                        $('.append_meeting_notes').append(appendData);
                    }
                    
                    appendData = '';
                    $.each(data.trip_participant_data, function(key, val) {
                        var tr_class = 'trip_participant_data_'+val.trip_participants_code;
                        appendData += '<tr class='+tr_class+'>';
                        appendData += '<td>'+val.contact_person+'<input type=\'hidden\' name=\'tbltripparticipants['+val.trip_participants_code+'][contact_person]\' value='+val.contact_person+'><input type=\'hidden\' name=\'tbltripparticipants['+val.trip_participants_code+'][trip_participants_code]\' value='+val.trip_participants_code+'></td>';
                        appendData += '<td>'+val.designation+'<input type=\'hidden\' name=\'tbltripparticipants['+val.trip_participants_code+'][designation]\' value='+val.designation+'></td>';
                        appendData += '<td>'+val.mobile_no+'<input type=\'hidden\' name=\'tbltripparticipants['+val.trip_participants_code+'][mobile_no]\' value='+val.mobile_no+'></td>';
                        appendData += '<td>'+val.email+'<input type=\'hidden\' name=\'tbltripparticipants['+val.trip_participants_code+'][email]\' value='+val.email+'></td>';
                        appendData += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_meeting_note btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
                        appendData += '</tr>';
                    });
                    if(appendData != '') {
                        $('.append_participants').html('');
                        $('.append_participants').append(appendData);
                    }
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
                $('#mainDrop').empty();
//                $('.dz-remove').trigger('click');
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    });

    $(document).on('click','.delete_trip_txn',function(e){
        $('#pageloader').show();
        $('#loadercontent').show();
        $('tr').removeClass('delete_txn_row');
        var trip_transaction_code= $(this).attr('data-trip_transaction_code');
        $(this).closest('tr').addClass('delete_txn_row');
        $.ajax({
            type: 'get',
            url: '" . Url::to(['delete-trip-transaction-record']) . "',
            data:{'trip_transaction_code':trip_transaction_code},
            success: function(data) {
                if(data.status == 'success'){
                    $('tr.delete_txn_row').remove();
                    bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>');
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    });
    var i = 1;
    $(document).on('click','#add_participants',function(e){
        var contact_person= $('#tbltripparticipants-contact_person').val();
        var designation= $('#tbltripparticipants-designation').val();
        var mobile_no= $('#tbltripparticipants-mobile_no').val();
        var email= $('#tbltripparticipants-email').val();
        $.ajax({
            type: 'post',
            url: '" . Url::to(['validate-participant']) . "',
            data:{'contact_person':contact_person,'designation':designation,'mobile_no':mobile_no,'email':email},
            success: function(data) {
                if(data.status == 'error'){
                    $('.trip_participants_area div.help-block').remove();
                    var cnt=0;
                    $.each(data.errors, function(key, val) {
                        $('#'+key).after('<div class=\'help-block\'>'+val+'</div>');
                        $('#'+key).closest('.form-group').addClass('error');
                    });
                } else {
                    var row_len = $('table.participants_table tr').length;
                    var tr_class = 'participants_'+row_len;
                    var append_data = '<tr class='+tr_class+'>';
                    append_data += '<td>'+contact_person+'<input type=\'hidden\' name=\'tbltripparticipants[test_'+i+'][contact_person]\' value=\''+contact_person+'\'></td>';
                    append_data += '<td>'+designation+'<input type=\'hidden\' name=\'tbltripparticipants[test_'+i+'][designation]\' value=\''+designation+'\'></td>';
                    append_data += '<td>'+mobile_no+'<input type=\'hidden\' name=\'tbltripparticipants[test_'+i+'][mobile_no]\' value=\''+mobile_no+'\'></td>';
                    append_data += '<td>'+email+'<input type=\'hidden\' name=\'tbltripparticipants[test_'+i+'][email]\' value=\''+email+'\'></td>';
                    append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_participants btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
                    append_data += '</tr>';
                    $('.append_participants').append(append_data);
                    $('#tbltripparticipants-contact_person').val('');
                    $('#tbltripparticipants-designation').val('');
                    $('#tbltripparticipants-mobile_no').val('');
                    $('#tbltripparticipants-email').val('');
                    $('div.help-block').remove();
                    i = i + 1;
                }
            },    
            error: function(data) {
            }
        });
    });

    $(document).on('click', '.remove_participants', function () {
        $(this).closest('tr').remove();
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
    
    Dropzone.autoDiscover = false;
    $(document).on('click','.upload_file',function(e){
        $('#attachmentModal').modal('toggle');
    });

";
$this->registerJs($script, View::POS_END, 'edit-trip-detail-form-mom');
?>