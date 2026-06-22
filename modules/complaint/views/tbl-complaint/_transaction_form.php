<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
use yii\web\View;
?>
<div class="modal modal-default fade overflow-auto" id="DetailTransactionViewModal" role="dialog">
    <div class="modal-dialog view_modal_popup">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" onclick="reloadPage()" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Replacement Detail') ?></h4>
            </div>
            <div class="modal-body pt0 pb0">
                <div class="paddingview">
                    <div class="row panel-body">
                        <div class="col-md-12 no-left-padding no-right-padding transaction_form">
                            <?php
                            $form = ActiveForm::begin([
                                        'options' => [
                                            'id' => 'save_transaction_form',
                                            'field-class' => 'form-group col-sm-3'
                                        ],
                                        'validateOnBlur' => false,
                                        'errorCssClass' => 'error',
                            ]);
                            ?>
                            <div class="form clearfix form_section pb10 ajax_popup_form height30-select">
                                <h4 class="pl5 form_section_header">Add/Edit Spare</h4>
                                <?= Html::activeHiddenInput($model, 'machine_code'); ?>
                                <?= Html::activeHiddenInput($model, 'user_code'); ?>
                                <?= Html::activeHiddenInput($model, 'complaint_detail_code'); ?>
                                <div class="col-sm-12 mt15 label-mb0 reset_inputs">
                                    <div class=" form-control-wrapper">
                                        <?php //Yii::$app->dropdown->depend_dropdown('general', $transactionModel, $form, 'tblcomplaintdetail-machine_code', 'form-control-wrapper form-group col-md-2', false, 'product_code', 'fa fa-cog fa-1halfx text-muted', FALSE, '', Yii::t('app', 'Select Spare')); ?>
                                        <?php echo Yii::$app->dropdown->getParentProduct($transactionModel, $form, 'tblcomplaintdetail-machine_code', 'product_code', FALSE, false, 'form-control-wrapper form-group col-md-2', '', Yii::t('app', 'Select Spare'), '', False); ?>
                                    </div>
                                    <?php
                                    echo $form->field($transactionModel, 'old_sr_no', ['options' => ['class' => 'col-md-2']])->textInput();
                                    echo $form->field($transactionModel, 'old_pass', ['options' => ['class' => 'col-md-2']])->textInput();
                                    echo $form->field($transactionModel, 'old_grep_no', ['options' => ['class' => 'col-md-2']])->textInput();
