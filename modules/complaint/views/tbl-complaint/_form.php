<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="<?= $class ?>" id="<?= $id ?>" style="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">
                            <?php
                            $form = ActiveForm::begin([
                                        'validateOnBlur' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">
                                <div class="multi form-group col-md-12">
                                    <?php
                                    $class = '';
                                    if (!empty($detail_data)) {
                                        $class = 'disabled_div';
                                    }
                                    ?>
                                    <div class="disable_fields <?= $class ?>">
                                        <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, 'project_code', true); ?>
                                        <?php Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblcomplaint-project_code', 'form-group col-md-3', false, 'company_code', 'tblcomplaint-project_code'); ?>
                                        <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblcomplaint-company_code', 'form-group col-md-3', false, 'party_code', 'tblcomplaint-company_code'); ?>
                                    </div>
                                    <?php Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tblcomplaint-party_code', 'form-group col-md-3', false, 'plant_code', 'tblcomplaint-party_code'); ?>

                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?php Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tblcomplaint-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                                    <?=
                                    $form->field($model, 'other1', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('other1'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?php Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tblcomplaint-project_code', 'form-group col-md-3', false, 'location_code', 'tblcomplaint-project_code', FALSE, 'gi gi-google_maps fa-1halfx text-muted'); ?>

                                    <?=
                                    $form->field($model, 'vlcc_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_name'), 'class' => 'form-control floating-label required'])
                                    ?>

                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?=
                                    $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'contact_person_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?php
                                    $minDate = true;
                                    if (in_array("Change_Complaint_Datetime", Yii::$app->session['__userRoles'])) {
                                        $minDate = false;
                                    }
                                    ?>
                                    <div class="col-md-2">
                                        <?= Yii::$app->controls->date($model, $form, 'complaint_datetime', 'form-control-wrapper form-group col-md-4', true, $minDate, false, true, false, false, $model->getAttributeLabel('complaint_datetime'))->label(false); ?>
                                    </div>

                                    <?php
                                    echo Yii::$app->controls->maskInput($model, $form, 'time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('time'));
                                    ?>

                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?= Yii::$app->dropdown->generalMaster('complaint_at', $model, $form, 'complaint_at', 'fa fa-cog fa-1halfx text-muted', 'col-md-3'); ?>
                                    <?php // Yii::$app->dropdown->generalMaster('complaint_type', $model, $form, 'complaint_type', 'fa fa-cog fa-1halfx text-muted', 'col-md-3'); ?>
                                    <?php // Yii::$app->dropdown->depend_dropdown('general', $model, $form, 'tblcomplaint-complaint_type', 'form-group col-md-3', false, 'complaint_sub_type', '', FALSE, 'fa fa-cog fa-1halfx text-muted'); ?>

                                    <?=
                                    $form->field($model, 'complaint_remarks', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('complaint_remarks'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>

                            </div>
                            <div class="br-s-eee dis-table">
                                <h4 class="center-text">Machine Details</h4>
                                <hr class="m0">
                                <div class="col-md-12">
                                    <?= Yii::$app->dropdown->machineList($detail_model, $form, 'tblcomplaint-party_code', '[0]machine_code', FALSE, FALSE, 'col-sm-3', 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', '', true); ?>
                                    <?= Html::activeHiddenInput($detail_model, '[0]complaint_type'); ?>
                                    <?php echo Html::hiddenInput('master_type', 'complaint_sub_type', ['id' => 'master_type']); ?>
                                    <?= Yii::$app->dropdown->complaintSubType($detail_model, $form, 'tblcomplaintdetail-0-complaint_type,master_type', '[0]complaint_sub_type', false, false, 'form-control-wrapper form-group col-md-3', 'fa fa-check-square-o fa-1halfx text-muted', $model->getAttributeLabel('complaint_sub_type'), '', true); ?>
                                    <?php // Yii::$app->dropdown->depend_dropdown_grid('general', $detail_model, $form, 'tblcomplaintdetail-0-complaint_type', 'form-group col-md-3', false, '[0]complaint_sub_type', '', FALSE, 'fa fa-cog fa-1halfx text-muted', $model->getAttributeLabel('complaint_sub_type')); ?>

                                    <div id='text_sr_no'>
                                        <?php
                                        echo $form->field($detail_model, '[0]machine_sr_no', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-check-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $detail_model->getAttributeLabel('machine_sr_no'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                    <div id='dd_sr_no'>
                                        <?php Html::hiddenInput('complaint_sr_no', 'INSTALLATION', ['id' => 'INSTALLATION']); ?>
                                        <?= Yii::$app->dropdown->productSerialNo($detail_model, $form, 'tblcomplaintdetail-0-machine_code,tblcomplaint-party_code,tblcomplaint-project_code,INSTALLATION', '[0]dd_machine_sr_no', false, false, 'col-md-3', 'fa fa-check-square-o fa-1halfx text-muted', 'Select Serial', '', true) ?>
                                    </div>
                                    <?=
                                    $form->field($detail_model, '[0]warranty_period', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('warranty_period'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>
                                    <?= Html::activeHiddenInput($detail_model, '[0]warranty_till_date'); ?>
                                    <?= $form->field($detail_model, '[0]physical_damage', ['options' => ['class' => 'form-group col-sm-2 h55'], 'template' => '{label}<div class="check-box">{input}</div>{error}{hint}',])->checkbox() ?>
                                    <?=
                                    $form->field($detail_model, '[0]remarks', ['options' => ['class' => 'col-md-6'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?= Html::activeHiddenInput($detail_model, '[0]is_serial_no'); ?>
                                    <?= Html::activeHiddenInput($detail_model, '[0]allow_any_serial_no'); ?>
                                    <div class="col-md-1">
                                        <div class="mt22" >
                                            <?php
                                            $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_machine'];
                                            echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                                            ?>                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 pad-10">
                                    <div class="col-sm-12">
                                        <table class="table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 max-w-650 m-0-auto br-s-eee">
                                            <thead>
                                                <tr>
                                                    <th class="pl5 br0"><?= $detail_model->getAttributeLabel('machine_code') ?></th>
                                                    <th class="pl5 br0"><?= $detail_model->getAttributeLabel('complaint_sub_type') ?></th>
                                                    <th class="br0"><?= $detail_model->getAttributeLabel('machine_sr_no') ?></th>
                                                    <th class="br0"><?= $detail_model->getAttributeLabel('warranty_period') ?></th>
                                                    <th class="br0"><?= $detail_model->getAttributeLabel('remarks') ?></th>
                                                    <th class="br0"><?= $detail_model->getAttributeLabel('physical_damage') ?></th>

                                                    <th class="br0"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="append_machine">
                                                <?php
                                                if (!empty($detail_data)) {
                                                    foreach ($detail_data as $key => $detail) {
                                                        $detail_model->machine_code = $detail['machine_code'];
                                                        $detail_model->complaint_sub_type = $detail['complaint_sub_type'];
                                                        $detail_model->machine_sr_no = $detail['machine_sr_no'];
                                                        $detail_model->remarks = $detail['remarks'];
                                                        $detail_model->warranty_till_date = $detail['warranty_till_date'];
                                                        $detail_model->warranty_period = $detail['warranty_period'];
                                                        $machine_name = Yii::$app->general->getforeignkey($detail_model->machineType, 'field_value');
                                                        ?>
                                                        <tr class="<?= $key ?>">
                                                            <td><?= $machine_name ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']machine_code'); ?></td>
                                                            <td><?= $detail['complaint_sub_type'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']complaint_sub_type'); ?></td>
                                                            <td><?= $detail['machine_sr_no'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']machine_sr_no'); ?></td>
                                                            <?php $detail['warranty_till_date'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']warranty_till_date'); ?>
                                                            <td><?= $detail['warranty_period'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']warranty_period'); ?></td>
                                                            <td><?= $detail['remarks'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']remarks'); ?></td>
                                                            <td class="pb8"><a href='javascript:void(0);' class='remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right' title='Remove'><i class='fa fa-minus'></i></a>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary', 'button' => 'save', 'id' => 'submit_btn'])
                                    ?>
                                    <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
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
    $( document ).ready(function() {
        $('#text_sr_no').hide();
        $('#dd_sr_no').show();
        checkSrNoPermission();
    });

    $(document).on('change','#tblcomplaintdetail-0-machine_code', function() { 
        $('#tblcomplaintdetail-0-machine_code').trigger('select2:select');  
        $('#tblcomplaintdetail-0-is_serial_no').val('');
        $('#tblcomplaintdetail-0-warranty_period').val('');
        checkSrNo();
        getWarrentyPeriod();
    });

    $('#tblcomplaint-party_code').on('change', function(){
        $('#tblcomplaintdetail-0-warranty_period').val('');
        $('#tblcomplaintdetail-0-allow_any_serial_no').val('');
        getWarrentyPeriod();
        checkSrNoPermission();
    });

    $(document).on('focusout','#tblcomplaintdetail-0-machine_sr_no', function(){
        $('#tblcomplaintdetail-0-warranty_period').val('');
        getWarrentyPeriod();
    });

    $(document).on('change','#tblcomplaintdetail-0-dd_machine_sr_no', function(){
        $('#tblcomplaintdetail-0-warranty_period').val('');
        getWarrentyPeriod();
    });
    
    function getWarrentyPeriod(){ 
        var sr_no = ($('#tblcomplaintdetail-0-machine_sr_no').val() == '') ? $('#tblcomplaintdetail-0-dd_machine_sr_no').val() : $('#tblcomplaintdetail-0-machine_sr_no').val() ;
        var machine_code = $('#tblcomplaintdetail-0-machine_code').val();
        var org_master_code = $('#tblcomplaint-party_code').val();
        var err = '';
        if(setData(machine_code) && setData(sr_no)){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['check-warranty-period']) . "',
                data: {'machine_code':machine_code, 'sr_no':sr_no, 'org_master_code':org_master_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplaintdetail-0-warranty_period').val(obj.remaining_days);
                        $('#tblcomplaintdetail-0-warranty_till_date').val(obj.warranty_till_date);
                        $('#add_machine').removeClass('disabled_div');
                    }else{
                        $('#tblcomplaintdetail-0-warranty_till_date').val('');
                        $('#tblcomplaintdetail-0-warrenty_period').val('');
                        if($('#tblcomplaintdetail-0-allow_any_serial_no').val() != '1')
                        {    
                            if('" . Yii::$app->session['VendorType'] . "' == 'OTHER'){   
                                err += 'Please add valid serial no and machine.';
                                $('#add_machine').addClass('disabled_div');
                                bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
                            }
                        }
                    }
                },
                error:function(data){

                }
            });
        }
    }

    function checkSrNo(){
        var machine_code = $('#tblcomplaintdetail-0-machine_code').val();
        if(setData(machine_code)){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplaintdetail-0-is_serial_no').val(obj.sr_no);
                        $('#tblcomplaintdetail-0-complaint_type').val(obj.complaint_type);
                        $('#tblcomplaintdetail-0-complaint_type').trigger('change');   
                    }else{
                        $('#tblcomplaintdetail-0-is_serial_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    }
    $('#add_machine').on('click', function(){
        var err = '';
        $('.disable_fields').addClass('disabled_div');
        var machine = $('#tblcomplaintdetail-0-machine_code').val();
        var sub_type_val = $('#tblcomplaintdetail-0-complaint_sub_type').val();
        var sub_type = $('#tblcomplaintdetail-0-complaint_sub_type option:selected').text();
          if(sub_type_val==''){
                    sub_type='';
                }
        if(machine == ''){
            err += '\\nMachine Code can not be Blank.';
                    }
        var sr_no = ($('#tblcomplaintdetail-0-machine_sr_no').val() == '') ? $('#tblcomplaintdetail-0-dd_machine_sr_no').val() : $('#tblcomplaintdetail-0-machine_sr_no').val() ;
        var warranty_period = $('#tblcomplaintdetail-0-warranty_period').val().toString();
        var warranty_till_date = $('#tblcomplaintdetail-0-warranty_till_date').val().toString();
        var is_serial_no = $('#tblcomplaintdetail-0-is_serial_no').val();
        if(sr_no == '' && is_serial_no==1){
            err += '\\nMachine Serial No can not be Blank.';
        }
        if(err == ''){
            var tr_class = machine+'_'+sr_no;
//            if($('.'+tr_class).length > 0){
//                alert('Already Available');
//                return false;
//            }else{
                var machine_name = $('#tblcomplaintdetail-0-machine_code option:selected').text();
                var remark = $('#tblcomplaintdetail-0-remarks').val();
                var physicalDamage = 0;
                var physical_damage_value = 'No';
                if($('#tblcomplaintdetail-0-physical_damage').is(':checked')){
                    physicalDamage = 1;
                    physical_damage_value = 'Yes';
                }
                var append_data = '<tr class='+tr_class+'>';
                append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][machine_code]\' value='+machine+'></td>';
                append_data += '<td>'+sub_type+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][complaint_sub_type]\' value='+sub_type_val+'></td>';
                append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][machine_sr_no]\' value='+sr_no+'></td>';
                append_data += '<td>'+warranty_period+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][warranty_period]\' value=\''+warranty_period+'\'></td>';
                append_data += +warranty_till_date+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][warranty_till_date]\' value=\''+warranty_till_date+'\'>';
                append_data += '<td>'+remark+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][remarks]\' value=\''+remark+'\'></td>';
                append_data += '<td>'+physical_damage_value+'<input type=\'hidden\' name=\'TblComplaintDetail['+tr_class+'][physical_damage]\' value='+physicalDamage+'></td>';
                append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
                append_data += '</tr>';
                $('.append_machine').append(append_data);
                $('#tblcomplaintdetail-0-machine_code').val('');
                $('#tblcomplaintdetail-0-complaint_type').val('');
                $('#tblcomplaintdetail-0-complaint_sub_type').val('');
                $('#tblcomplaintdetail-0-machine_sr_no').val('');
                $('#tblcomplaintdetail-0-dd_machine_sr_no').val(null).trigger('change');
                $('#tblcomplaintdetail-0-dd_machine_sr_no option').remove();
                $('#tblcomplaintdetail-0-remarks').val('');
                $('#tblcomplaintdetail-0-warranty_period').val('');
                $('#tblcomplaintdetail-0-warranty_till_date').val('');
                $('#tblcomplaintdetail-0-physical_damage').prop('checked', false);
//            }
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        $(this).closest('tr').remove();
    });
    $('#submit_btn').on('click',function(e) {
        e.preventDefault();
        var len = $('.append_machine tr').length;
        if(len == 0){
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Add Machine Details.</div></div>');
            return false;
        } else {
            $('form').submit();
        }
    });

    function checkSrNoPermission(){
        var party_code = $('#tblcomplaint-party_code').val();
         if(setData(party_code)){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/organisation/tbl-organisation-master/check-party']) . "',
                data: {'party_code':party_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplaintdetail-0-allow_any_serial_no').val('1');
                        $('#text_sr_no').show();
                        $('#dd_sr_no').hide();
                    }else{
                        $('#tblcomplaintdetail-0-allow_any_serial_no').val('');
                        $('#dd_sr_no').show();
                        $('#text_sr_no').hide();
                    }
                },
                error:function(data){

                }
            });
        }

    }
    
    function setData(field = ''){
        if(field != '' && field != null && field != undefined && field != 'Loading ...'){
            return true;
        }else {
            return false;
        }
    }
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-assignment');
?>