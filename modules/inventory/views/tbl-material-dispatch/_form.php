<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblLocations;
use yii\web\View;
use yii\web\JsExpression;
use demogorgorn\ajax\AjaxSubmitButton;
use zainiafzan\widget\Dropzone;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */
/* @var $form yii\widgets\ActiveForm */

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$flag == 'party' ? ($url = ['material-dispatch-party-wise']) : ($url = ['create']);
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">

                            <?php
                            $form = ActiveForm::begin([
                                        'id' => 'material-disp-form',
//                                        'action' => ['create'],
                                        'validateOnBlur' => true,
//                                        'enableAjaxValidation' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12',
                                                'id' => 'main_form'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">


                                <div class="multi form-group col-md-12 ">

                                    <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                                    <?= Html::activeHiddenInput($model, 'flag', ['value' => $flag]); ?>

                                    <?php if ($flag != 'party') { ?>
                                        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'from_org_master_code', '', false); ?>
                                        <?php
                                    } else {
                                        $user = Yii::$app->session->get('UserCode');
                                        ?>
                                        <?= Html::hiddenInput('from_user_code', $user, ['id' => 'from_user_code']); ?>
                                        <?= Yii::$app->dropdown->orgMaster($model, $form, 'from_user_code', 'from_org_master_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select Party', true); ?>
                                    <?php } ?>
                                    <?php //Yii::$app->dropdown->dropdownStatic('user_filter', $model, $form, 'col-sm-3', false, false) ?>
                                    <?php if ($flag != 'party') { ?>  
                                        <?=
                                        Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'to_org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select To Party');
                                        //Yii::$app->dropdown->orgDropdown($model, $form, 'to_org_master_code', 'Select To Party', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-3', false, $readonly, 'ORGANIZATION_TYPE', 'PARTY'); 
                                        ?>
                                        <?php
                                    } else {
                                        ?>
                                        <?= Yii::$app->dropdown->userMappedOrg($model, $form, 'from_user_code', 'to_org_master_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select To Party', true); ?>
                                    <?php } ?>      
                                    <?php // Yii::$app->dropdown->OrganizationUser($model, $form, 'to_user_code', 'Select To User', 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false); ?>
                                    <?php if ($flag != 'party') { ?>
                                        <?= Html::hiddenInput('user_filter', TRUE, ['id' => 'tblmaterialdispatch-user_filter']); ?>
                                        <?= Yii::$app->dropdown->orgUser($model, $form, 'tblmaterialdispatch-to_org_master_code,tblmaterialdispatch-user_filter', 'to_user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select To User', true); ?>
                                    <?php }
                                    ?>
                                    <?=
                                    $form->field($model, 'invoice_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-file-text fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('invoice_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'location_detail', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('location_detail'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'dispatch_date', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('dispatch_date')); ?>
                                    </div>

                                    <div class="col-md-3"><?= Yii::$app->dropdown->dropdownStatic('material_type', $model, $form, '', false, false) ?> </div>
                                    <!--<div class="multi form-group col-md-12 ">-->
                                    <?=
                                    $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>
                                <div class="col-sm-12 import_area dropzone_height_130">
                                    <div id='sample_download' class="text-right">

                                    </div> 
                                    <?php
                                    $import_flag = $flag != 'party' ? 'material_dispatch_transaction' : 'material_dispatch_txn';
                                    ?>
                                    <div class="modal-msg">
                                        <h4>
                                            <?= Yii::t('app', 'Upload file having fields in following manner') ?>:<span class="text-right pull-right"> <?= Html::a('<i class="fa fa-download"></i>', ['/import/default/download-sample', 'flag' => $import_flag, 'local_field' => ''], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'title' => 'Download Sample']); ?></span>
                                        </h4>
                                        <p class="fields">
                                            <?php
                                            if ($flag != 'party') {
                                                echo str_replace(',', ', ', 'product_code,sr_no,qty,grep_no,password');
                                            } else {
                                                echo str_replace(',', ', ', 'product_code,sr_no,qty,grep_no,password,warranty_month');
                                            }
                                            ?>
                                        </p>
                                    </div>
                                    <div class="row">                    
                                        <?=
                                        Dropzone::widget([
                                            'id' => 'mainDrop',
                                            'options' => [
                                                'acceptedMimeTypes' => ".xls,.xlsx",
                                                'url' => Url::to(['import-material-dispatch']),
                                                'addRemoveLinks' => true,
                                                'autoDiscover' => false,
                                                'maxFiles' => 1,
                                            ],
                                            'clientEvents' => [
                                                'success' => "function( file, response ){
                                                    var data=$.parseJSON(response);

                                                    if(data.status=='success'){
        //                                                this.removeFile(file);
                                                        $('#file_name').val(data.msg);
        //                                                $('#excelImport').modal('toggle');
                                                    } else {
                                                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-12\'><div class=\'bg-info\'><i class=\'fa fa-info\'></i></div><span>'+data.msg+'</span></div></div>');                                              
                                                    }
                                                }",
                                                'removedfile' => "function(file){
                                                                $('#file_name').val('');
                                                   }",
                                                'sending' => "function(file, xhr, formData){formData.append('" . Yii::$app->request->csrfParam . "','" . Yii::$app->request->getCsrfToken() . "')}"
                                            ]
                                        ]);
                                        ?>
                                    </div>
                                </div>
                                <div class="col-sm-12 manual_area">
                                    <div class="br-s-eee dis-table">
                                        <h4 class="center-text">Machine Details</h4>
                                        <hr class="m0">
                                        <div class="col-md-11">
                                            <div class="col-sm-4">
                                                <?php if ($flag != 'party') {
                                                    ?>
                                                    <?= Yii::$app->dropdown->dropdownStatic('product_type', $trModel, $form, '', false, false) ?>
                                                    <?php
                                                } else {
                                                    $trModel->product_type = 'spare_type';
                                                    ?>
                                                    <?= Yii::$app->dropdown->dropdownStatic('product_type', $trModel, $form, '', false, true) ?>
                                                <?php } ?>
                                            </div>              
                                            <?= Yii::$app->dropdown->machineSpare($trModel, $form, 'tblmaterialdispatchtransaction-product_type', 'product_code', FALSE, FALSE, 'col-sm-4', 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', '', true); ?>
                                            <?php // Yii::$app->dropdown->depend_dropdown('general_product', $trModel, $form, 'tblmaterialdispatchtransaction-product_type', 'form-group col-md-4', false, 'product_code', 'tblmaterialdispatchtransaction-product_type', false);   ?>
                                            <!--Yii::$app->dropdown->depend_dropdown('district', $model, $form, $depends, 'form-group col-md-6', false, $value, $depends, false);-->
                                            <?=
                                            $form->field($trModel, 'sr_no', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'qty', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('qty'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'grep_no', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('grep_no'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'password', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('password'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?php if ($flag == 'party') { ?>
                                                <?=
                                                $form->field($trModel, 'warranty_month', ['options' => ['class' => 'col-md-4'],
                                                    'template' => '<div class="detail-icon "><i class="gi gi-calendar fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                                ])->textInput(['placeholder' => $trModel->getAttributeLabel('warranty_month'), 'class' => 'form-control floating-label required number-validate'])
                                                ?>
                                                <?=
                                                $form->field($trModel, 'warranty_till_date', ['options' => ['class' => 'col-md-4'],
                                                    'template' => '<div class="detail-icon "><i class="glyphicon glyphicon-calendar"></i></div>{input}{error}{hint}'
                                                ])->textInput(['placeholder' => $trModel->getAttributeLabel('warranty_till_date'), 'class' => 'form-control floating-label required number-validate', 'readonly' => TRUE])
                                                ?>
                                            <?php } ?>
                                            <?= Html::activeHiddenInput($trModel, 'is_serial_no'); ?>
                                        </div>


                                        <div class="col-md-1">
                                            <div class="mt22" >
                                                <?php
                                                $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_machine'];
                                                echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                                                ?>                                            
                                            </div>
                                        </div>
                                        <div class="col-sm-12 pad-10 mt15">
                                            <div class="col-sm-12">
                                                <table class="table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 max-w-650 m-0-auto br-s-eee">
                                                    <thead>
                                                        <tr>
                                                            <th class="pl5 br0"><?= $trModel->getAttributeLabel('product_type') ?></th>
                                                            <th class="pl5 br0"><?= $trModel->getAttributeLabel('product_code') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('sr_no') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('qty') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('grep_no') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('password') ?></th>
                                                            <?php if ($flag == 'party') { ?>
                                                                <th class="br0"><?= $trModel->getAttributeLabel('warranty_month') ?></th>
                                                                <th class="br0"><?= $trModel->getAttributeLabel('warranty_till_date') ?></th>
                                                            <?php } ?>
                                                            <th class="br0"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="append_machine">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?= Html::hiddenInput('file_name', '', ['id' => 'file_name']); ?>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?php
                                    AjaxSubmitButton::begin([
                                        'label' => Yii::t('app', 'Save'),
                                        'id' => 'submit',
                                        'ajaxOptions' => [
                                            'type' => 'POST',
                                            'url' => Url::to($url),
                                            'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                   var materialType= $('#tblmaterialdispatch-material_type').val();                                
                                                                   if(materialType=='0' && ($('#file_name').val())==''){                                                                                  
                                                                       errMsg += 'Please Attach File.';
                                                                   } else if(materialType=='1' && $('.append_machine tr').length==0){
                                                                        errMsg += 'Add Machine Details.';
                                                                   }
                                                                   if(errMsg != ''){
                                                                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+errMsg+'</div></div>');
                                                                        return false;
                                                                   }
                                                                   $('#loadercontent').show();
                                                                   $('#pageloader').show();
                                                            }"),
                                            'success' => new JsExpression('function(data){                             
                                                                            if (data.status == "success"){
                                                                                    window.location="' . \Yii::$app->request->getHostInfo() . '"+data.url;
                                                                            }else{
                                                                                $(\'#loadercontent\').hide();
                                                                                $(\'#pageloader\').hide();
                                                                                $("div.help-block").remove();
                                                                                var cnt=0;
                                                                                $.each(data, function(key, val) {
                                                                                    $("#"+key).after("<div class=\"help-block\">"+val+"</div>");
                                                                                    $("#"+key).closest(".form-group").addClass("error");
                                                                                });
                                                                                if(cnt==0 && typeof data.message != "undefined")                                           
                                                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle text-danger\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+data.message+"</div></div>");

                                                                            }
                                                             }'),
                                            'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                                        ],
                                        'options' => ['class' => 'btn btn-primary', 'button' => 'save',
                                            'type' => 'submit'],
                                    ]);
                                    AjaxSubmitButton::end();
                                    ?>
                                    <?php // Yii::$app->controls->cancel($model, 'index'); ?>
                                    <?php
//                                        Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary submit_btn'])
                                    ?>
                                </div>
                            </div>
                            <?php ActiveForm::end(); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php // $this->render('_excel_popup')                   ?>



<?php
$script = "
    var flag = '$flag';
    Dropzone.autoDiscover = false;
    $('.import_area').hide();
    $('.manual_area').hide();
    
    $('#tblmaterialdispatch-material_type').on('change', function(){
        var materialType = $(this).val();
        $('.import_area').hide();
        $('.manual_area').hide();
        if(materialType == 0) {
            $('.import_area').show();
        } else if(materialType == 1) {
            $('.manual_area').show();
        }
    });
    
    $('#add_machine').on('click', function(){
        var err = '';
        var machine_type = $('#tblmaterialdispatchtransaction-product_type').val();
        if(machine_type == ''){
            err += 'Machine Type can not be Blank.<br/>';
        }
        var machine = $('#tblmaterialdispatchtransaction-product_code').val();
        if(machine == ''){
            err += 'Machine Code can not be Blank.<br/>';
        }
        
        var warranty_till_date = $('#tblmaterialdispatchtransaction-warranty_till_date').val();
        var warranty_month = $('#tblmaterialdispatchtransaction-warranty_month').val();
        warranty_month = parseFloat(warranty_month);
        
        if(isNaN(warranty_month)){
                warranty_month = 0;
        }
        if(warranty_month > 1500) {
            err += 'Warranty (Month) must be no greater than 1500.<br/>';
        }
        
        var sr_no = $('#tblmaterialdispatchtransaction-sr_no').val().trim().toUpperCase();
        var qty = $('#tblmaterialdispatchtransaction-qty').val();
        var grep_no = $('#tblmaterialdispatchtransaction-grep_no').val();
        var password = $('#tblmaterialdispatchtransaction-password').val();
        var is_serial_no = $('#tblmaterialdispatchtransaction-is_serial_no').val();
        if(sr_no == '' && is_serial_no==1){
            err += 'Serial No can not be Blank.<br/>';
        }
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Qty must be a Number.<br/>';
            }
        } else {
            err += 'Qty can not be Blank.<br/>';
        }
        if(err == ''){
            var tr_class = machine+'_'+sr_no;
            var machine_type_name = $('#tblmaterialdispatchtransaction-product_type option:selected').text();
            var machine_name = $('#tblmaterialdispatchtransaction-product_code option:selected').text();
            var append_data = '<tr class='+tr_class+'>';
            append_data += '<td>'+machine_type_name+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][product_type]\' value='+machine_type+'></td>';
            append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][product_code]\' value='+machine+'></td>';
            append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][sr_no]\' value='+sr_no+'></td>';
            append_data += '<td>'+qty+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][qty]\' value='+qty+'></td>';
            append_data += '<td>'+grep_no+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][grep_no]\' value='+grep_no+'></td>';
            append_data += '<td>'+password+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][password]\' value='+password+'></td>';
            if (flag == 'party') {
                append_data += '<td>'+warranty_month+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][warranty_month]\' value='+warranty_month+'></td>';
                append_data += '<td>'+warranty_till_date+'<input type=\'hidden\' name=\'TblMaterialDispatchTransaction['+tr_class+'][warranty_till_date]\' value='+warranty_till_date+'></td>';        
            }
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_machine').append(append_data);
            if(flag != 'party'){
                $('#tblmaterialdispatchtransaction-product_type').val('');
            }
            $('#tblmaterialdispatchtransaction-product_code').val('');
            $('#tblmaterialdispatchtransaction-sr_no').val('');
            $('#tblmaterialdispatchtransaction-qty').val('');
            $('#tblmaterialdispatchtransaction-grep_no').val('');
            $('#tblmaterialdispatchtransaction-password').val('');
            $('#tblmaterialdispatchtransaction-is_serial_no').val('');
            $('#tblmaterialdispatchtransaction-warranty_till_date').val('');
            $('#tblmaterialdispatchtransaction-warranty_month').val('');
            $('#tblmaterialdispatchtransaction-sr_no, #tblmaterialdispatchtransaction-qty, #tblmaterialdispatchtransaction-grep_no, #tblmaterialdispatchtransaction-password,#tblmaterialdispatchtransaction-warranty_till_date,#tblmaterialdispatchtransaction-warranty_month,#tblmaterialdispatchtransaction-product_code').trigger('change');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        $(this).closest('tr').remove();
    });
    $('#tblmaterialdispatchtransaction-sr_no').on('change', function (){
        if($(this).val() != ''){
            $('#tblmaterialdispatchtransaction-qty').val('1');
            $('#tblmaterialdispatchtransaction-qty').trigger('change');
            $('#tblmaterialdispatchtransaction-qty').prop('readonly', true);
        } else {
            $('#tblmaterialdispatchtransaction-qty').prop('readonly', false);
        }
    });
    $(document).on('change','#tblmaterialdispatchtransaction-product_code', function() { 
    $('#tblmaterialdispatchtransaction-is_serial_no').val('');
        checkSrNo();
    });

    function checkSrNo(){
        var machine_code = $('#tblmaterialdispatchtransaction-product_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint/check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblmaterialdispatchtransaction-is_serial_no').val(obj.sr_no);
                      
                    }else{
                        $('#tblmaterialdispatchtransaction-is_serial_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    }
    
    $(document).on('change', '#tblmaterialdispatchtransaction-warranty_month', function () {
        getWarratyTill();
    });
     
    function getWarratyTill(){
        $('#tblmaterialdispatchtransaction-warranty_till_date').val('');
        var Warnty = $('#tblmaterialdispatchtransaction-warranty_month').val(); 
        var CurrentDates =  $('#tblmaterialdispatch-dispatch_date').val();
        var CurrentDate  = '';
        if(Warnty !='' && CurrentDates != '') {
            CurrentDates = CurrentDates.split('-');
            CurrentDates = CurrentDates[2]+'-'+CurrentDates[1]+'-'+CurrentDates[0];
            CurrentDate =  new Date(CurrentDates);
            currentDt = CurrentDate.getDate(); 
            CurrentDate.setMonth( CurrentDate.getMonth() + parseFloat(Warnty));
            var dt=CurrentDate;
            if (dt.getDate() != currentDt) {
                dt.setDate(0);
            }
            var date =dt.getDate();
            if(date < 10){
                date='0'+date;
            }
            var month=dt.getMonth()+1;
            if(month<10){
                month='0'+month;
            }
            var year=dt.getFullYear();
            $('#tblmaterialdispatchtransaction-warranty_till_date').val(date+'-'+month+'-'+year);
            $('#tblmaterialdispatchtransaction-warranty_till_date').trigger('focus');
        }
    }
    
    if(flag == 'party'){
         $('.field-tblmaterialdispatch-from_org_master_code').addClass('disabled none-pointer-event');
    }

";
$this->registerJs($script, View::POS_END, 'material-dispatch');
?> 	