//                                    echo $form->field($transactionModel, 'new_sr_no', ['options' => ['class' => 'col-md-2']])->textInput();
                                    echo Yii::$app->dropdown->productNewSerialNo($transactionModel, $form, 'tblcomplainttransaction-product_code,tblcomplaintdetail-user_code', 'new_sr_no', false, false, 'form-control-wrapper form-group col-md-3', '', 'Select New Sr. No.', $transactionModel->new_sr_no, TRUE);
                                    echo $form->field($transactionModel, 'new_pass', ['options' => ['class' => 'col-md-2']])->textInput();
                                    //                                    echo $form->field($transactionModel, 'new_grep_no', ['options' => ['class' => 'col-md-2']])->textInput(['readonly' => TRUE]);
                                    //echo Yii::$app->dropdown->productNewGrepNo($transactionModel, $form, 'tblcomplainttransaction-product_code,tblcomplainttransaction-new_sr_no,tblcomplaintdetail-user_code', 'new_grep_no', false, false, 'form-control-wrapper form-group col-md-3', 'fa fa-check-square-o fa-1halfx text-muted', 'Select', $transactionModel->new_grep_no, true);
                                    echo $form->field($transactionModel, 'new_serial_no', ['options' => ['class' => 'col-md-2'],])->textInput(['id' => 'new_sr_no_input']);
                                    ?>
                                    <?= Html::activeHiddenInput($transactionModel, 'transaction_date'); ?>
                                    <?= Html::activeHiddenInput($transactionModel, 'complaint_transaction_code'); ?>
                                    <?= Html::activeHiddenInput($transactionModel, 'is_serial_no'); ?>
                                    <div class="col-md-2 mt6 label-mb0">
                                        <?= $form->field($transactionModel, 'invoice_no', ['options' => ['class' => 'form-group col-sm-10'], 'template' => '{label}<div class="check-box">{input}</div>{error}{hint}',])->checkbox(['label' => 'Under AMC ?']) ?>
                                    </div>
                                    <div class="col-md-2 mt20 invoicedate">
                                        <?= Yii::$app->controls->date($transactionModel, $form, 'invoice_date', '', false, false, false, false, false, false, $model->getAttributeLabel('invoice_date')); ?>
                                    </div>  
                                    <div class="col-md-3">
                                        <?php
                                        AjaxSubmitButton::begin([
                                            'label' => Yii::t('app', 'Add Detail'),
                                            'id' => 'submit_transaction',
                                            'ajaxOptions' => [
                                                'type' => 'POST',
                                                'url' => Url::to(['detail-transaction', 'id' => $model->complaint_detail_code]),
                                                'beforeSend' => new JsExpression("function(data){  
                                                        $('#loadercontent').show();
                                                        $('#pageloader').show();
                                                    }"),
                                                'success' => new JsExpression('function(data){  
                                                if (data.status == "error"){
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    $("div.help-block").remove();
                                                    var cnt=0;
                                                    $.each(data.errors, function(key, val) {
                                                        $("#"+key).after("<div class=\"help-block\">"+val+"</div>");
                                                        $("#"+key).closest(".form-group").addClass("error");
                                                    });
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                }else{
                                                    $("div.help-block").remove();
                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>' . Yii::t('app', 'Spare Detail Successfully Updated') . '</div></div>");
                                                    $(".transaction_records").html(data);
                                                    $(\'#tblcomplainttransaction-invoice_no\').prop(\'checked\', false);
                                                    $(\'#tblcomplainttransaction-old_grep_no\').attr(\'readonly\', false);
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    $(\'.field-tblcomplainttransaction-new_sr_no\').show();
                                                    $(\'.field-new_sr_no_input\').hide();
                                                    $(\'.invoicedate\').hide();
                                                    $(".transaction_form .reset_inputs input").trigger("blur");
                                                    $(\'#save_transaction_form .reset_inputs input\').val("").attr(\'readonly\', false);
                                                    $(\'#save_transaction_form select\').val("").attr(\'readonly\', false);
                                                    $(\'#save_transaction_form select\').trigger("change");
                                                    $(\'#save_transaction_form select\').trigger("select2:select").prop(\'readonly\', false).removeClass(\'none-pointer-event\');;
                                                    $(\'#tblcomplainttransaction-new_sr_no select\').trigger("select2:select").prop(\'readonly\', false).removeClass(\'none-pointer-event\');;
                                                }
                                             }'),
                                                'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                                            ],
                                            'options' => ['class' => 'btn btn-primary mt20 create_trip_transaction',
                                                'type' => 'submit'],
                                        ]);
                                        AjaxSubmitButton::end();
                                        ?>
                                    </div>
                                </div>
                                <?php ActiveForm::end(); ?>
                            </div>
                            <div class="clearfix"></div>
                            <div class="no-left-padding no-right-padding transaction_records hide_search_filter mt20 hide_kv-panel-before">
                                <?=
                                $this->renderAjax('transaction_grid', [
                                    'searchModel' => $searchModel,
                                    'dataProvider' => $dataProvider,
                                ]);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $script = "
    $(document).on('change','#tblcomplainttransaction-product_code', function() { 
    $('#tblcomplainttransaction-is_serial_no').val('');
        checkSrNo();
    });

    function checkSrNo(){
        var machine_code = $('#tblcomplainttransaction-product_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplainttransaction-is_serial_no').val(obj.sr_no);
                    }else{
                        $('#tblcomplainttransaction-is_serial_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    }
    $('#DetailTransactionViewModal').on('hidden.bs.modal',function(){
        // $.pjax.reload({container:'#complaint-detail-grid'});
        var complaint_detail_code = $('#tblcomplaintdetail-complaint_detail_code').val();
        $.ajax({
            type: 'post',
            url:'" . Url::to(['transaction-detail']) . "',
            data: {'complaint_detail_code':complaint_detail_code},
            success: function(data) {                                        
                var obj = $.parseJSON(data);
                if (obj.status == 'success')
                {
                    if(obj.disableStatus == true){
                        $('.tblcomplaintdetail-'+complaint_detail_code+'-status_datetime').prop( 'disabled', true );
                        $('.time_'+complaint_detail_code+' input').prop( 'readonly', true );
                    }
                    else{
                        $('.tblcomplaintdetail-'+complaint_detail_code+'-status_datetime').prop( 'disabled', false );
                        $('.time_'+complaint_detail_code+' input').prop( 'readonly', false);
                    }
                }
            },
            error:function(data){

            }
        });
    });
   
    $('.invoicedate').hide();
    $('.field-new_sr_no_input').hide();
    $(document).on('change', '#tblcomplainttransaction-invoice_no', function() { 
        if ($(this).prop('checked')) {
            $('.invoicedate').show();
        } else {
            $('.invoicedate').hide();
        }
    });

";

    $this->registerJs($script, View::POS_END, 'detail-transaction-script');
    ?>