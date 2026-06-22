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
                                    <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, 'project_code', true); ?>
                                    <?= Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tbldispatchmaster-project_code', 'form-group col-md-3', false, 'company_code', 'tbldispatchmaster-project_code'); ?>
                                    <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tbldispatchmaster-company_code', 'form-group col-md-3', false, 'org_master_code', 'tbldispatchmaster-company_code'); ?>
                                    <?=
                                    $form->field($model, 'invoice_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-file-text fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('invoice_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?php // Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tbldispatchmaster-project_code', 'form-group col-md-3', false, 'location_code', 'tbldispatchmaster-project_code', FALSE, 'gi gi-google_maps fa-1halfx text-muted'); ?>
                                    <?php
                                    echo
                                    $form->field($model, 'location_detail', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('location_detail'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'dispatch_datetime', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('dispatch_datetime')); ?>
                                    </div>
                                    <div class="col-md-3"><?= Yii::$app->dropdown->dropdownStatic('material_type', $model, $form, '', false, false) ?> </div>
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
                                        <h4><?= Yii::t('app', 'Upload file having fields in following manner') ?> :<span class="text-right pull-right"><?= Html::a('<i class="fa fa-download"></i>', ['/import/default/download-sample', 'flag' => 'dispatch_detail', 'local_field' => ''], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'title' => 'Download Sample']); ?></span></h4>
                                        <p class="fields"><?php echo str_replace(',', ', ', 'product_code,sr_no,password,warranty_month'); ?></p>
                                    </div>
                                    <div class="row">                    
                                        <?=
                                        Dropzone::widget([
                                            'id' => 'mainDrop',
                                            'options' => [
                                                'acceptedMimeTypes' => ".xls,.xlsx",
                                                'url' => Url::to(['/inventory/tbl-material-dispatch/import-material-dispatch']),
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
                                            <?= Yii::$app->dropdown->generalMaster('machine_type', $trModel, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'product_code', 'master_code', '', FALSE, '', '', 'item_code', TRUE, '', FALSE, '', '', true, true); ?>
                                            <?=
                                            $form->field($trModel, 'sr_no', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'password', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('password'), 'class' => 'form-control floating-label required psd_validate'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'warranty_month', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon "><i class="gi gi-calendar fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('warranty_month'), 'class' => 'form-control floating-label required number-validate'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'warranty_till_date', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon "><i class="glyphicon glyphicon-calendar"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('warranty_till_date'), 'class' => 'form-control floating-label required number-validate', 'readonly' => TRUE])
                                            ?>
                                            <!--                                            <div class="col-md-3">
                                            <?php // Yii::$app->controls->date($trModel, $form, 'warranty_till_date', 'form-control-wrapper form-group col-md-4', FALSE, false, false, false, false, false, $model->getAttributeLabel('warranty_till_date'));  ?>
                                                                                        </div>-->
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
                                                            <th class="pl5 br0"><?= $trModel->getAttributeLabel('product_code') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('sr_no') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('password') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('warranty_month') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('warranty_till_date') ?></th>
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
                                            'url' => Url::to(['create']),
                                            'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                  var materialType= $('#tbldispatchmaster-material_type').val();                                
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
                                        'options' => ['class' => 'btn btn-primary',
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

<?php
$script = "
    Dropzone.autoDiscover = false;
     $('.import_area').hide();
    $('.manual_area').hide();
     $(document).ready(function(){
         $('#tbldispatchmaster-project_code').val($('#tbldispatchmaster-project_code option:first').val());
     });
//        $(document).on('change','#tbldispatchmaster-project_code', function() { 
//            $('#tbldispatchmaster-company_code').val($('#tbldispatchmaster-company_code option:first').val());
//             $('#tbldispatchmaster-company_code').trigger('change');
//             $('#tbldispatchmaster-company_code').trigger('select2:select');
//        });  

 $('#tbldispatchmaster-material_type').on('change', function(){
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
        var machine = $('#tbldispatchdetail-product_code').val();
        if(machine == ''){
            err += 'Machine Code can not be Blank.<br/>';
        }
        var sr_no = $('#tbldispatchdetail-sr_no').val().trim().toUpperCase();
         if(sr_no == ''){
            err += 'Sr. No. can not be Blank.<br/>';
        }
        var warranty_till_date = $('#tbldispatchdetail-warranty_till_date').val();
        if(warranty_till_date == ''){
            err += 'Warranty Till Date can not be Blank.<br/>';
        }
        var password = $('#tbldispatchdetail-password').val();
        var warranty_month = $('#tbldispatchdetail-warranty_month').val();
        warranty_month = parseFloat(warranty_month);
        if(warranty_month > 1200) {
            err += 'Warranty (Month) must be no greater than 1200.<br/>';
        }

        if(err == '') {
            var tr_class = machine+'_'+sr_no;
            var machine_name = $('#tbldispatchdetail-product_code option:selected').text();
            var append_data = '<tr class='+tr_class+'>';
            append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblDispatchDetail['+tr_class+'][product_code]\' value='+machine+'></td>';
            append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblDispatchDetail['+tr_class+'][sr_no]\' value='+sr_no+'></td>';
            append_data += '<td>'+password+'<input type=\'hidden\' name=\'TblDispatchDetail['+tr_class+'][password]\' value='+password+'></td>';
            append_data += '<td>'+warranty_month+'<input type=\'hidden\' name=\'TblDispatchDetail['+tr_class+'][warranty_month]\' value='+warranty_month+'></td>';
            append_data += '<td>'+warranty_till_date+'<input type=\'hidden\' name=\'TblDispatchDetail['+tr_class+'][warranty_till_date]\' value='+warranty_till_date+'></td>';
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_machine').append(append_data);
            $('#tbldispatchdetail-product_code').val('');
            $('#tbldispatchdetail-sr_no').val('');
            $('#tbldispatchdetail-password').val('');
            $('#tbldispatchdetail-warranty_till_date').val('');
            $('#tbldispatchdetail-warranty_month').val('');
            $('#tbldispatchdetail-sr_no, #tbldispatchdetail-warranty_till_date, #tbldispatchdetail-product_code, #tbldispatchdetail-password, #tbldispatchdetail-warranty_month').trigger('change');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        $(this).closest('tr').remove();
    });
    
    $(document).on('change', '#tbldispatchmaster-dispatch_datetime', function () {
        getWarratyTill();
    });
    
    $(document).on('change', '#tbldispatchdetail-warranty_month', function () {
        getWarratyTill();
    });
     
    function getWarratyTill(){
        $('#tbldispatchdetail-warranty_till_date').val('');
        var Warnty = $('#tbldispatchdetail-warranty_month').val(); 
        var CurrentDates =  $('#tbldispatchmaster-dispatch_datetime').val();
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
            $('#tbldispatchdetail-warranty_till_date').val(date+'-'+month+'-'+year);
            $('#tbldispatchdetail-warranty_till_date').trigger('focus');
        }
    }
   
   ";
$this->registerJs($script, View::POS_END, 'dispatch-masters');
?> 	