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
                                <div class="multi form-group col-md-12 ">
                                    <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, 'project_code', true); ?>

                                    <?php Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tbldispatchvlcc-project_code', 'form-group col-md-3', false, 'company_code', 'tbldispatchvlcc-project_code'); ?>
                                    <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tbldispatchvlcc-company_code', 'form-group col-md-3 unitwise', false, 'party_code', 'tbldispatchvlcc-company_code'); ?>
                                    <?php Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tbldispatchvlcc-party_code', 'form-group col-md-3', false, 'plant_code', 'tbldispatchvlcc-party_code'); ?>
                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?php Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tbldispatchvlcc-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                                    <?php Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tbldispatchvlcc-project_code', 'form-group col-md-3', false, 'location_code', 'tbldispatchvlcc-project_code'); ?>
                                    <?=
                                    $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'vlcc_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_name'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?=
                                    $form->field($model, 'bmc_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('bmc_code'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'dispatch_datetime', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('dispatch_datetime')); ?>
                                    </div>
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
                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?= Yii::$app->dropdown->generalMaster('dispatch_type', $model, $form, 'dispatch_type', 'gi  gi-building fa-1halfx text-muted', 'col-md-3 unitwise', false, 'dispatch_type', 'master_code', '', false, '', '', '', true); ?>
                                </div>
                            </div>
                            <div class="col-sm-1" ></div>
                            <div class="col-sm-10 br-s-eee dis-table machinedetail">
                                <h4 class="center-text">Machine Details</h4>
                                <hr class="m0">
                                <div class="col-md-12 devicewise">
                                    <?= Yii::$app->dropdown->generalMaster('machine_type', $detail_model, $form, '[0]machine_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-4', false, 'machine_code', 'master_code', '', FALSE, '', '', '', false, '', FALSE, '', '', true, true); ?>

                                    <?=
                                    $form->field($detail_model, '[0]machine_sr_no', ['options' => ['class' => 'col-md-4'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $detail_model->getAttributeLabel('machine_sr_no'), 'class' => 'form-control floating-label required'])
                                    ?>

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
                                                    <th class="br0"><?= $detail_model->getAttributeLabel('machine_sr_no') ?></th>                                           
                                                    <th class="br0"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="append_machine">
                                                <?php
                                                if (!empty($detail_data)) {
                                                    $dispatch_type = FALSE;
                                                    if (strtolower(Yii::$app->general->getforeignkey($model->dispatchType, 'field_value')) == 'device') {
                                                        $dispatch_type = TRUE;
                                                    }
                                                    foreach ($detail_data as $key => $detail) {
                                                        $detail_model->machine_code = $detail['machine_code'];
                                                        $detail_model->machine_sr_no = $detail['machine_sr_no'];
                                                        $machine_name = Yii::$app->general->getforeignkey($detail_model->machineType, 'field_value');
                                                        ?>
                                                        <tr class="<?= $key ?>">
                                                            <td><?= $machine_name ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']machine_code'); ?></td>
                                                            <?php if ($dispatch_type) { ?>
                                                                <td><?= $detail['machine_sr_no'] ?><?= Html::activeHiddenInput($detail_model, '[' . $key . ']machine_sr_no'); ?></td>
                                                            <?php } else { ?>
                                                                <td><?= Html::activeTextInput($detail_model, '[' . $key . ']machine_sr_no', ['class' => 'form-control']); ?></td>

                                                            <?php } ?>
                                                            <?php if ($dispatch_type) { ?>
                                                                                                                                                                                                                                                                <!-- <td class="pb8"><?php
                                                                // $options = ['title' => 'Remove', 'class' => 'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right'];
                                                                // echo GhostHtml::a('<i class="fa fa-minus"></i>', ['#'], $options)
                                                                ?>  
                                                                                                                                                                                                                                                                </td> -->
                                                                <td class="pb8"><?= ' ' ?><a href='javascript:void(0);' class='remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right' title='Remove'><i class='fa fa-minus'></i></a></td>
                                                            <?php } ?>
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
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary', 'id' => 'submit_btn'])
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

$(document).ready(function () {
  MachineDiv();
 });
 
function MachineDiv(){
$('.devicewise').hide();
$('.machinedetail').hide();
 if($('#tbldispatchvlcc-dispatch_type').val()!=''){
 $('.machinedetail').show();
 }
  if($('#tbldispatchvlcc-dispatch_type option:selected').text()=='Device'){
     $('.devicewise').show();
  }
} 
$('#tbldispatchvlcc-dispatch_type').on('change', function() {
   MachineDiv();
});

$(document).on('click', '.remove_machine', function () {
    $(this).closest('tr').remove();
});

    $('#add_machine').on('click', function(){
        var err = '';
        var machine = $('#tbldispatchdetailvlcc-0-machine_code').val();
        if(machine == ''){
            err += '\\nMachine Code can not be Blank.';
        }
        var sr_no = $('#tbldispatchdetailvlcc-0-machine_sr_no').val().trim().toUpperCase();
        if(sr_no == ''){
            err += 'Machine Serial No can not be Blank.';
        }
        if(err == ''){
            var tr_class = machine+'_'+sr_no;
                var machine_name = $('#tbldispatchdetailvlcc-0-machine_code option:selected').text();
                var append_data = '<tr class='+tr_class+'>';
                append_data += '<td>'+machine_name+'<input type=\'hidden\' name=\'TblDispatchDetailVlcc['+tr_class+'][machine_code]\' value='+machine+'></td>';
                append_data += '<td>'+sr_no+'<input type=\'hidden\' name=\'TblDispatchDetailVlcc['+tr_class+'][machine_sr_no]\' value='+sr_no+'></td>';
                append_data += '<td class=\'pb8\'><a class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
                append_data += '</tr>';
                $('.append_machine').append(append_data);
                $('#tbldispatchdetailvlcc-0-machine_code').val('');
                $('#tbldispatchdetailvlcc-0-machine_sr_no').val('');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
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
 $(document).on('change', '.unitwise', function() { 
        $('.devicewise').hide();
        $('.machinedetail').hide();
        $('.append_machine').html('');  
        var party = $('#tbldispatchvlcc-party_code').val();
        var project = $('#tbldispatchvlcc-project_code').val();
        var dispatch_type = $('#tbldispatchvlcc-dispatch_type').val();
  if($('#tbldispatchvlcc-dispatch_type option:selected').text()=='Device'){
     $('.devicewise').show();
     $('.machinedetail').show();
  }else{   
        if(party != '' && project != '' && dispatch_type != ''){
         $('#loadercontent').show();
         $('#pageloader').show();
            $.ajax({
                type: 'post',
                url:'" . Url::to(['get-unit-detail']) . "',
                data: {'party_code':party,'project_code':project},
                success: function(data) {
                 $('#loadercontent').hide();
                  $('#pageloader').hide();
                      if (data.status == 'success')
                      {
                        $('.append_machine').html(data.data);    
                         $('.machinedetail').show();
                      }else{
                                       bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Data not available.</div></div>');
 
                      }
                },
                error:function(data){

                }
            });
        }     

  }
    });    
";
Yii::$app->view->registerJs($script, View::POS_END, 'dispatch-vlcc');
?>