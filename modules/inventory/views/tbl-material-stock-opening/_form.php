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
                                        'id' => 'material-stock-opening-form',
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


                                <div class="multi form-group col-md-12" id="master-fields">
                                    <div id="trasaction-form-fields">
                                        <?= Html::hiddenInput('branch_org_master_code', 228, ['id' => 'branch_org_master_code']); ?>
                                        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'branch_org_master_code', 'form-group col-md-3', FALSE, 'org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch'); ?>
                                        <?= Html::hiddenInput('user_filter', TRUE, ['id' => 'tblmaterialstockopening-user_filter']); ?>
                                        <?php //Yii::$app->dropdown->orgUser($model, $form, 'tblmaterialstockopening-org_master_code,tblmaterialstockopening-user_filter', 'user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User');?>
                                    </div>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'opening_date', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('opening_date')); ?>
                                    </div>
                                    <!-- <div class="col-md-3"><?php //Yii::$app->dropdown->dropdownStatic('material_type', $model, $form, '', false, false)  ?> </div> -->
                                    <!--<div class="multi form-group col-md-12 ">-->
                                    <div class="col-md-3">
                                        <?= Yii::$app->dropdown->dropdownStatic('type', $model, $form, '', false, false) ?> 
                                    </div>

                                    <?=
                                    $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>

                                <div class="col-sm-12 import_area dropzone_height_130">
                                    <div id='sample_download' class="text-right">

                                    </div> 
                                    <div class="modal-msg">
                                        <h4><?= Yii::t('app', 'Upload file having fields in following manner') ?> :<span class="text-right pull-right"><?= Html::a('<i class="fa fa-download"></i>', ['/import/default/download-sample', 'flag' => 'material_stock_opening_transaction', 'local_field' => ''], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'title' => 'Download Sample']); ?></span></h4>
                                        <p class="fields"><?php echo str_replace(',', ', ', 'product_code,sr_no,qty,grep_no,password,employee_code'); ?></p>
                                    </div>
                                    <div class="row">                    
                                        <?=
                                        Dropzone::widget([
                                            'id' => 'mainDrop',
                                            'options' => [
                                                'acceptedMimeTypes' => ".xls,.xlsx",
                                                'url' => Url::to(['import-material-stock-opening']),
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
                                <!-- <div class="col-sm-12 manual_area">
                                    <div class="br-s-eee dis-table">
                                        <h4 class="center-text">Product Details</h4>
                                        <hr class="m0">
                                        <div class="col-md-11">
                                <?php // Html::hiddenInput('product_type', 'spare_type', ['id' => 'product_type']); ?>
                                <?php // Yii::$app->dropdown->machineSpare($trModel, $form, 'product_type', 'product_code', FALSE, FALSE, 'col-sm-4', 'fa fa-cogs fa-1halfx text-muted','Select Spare'); ?>
                                <?php
                                // $form->field($trModel, 'sr_no', ['options' => ['class' => 'col-md-4'],
                                //     'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                // ])->textInput(['placeholder' => $trModel->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required']);
                                ?>
                                <?php
                                //
                                // $form->field($trModel, 'qty', ['options' => ['class' => 'col-md-4'],
                                //     'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                // ])->textInput(['placeholder' => $trModel->getAttributeLabel('qty'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?php
                                //
                                // $form->field($trModel, 'grep_no', ['options' => ['class' => 'col-md-4'],
                                //      'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                //  ])->textInput(['placeholder' => $trModel->getAttributeLabel('grep_no'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?php
                                //
                                // $form->field($trModel, 'password', ['options' => ['class' => 'col-md-4'],
                                //     'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                // ])->textInput(['placeholder' => $trModel->getAttributeLabel('password'), 'class' => 'form-control floating-label required'])
                                ?>
<?php // Html::activeHiddenInput($trModel, 'is_serial_no');  ?>
                                        </div>


                                        <div class="col-md-1">
                                            <div class="mt22" >
                                <?php
                                // $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_machine'];
                                // echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                                ?>                                            
                                            </div>
                                        </div>
                                        <div class="col-sm-12 pad-10 mt15">
                                            <div class="col-sm-12">
                                                <table class="table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 max-w-650 m-0-auto br-s-eee">
                                                    <thead>
                                                        <tr>
                                                             <th class="pl5 br0"><?php //$trModel->getAttributeLabel('product_type')  ?></th>
                                                            <th class="pl5 br0"><?php //$trModel->getAttributeLabel('product_code')  ?></th>
                                                            <th class="br0"><?php //$trModel->getAttributeLabel('sr_no')  ?></th>
                                                            <th class="br0"><?php //$trModel->getAttributeLabel('qty')  ?></th>
                                                            <th class="br0"><?php //$trModel->getAttributeLabel('grep_no')  ?></th>
                                                            <th class="br0"><?php //$trModel->getAttributeLabel('password')  ?></th>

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
                            </div> -->
                                        <?= Html::hiddenInput('file_name', '', ['id' => 'file_name']); ?>
                                <div class="form-group">
                                    <div class="col-md-12 top-bottom-15 padding-50">
                                        <?php
                                        AjaxSubmitButton::begin([
                                            'label' => Yii::t('app', 'Save'),
                                            'id' => 'submit',
                                            'ajaxOptions' => [
                                                'type' => 'POST',
                                                'url' => Url::to(['create']),
                                                'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                   var materialType= $('#tblmaterialstockopening-material_type').val();                                
                                                                   if(materialType=='0' && ($('#file_name').val())==''){                                                                                  
                                                                       errMsg += 'Please Attach File.';
                                                                   } else if(materialType=='1' && $('.append_machine tr').length==0){
                                                                        errMsg += 'Add Product Details.';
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

    <?php // $this->render('_excel_popup')   ?>



    <?php
    $script = "
    Dropzone.autoDiscover = false;
    $('.import_area').show();
    $('.manual_area').hide();
    
    // $('#tblmaterialstockopening-material_type').on('change', function(){
    //     var materialType = $(this).val();
    //     $('.import_area').hide();
    //     $('.manual_area').hide();
    //     if(materialType == 0) {
    //         $('.import_area').show();
    //     } else if(materialType == 1) {
    //         $('.manual_area').show();
    //     }
    // });

    $('#tblmaterialstockopeningtransaction-qty').on('change', function(){
        var err = '';
        var qty = $(this).val();
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Quantity must be a Number.<br/>';
           }
           if(qty <= 0){
                err += 'Quantity must be positive.<br/>';
            }
        }
        if(err == ''){
            //...
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    
    $('#add_machine').on('click', function(){
        var err = '';
        // $('#trasaction-form-fields').addClass('disabled_div');
        var machine_type = $('#tblmaterialstockopeningtransaction-product_type').val();
        var fetchedQty = parseFloat($('#quantity').val());
        if(machine_type == ''){
            err += 'Machine Type can not be Blank.<br/>';
        }
        var machine = $('#tblmaterialstockopeningtransaction-product_code').val();
        if(machine == ''){
            err += 'Machine Code can not be Blank.<br/>';
        }
        var sr_no = $('#tblmaterialstockopeningtransaction-sr_no').val().trim().toUpperCase();
        var qty = $('#tblmaterialstockopeningtransaction-qty').val();
        var grep_no = $('#tblmaterialstockopeningtransaction-grep_no').val();
        var password = $('#tblmaterialstockopeningtransaction-password').val();
        var is_serial_no = $('#tblmaterialstockopeningtransaction-is_serial_no').val();
        if(sr_no == '' && is_serial_no==1){
            err += 'Serial No can not be Blank.<br/>';
        }
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Qty must be a Number.<br/>';
            }
            if(qty <= 0){
                err += 'Quantity must be positive.<br/>';
            }
        } else {
            err += 'Qty can not be Blank.<br/>';
        }

        if(err == ''){
            var tr_class = machine+'_'+sr_no;
            var machine_type_name = $('#tblmaterialstockopeningtransaction-product_type option:selected').text();
            var machine_name = $('#tblmaterialstockopeningtransaction-product_code option:selected').text();
            var append_data = '<tr class='+tr_class+'>';
            append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblMaterialStockOpeningTransaction['+tr_class+'][product_code]\' value='+machine+'></td>';
            append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblMaterialStockOpeningTransaction['+tr_class+'][sr_no]\' value='+sr_no+'></td>';
            append_data += '<td>'+qty+'<input type=\'hidden\' name=\'TblMaterialStockOpeningTransaction['+tr_class+'][qty]\' value='+qty+'></td>';
            append_data += '<td>'+grep_no+'<input type=\'hidden\' name=\'TblMaterialStockOpeningTransaction['+tr_class+'][grep_no]\' value='+grep_no+'></td>';
            append_data += '<td>'+password+'<input type=\'hidden\' name=\'TblMaterialStockOpeningTransaction['+tr_class+'][password]\' value='+password+'></td>';
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_machine').append(append_data);
            $('#tblmaterialstockopeningtransaction-product_type').val('');
            $('#tblmaterialstockopeningtransaction-product_code').val('');
            $('#tblmaterialstockopeningtransaction-sr_no').val('');
            $('#tblmaterialstockopeningtransaction-qty').val('');
            $('#tblmaterialstockopeningtransaction-grep_no').val('');
            $('#tblmaterialstockopeningtransaction-password').val('');
            $('#tblmaterialstockopeningtransaction-is_serial_no').val('');
            $('#tblmaterialstockopeningtransaction-sr_no, #tblmaterialstockopeningtransaction-qty, #tblmaterialstockopeningtransaction-grep_no, #tblmaterialstockopeningtransaction-password').trigger('change');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        $(this).closest('tr').remove();
    });
    $('#tblmaterialstockopeningtransaction-sr_no').on('change', function (){
        if($(this).val() != ''){
            $('#tblmaterialstockopeningtransaction-qty').val('1');
            $('#tblmaterialstockopeningtransaction-qty').trigger('change');
            $('#tblmaterialstockopeningtransaction-qty').prop('readonly', true);
        } else {
            $('#tblmaterialstockopeningtransaction-qty').prop('readonly', false);
        }
    });
    $(document).on('change','#tblmaterialstockopeningtransaction-product_code', function() { 
    $('#tblmaterialstockopeningtransaction-is_serial_no').val('');
        checkSrNo();
    });

    function checkSrNo(){
        var machine_code = $('#tblmaterialstockopeningtransaction-product_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint/check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        if(obj.sr_no == 1){
                            $('#tblmaterialstockopeningtransaction-sr_no').prop('disabled', false);
                        }
                        else{
                            $('#tblmaterialstockopeningtransaction-sr_no').prop('disabled', true);
                        }
                        $('#tblmaterialstockopeningtransaction-is_serial_no').val(obj.sr_no);
                      
                    }else{
                        $('#tblmaterialstockopeningtransaction-is_serial_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    }
";
    $this->registerJs($script, View::POS_END, 'material-stock-opening');
    ?> 	