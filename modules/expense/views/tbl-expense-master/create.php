<?php

use yii\helpers\Url;
use yii\web\View;

$this->title = Yii::t('app', 'Create Expense');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/index']);
?>
<div id="maincontent">
    <?=
    $this->render('_form', ['model' => $model, 'detailModel' => $detailModel, 'type' => 'create', 'ref_type' => $ref_type, 'ref_code' => $ref_code, 'allow_other' => $allow_other])
    ?>
</div>
<div id="gridcontent" class=" mt15 hide_search_filter trip_detail_grid hide_kv-panel-before">
    <?=
    $this->render('_list_grid', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'actions' => true
    ]);
    ?>
</div>
<?php
$script = "
Dropzone.autoDiscover = false;
removeDisable();
function removeDisable(){
    var code = $('#tblexpensemaster-expense_master_code').val();
    if(code != '') {
        $('.class_disable').addClass('disabled_div');
    } else {
        $('.class_disable').removeClass('disabled_div');
    }
}
function reloadGrid(){
   var url = '" . Url::to(['/expense/tbl-expense-master/list-grid']) . "'+ '?' + $('#expense-detail-form').serialize();
            $.ajax({
                type: 'get',
                url: url,
                beforeSend:function(data) {
                 $('#loadercontent').show();
                 $('#pageloader').show();
                },
                success: function(data) {
                   $('#gridcontent').html(data);
                    $('#loadercontent').hide();
                   $('#pageloader').hide();
                },
            });            
}    
var setSubType = '';
$(document).ready(function(){
 $('.val1_date').hide();
    $(document).on('click','.edit-record',function(e){
    setSubType = '';
    var id= $(this).attr('data-val');
    var name = $(this).attr('data-name');
         editExpDetail(id);
    });
    $(document).on('click','.delete-detail-record',function(e){
    var id= $(this).attr('data-val');
    var name = $(this).attr('data-name');
         deleteExpDetail(id);
    });
    function editExpDetail(expense_detail_code){
        if(expense_detail_code != ''){         
        $.ajax({
                type: 'post',
                url: '" . Url::to(['/expense/tbl-expense-master/update-detail']) . "',
                data: {'expense_detail_code' : expense_detail_code},
                beforeSend:function(data) {
                $('#loadercontent').show();
                $('#pageloader').show();
                },
              success: function(data) {
                    if(data.status == 'success'){
                    $('#tblexpensedetail-expense_detail_code').val(data.expense_detail_data.expense_detail_code);
                        $('#tblexpensedetail-expense_type').val(data.expense_detail_data.expense_type);
                        $('#tblexpensedetail-expense_type').trigger('change');
                        var exp_type =  $('#tblexpensedetail-expense_type option:selected').text();
                        if(exp_type == 'Boarding'){            
                        $('#tblexpensedetail-from_date').val(data.expense_detail_data.value1);
                        $('#tblexpensedetail-to_date').val(data.expense_detail_data.value2);
                        $('#tblexpensedetail-from_date').trigger('focus');
                        $('#tblexpensedetail-to_date').trigger('focus');
                        }
                        $('#tblexpensedetail-value1').val(data.expense_detail_data.value1);
                        $('#tblexpensedetail-value2').val(data.expense_detail_data.value2);
                        $('#tblexpensedetail-value3').val(data.expense_detail_data.value3);
                        $('#tblexpensedetail-value4').val(data.expense_detail_data.value4);
                        $('#tblexpensedetail-expense_date').val(data.expense_detail_data.expense_date);
                        $('#tblexpensedetail-amount').val(data.expense_detail_data.amount);
                        $('#tblexpensedetail-in_time').val(data.in_time);
                        $('#tblexpensedetail-out_time').val(data.out_time);
                        $('#tblexpensedetail-cgst_amount').val(data.expense_detail_data.cgst_amount);
                        $('#tblexpensedetail-igst_amount').val(data.expense_detail_data.igst_amount);
                        $('#tblexpensedetail-sgst_amount').val(data.expense_detail_data.sgst_amount);
                        $('#tblexpensedetail-taxable_amount').val(data.expense_detail_data.taxable_amount);
                        $('#tblexpensedetail-cgst_amount').trigger('focus');
                        $('#tblexpensedetail-igst_amount').trigger('focus');
                        $('#tblexpensedetail-sgst_amount').trigger('focus');
                        $('#tblexpensedetail-taxable_amount').trigger('focus');
                        $('#tblexpensedetail-amount').trigger('focus');
                        $('#tblexpensedetail-value1').trigger('focus');
                        $('#tblexpensedetail-value2').trigger('focus');
                        $('#tblexpensedetail-value3').trigger('focus');
                        $('#tblexpensedetail-value4').trigger('focus');
                        $('#tblexpensedetail-expense_date').trigger('focus');
                        $('#tblexpensedetail-in_time').trigger('focus');
                        $('#tblexpensedetail-out_time').trigger('focus');
                        $('input').trigger('blur');
                        setSubType = data.expense_detail_data.expense_sub_type;
                        $('#tblexpensedetail-expense_sub_type').trigger('change');
                        $('#submit_expense_detail').text('Update');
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
    }
    
function deleteExpDetail(expense_detail_code){
        if(expense_detail_code != ''){         
        $.ajax({
                type: 'post',
                url: '" . Url::to(['/expense/tbl-expense-master/delete-detail']) . "',
                data: {'expense_detail_code' : expense_detail_code},
                beforeSend:function(data) {
                $('#loadercontent').show();
                $('#pageloader').show();
                },
                success: function(data) {
                    if(data.status == 'success'){
                        $(this).parent('tr').remove();
                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>');
                    }
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                    reloadGrid();
                    $(window).scrollTop(0);  
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        }
    }   
});
 $(document).on('change','#tblexpensedetail-expense_type', function() {   
       $('#tblexpensedetail-value1').val('');
       $('#tblexpensedetail-value2').val('');
       $('#tblexpensedetail-value3').val('');
       $('#tblexpensedetail-value4').val('');
       $('#tblexpensedetail-amount').val('');
       $('#tblexpensedetail-from_date').val('');
       $('#tblexpensedetail-to_date').val('');
       $('#tblexpensedetail-expense_date').val('');
       $('#tblexpensedetail-in_time').val('');
       $('#tblexpensedetail-out_time').val('');
       $('#tblexpensedetail-cgst_amount').val('');
       $('#tblexpensedetail-sgst_amount').val('');
       $('#tblexpensedetail-igst_amount').val('');
       $('#tblexpensedetail-taxable_amount').val('');
        changeLabel();
  });
   $(document).on('change','#tblexpensedetail-expense_sub_type', function() {   
       var exp_sub_type =  $('#tblexpensedetail-expense_sub_type option:selected').text();
       if(exp_sub_type != 'Select Sub Type'){
//       $('#tblexpensedetail-value1').val('');
//       $('#tblexpensedetail-value2').val('');
//       $('#tblexpensedetail-value3').val('');
         if(exp_sub_type =='Flight')
                {
                     $('.val1_hide').hide();
                     $('.val2_hide').hide();
                     $('.val3_hide').hide();
                }else{
                changeLabel();
                }
        }
  });
 function changeLabel(){
        var exp_type =  $('#tblexpensedetail-expense_type option:selected').text();
        if(exp_type != 'Select Type'){
                $('.val1_hide').hide();
                $('.val2_hide').hide();
                $('.val3_hide').hide();
                $('.val4_hide').hide();
                $('.date_hide').hide();
                $('.val1_date').hide();
            if(exp_type =='Boarding'){
            $('.field-tblexpensedetail-value1 .floating-label').text('In Date');
            $('.field-tblexpensedetail-value2 .floating-label').text('Out Date');
            $('.field-tblexpensedetail-value3 .floating-label').text('Name');
            $('.field-tblexpensedetail-value4 .floating-label').text('No.');
                $('.val3_hide').show();
                $('.val4_hide').show();
                $('.val1_date').show();
            }else if(exp_type =='Logging'){
            $('.field-tblexpensedetail-value1 .floating-label').text('Place');
                $('.date_hide').show();
                $('.val1_hide').show();
            }else if(exp_type =='Other'){
                $('.field-tblexpensedetail-value1 .floating-label').text('Type');
                $('.val1_hide').show();
                $('.date_hide').show();
            }else if(exp_type =='Travell'){
                $('.field-tblexpensedetail-value1 .floating-label').text('From Place');
                $('.field-tblexpensedetail-value2 .floating-label').text('To Place');
                $('.field-tblexpensedetail-value3 .floating-label').text('Total Km');
                $('.val1_hide').show();
                $('.val2_hide').show();
                $('.val3_hide').show();
                $('.val4_hide').show();
                $('.date_hide').show();
            }
        }else{
                $('.val1_hide').show();
                $('.val2_hide').show();
                $('.val3_hide').show();
                $('.val4_hide').show();
                $('.date_hide').show();
                $('.val1_date').hide();
        }   
        $(document).on('change','#tblexpensedetail-expense_sub_type', function() {
        $( document ).ajaxSuccess(function( event, request, settings ) {
            $('#tblexpensedetail-expense_sub_type').val(setSubType);
            if($('#tblexpensedetail-expense_sub_type').val() == null) {
                $('#tblexpensedetail-expense_sub_type').val('');
            }
            $('#tblexpensedetail-expense_sub_type').trigger('select2:select');
        });
    });
  }
    $(document).on('change','#tblexpensedetail-cgst_amount', function() {   
        $('#tblexpensedetail-amount').val('');
        setAmount();
    });
    $(document).on('change','#tblexpensedetail-igst_amount', function() {   
        $('#tblexpensedetail-amount').val('');
        setAmount();
    });
    $(document).on('change','#tblexpensedetail-sgst_amount', function() {   
        $('#tblexpensedetail-amount').val('');
        setAmount();
    });
    $(document).on('change','#tblexpensedetail-taxable_amount', function() {   
        $('#tblexpensedetail-amount').val('');
        setAmount();
    });
    function setAmount(){
        var amount = 0;
        var igst = parseFloat($('#tblexpensedetail-igst_amount').val());
        var cgst = parseFloat($('#tblexpensedetail-cgst_amount').val());
        var cgst = parseFloat($('#tblexpensedetail-cgst_amount').val());
        var sgst = parseFloat($('#tblexpensedetail-sgst_amount').val());
        var taxamnt = parseFloat($('#tblexpensedetail-taxable_amount').val());
  
        if(igst == '' || isNaN(igst)){
            igst = 0;
        }
        if(cgst == '' || isNaN(cgst)){
            cgst = 0;
        }
        if(sgst == '' || isNaN(sgst)){
            sgst = 0;
        }
        if(taxamnt == '' || isNaN(taxamnt)){
            taxamnt = 0;
        }
     

        amount = igst + cgst + sgst + taxamnt;
        $('#tblexpensedetail-amount').val(amount.toFixed(2));
        $('#tblexpensedetail-amount').trigger('focus');
    }
  ";
$this->registerJs($script, View::POS_END, 'panel-before-hide');
?>