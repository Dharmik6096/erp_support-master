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
                                <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3 disabled', $model->getAttributeLabel('project_code'), $readonly, 'project_code', true); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblinstallation-project_code', 'form-group col-md-3', false, 'company_code', 'tblinstallation-project_code', $readonly); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblinstallation-company_code', 'form-group col-md-3', false, 'party_code', 'tblinstallation-company_code', $readonly); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tblinstallation-party_code', 'form-group col-md-3', false, 'plant_code', 'tblinstallation-party_code'); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tblinstallation-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                                <?=
                                $form->field($model, 'other1', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('other1'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tblinstallation-project_code', 'form-group col-md-3', false, 'location_code', 'tblinstallation-project_code', FALSE, 'gi gi-google_maps fa-1halfx text-muted'); ?>
                                <?=
                                $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'vlcc_detail', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_detail'), 'class' => 'form-control floating-label required'])
                                ?>

                                <div class="col-md-2">
                                    <?= Yii::$app->controls->date($model, $form, 'installation_datetime', 'form-control-wrapper form-group col-md-4', true, false, false, true, false, false, $model->getAttributeLabel('installation_datetime'))->label(false); ?>
                                </div>
                                <?php
                                echo Yii::$app->controls->maskInput($model, $form, 'time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('time'));
                                ?>
                                <?= Yii::$app->dropdown->OrganizationUser($model, $form, 'user_code', 'Select ' . $model->getAttributeLabel('user_code'), 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false); ?>

                                <?=
                                $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control multi_email floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-earphone fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control multi_email floating-label required'])
                                ?>

                                <?= Yii::$app->dropdown->dropdownStatic('installation_type', $model, $form, 'form-control-wrapper form-group col-md-3', false, false, 'installation_type') ?>

                                <?=
                                $form->field($model, 'other2', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('other2'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control multi_email floating-label required'])
                                ?>

                                <?=
                                $form->field($model, 'email', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control multi_email floating-label required'])
                                ?>
                            </div>

                            <div class="br-s-eee dis-table">
                                <h4 class="center-text">Product Detail</h4>
                                <hr class="m0">
                                <div class="col-md-12">
                                    <?php // Yii::$app->dropdown->generalMaster('machine_type', $detail_model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'product_code', 'master_code', '', FALSE, '', '', '', false, '', FALSE, '', '', true, true); ?>
                                    <?= Yii::$app->dropdown->machineList($detail_model, $form, 'tblinstallation-party_code', 'product_code', FALSE, FALSE, 'col-sm-3', 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', '', true); ?>
                                    <?php echo Html::hiddenInput('complaint_sr_no', 'CREATEINSTALLATION', ['id' => 'create_installation']); ?>
                                    <?= Yii::$app->dropdown->productSerialNo($detail_model, $form, 'tblinstallationdetail-product_code,tblinstallation-party_code,tblinstallation-project_code,create_installation,tblinstallation-installation_datetime', 'sr_no', false, false, 'col-md-3', 'fa fa-user fa-1halfx text-muted', 'Select Serial', '', true); ?>
                                    <?=
                                    $form->field($detail_model, 'warranty_period', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-calendar fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('warranty_period'), 'class' => 'form-control floating-label required number-validate', 'readonly' => TRUE])
                                    ?>
                                    <?=
                                    $form->field($detail_model, 'warranty_end_date', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="glyphicon glyphicon-calendar"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('warranty_end_date'), 'class' => 'form-control floating-label required', 'readonly' => TRUE])
                                    ?>         
                                    <?=
                                    $form->field($detail_model, 'remarks', ['options' => ['class' => 'col-md-6'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?= Html::activeHiddenInput($detail_model, 'is_serial_no'); ?>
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
                                    <table class="table table-bordered table-striped kv-grid-table table-hover kv-table-wrap">                                            <thead>
                                            <tr>
                                                <th class="pl5 br0"><?= $detail_model->getAttributeLabel('product_code') ?></th>
                                                <th class="pl5 br0"><?= $detail_model->getAttributeLabel('sr_no') ?></th>
                                                <th class="br0"><?= $detail_model->getAttributeLabel('warranty_period') ?></th>
                                                <th class="br0"><?= $detail_model->getAttributeLabel('warranty_end_date') ?></th>
                                                <th class="br0"><?= $detail_model->getAttributeLabel('remarks') ?></th>

                                                <th class="br0"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="append_machine">
                                            <?php
                                            if (!empty($detail_data)) {
                                                foreach ($detail_data as $key => $detail) {
                                                    if (is_array($detail)) {
                                                        $detail_model->product_code = $detail['product_code'];
                                                        $detail_model->sr_no = $detail['sr_no'];
                                                        $detail_model->warranty_period = $detail['warranty_period'];
                                                        $detail_model->warranty_end_date = $detail['warranty_end_date'];
                                                        $detail_model->remarks = $detail['remarks'];
                                                        $machine_name = Yii::$app->general->getforeignkey($detail_model->productCode, 'field_value');
                                                        ?>
                                                        <tr class="<?= $key ?>">
                                                            <td><?= $machine_name ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']product_code'); ?></td>
                                                            <td><?= $detail['sr_no'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']sr_no'); ?></td>
                                                            <td><?= $detail['warranty_period'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']warranty_period'); ?></td>
                                                            <td><?= $detail['warranty_end_date'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']warranty_end_date'); ?></td>
                                                            <td><?= $detail['remarks'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']remarks'); ?></td>
                                                            <td class="pb8"><?php
                                                                $options = ['title' => 'Remove', 'class' => 'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right'];
                                                                echo GhostHtml::a('<i class="fa fa-minus"></i>', ['#'], $options)
                                                                ?>  
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="block-pad shadow-z-1 paddingview  hide_search_filter trip_detail_grid hide_kv-panel-before kartik-grid-view-form-fields">
                                <div class="block-title center-text">
                                    <h1>Other Details</h1>
                                </div>
                                <table class="table table-bordered table-striped kv-grid-table table-hover kv-table-wrap">
                                    <thead>
                                        <tr>
                                            <th class="pl5 br0"><?= $miscModel->getAttributeLabel('master_code') ?></th>
                                            <th class="pl5 br0"><?= $miscModel->getAttributeLabel('misc_detail') ?></th>
                                            <th class="br0"><?= $miscModel->getAttributeLabel('remarks') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($miscModels as $i => $misc) {
                                            ?>
                                            <tr>
                                                <td> <?= Yii::$app->dropdown->generalMaster('installation_misc', $misc, $form, '[' . $i . ']master_code', '', '  padding-left-0 padding-right-0 col-md-12 ', FALSE, 'master_code', 'master_code', '', false, '', '', '', true); ?></td>
                                                <td> <?= Yii::$app->dropdown->dropdownStatic('misc_detail', $misc, $form, '  padding-left-0 padding-right-0 col-md-12', false, false, '[' . $i . ']misc_detail', FALSE, '', TRUE); ?></td>
                                                <td> <?= $form->field($misc, '[' . $i . ']remarks')->textInput(['class' => 'form-control',])->label(FALSE) ?></td>

                                            </tr>
                                            <?php
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary', 'value' => 'insert', 'name' => 'insert', 'id' => 'submit_btn'])
                                    ?>
                                    <?php
//                                       Html::submitButton(Yii::t('app', 'Insert and Mail'), ['class' => 'btn btn-primary', 'value' => 'insert_and_mail', 'name' => 'insert'])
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

    $(document).on('change','#tblinstallationdetail-product_code', function() { 
        $('#tblinstallationdetail-is_serial_no').val('');
        checkSrNo();
    });

    function checkSrNo(){
        var machine_code = $('#tblinstallationdetail-product_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint/check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblinstallationdetail-is_serial_no').val(obj.sr_no);
                    }else{
                        $('#tblinstallationdetail-is_serial_no').val('');
                    }
                },
                error:function(data){
                }
            });
        }
    }
    $('#add_machine').on('click', function(){
        var err = '';
        var machine = $('#tblinstallationdetail-product_code').val();
        if(machine == ''){
            err += 'Machine Code can not be Blank.<br/>';
        }
        var sr_no = $('#tblinstallationdetail-sr_no').val();
        var is_serial_no = $('#tblinstallationdetail-is_serial_no').val();
        if(sr_no == '' && is_serial_no==1){
            err += 'Machine Serial No can not be Blank.<br/>';
        }
        var warranty_end_date = $('#tblinstallationdetail-warranty_end_date').val();
        if(warranty_end_date == '' && is_serial_no==1){
            err += 'Warranty End Date can not be Blank.<br/>';
        }
        var warranty_period = $('#tblinstallationdetail-warranty_period').val();
        warranty_period = parseFloat(warranty_period);
        if(warranty_period > 1500) {
            err += 'Warranty (Month) must be no greater than 1500.<br/>';
        }

        // if(warranty_period <= 0) {
        //     err += 'You can only add Under Warranty Machines.<br/>';
        // }
       var remarks = $('#tblinstallationdetail-remarks').val();
        if(err == '') {
            var tr_class = machine+'_'+sr_no;
            var machine_name = $('#tblinstallationdetail-product_code option:selected').text();
            var append_data = '<tr class='+tr_class+'>';
            append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblInstallationDetail['+tr_class+'][product_code]\' value='+machine+'></td>';
            append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblInstallationDetail['+tr_class+'][sr_no]\' value='+sr_no+'></td>';
            append_data += '<td>'+warranty_period+'<input type=\'hidden\' name=\'TblInstallationDetail['+tr_class+'][warranty_period]\' value='+warranty_period+'></td>';
            append_data += '<td>'+warranty_end_date+'<input type=\'hidden\' name=\'TblInstallationDetail['+tr_class+'][warranty_end_date]\' value='+warranty_end_date+'></td>';
            append_data += '<td>'+remarks+'<input type=\'hidden\' name=\'TblInstallationDetail['+tr_class+'][remarks]\' value=\''+remarks+'\'></td>';
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_machine').append(append_data);
            $('#tblinstallationdetail-product_code').val('');
            $('#tblinstallationdetail-sr_no').val('');
            $('#tblinstallationdetail-remarks').val('');
            $('#tblinstallationdetail-warranty_end_date').val('');
            $('#tblinstallationdetail-warranty_period').val('');
            $('#tblinstallationdetail-sr_no, #tblinstallationdetail-warranty_end_date, #tblinstallationdetail-product_code, #tblinstallationdetail-remarks, #tblinstallationdetail-warranty_period').trigger('change');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        $(this).closest('tr').remove();
    });
    

    $(document).on('change','#tblinstallationdetail-sr_no', function() { 
        $('#tblinstallationdetail-warranty_period').val('');
        $('#tblinstallationdetail-warranty_end_date').val('');
        setWarranty();
    });
     $(document).on('change','#tblinstallation-installation_datetime', function() { 
        $('#tblinstallationdetail-warranty_period').val('');
        $('#tblinstallationdetail-warranty_end_date').val('');
        setWarranty();
    });

    function setWarranty(){
        var sr_no = $('#tblinstallationdetail-sr_no').val();
        var Product_code = $('#tblinstallationdetail-product_code').val();
        var installation_date = $('#tblinstallation-installation_datetime').val();
         
        if(sr_no !='' && Product_code != '' && Product_code != null && Product_code != undefined && installation_date != ''){
             $.ajax({
            type: 'post',
            url:'" . Url::to(['get-warranty-data']) . "',
            data: {'sr_no':sr_no,'Product_code':Product_code,'installation_datetime':installation_date},
            success: function(data) {                                        
                var obj = $.parseJSON(data);
                if (obj.status == 'success')
                {
                    $('#tblinstallationdetail-warranty_period').val(obj.data);
                    $('#tblinstallationdetail-warranty_end_date').val(obj.tilldata);
                    $('#tblinstallationdetail-warranty_period').trigger('focus');
                    $('#tblinstallationdetail-warranty_end_date').trigger('focus');
                }else{
                 bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info\'></i></div><div class=\'col-sm-10 padding-left-0\'>Please select valid Installation date.</div></div>', function(result){
                 setTimeout(function(){
                 $('#tblmilkcollection-member').focus();},100);
                    }); 
                    $('#tblinstallationdetail-warranty_period').val('');
                    $('#tblinstallationdetail-warranty_end_date').val('');
                }
            },
            error:function(data){
		
	    }
	});
        }
    }  
       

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

    $(document).on('change','#tblinstallation-party_code', function() {
        $('.field-tblinstallation-other2 .floating-label').html('Other Two.');
        setOtherFieldLabel();
    });

    function setOtherFieldLabel(){
        var party_code = $('#tblinstallation-party_code').val();
        if(party_code !=''){
            $.ajax({
           type: 'post',
           url:'" . Url::to(['/organisation/tbl-organisation-master/get-org-status']) . "',
           data: {'party_code':party_code},
           success: function(data) {                                        
               var obj = $.parseJSON(data);
               if (obj.status == 'success')
               {
                   if(obj.org_status == 1){
                        $('.field-tblinstallation-other2 .floating-label').html('SIM No.');
                   }else{
                        $('.field-tblinstallation-other2 .floating-label').html('Other Two');
                   }
               }
           },
           error:function(data){}
        });
        }
    }
    $(document).ready(function(){
        setOtherFieldLabel();
    });

   ";
$this->registerJs($script, View::POS_END, 'dispatch-masters');
?> 

