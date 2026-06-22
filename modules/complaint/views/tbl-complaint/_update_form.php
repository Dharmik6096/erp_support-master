<?php

use app\modules\complaint\models\TblComplaint;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\complaint\models\TblComplaintTransaction;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;
use yii\widgets\Pjax;

$readonly = $editable == TRUE ? FALSE : TRUE;
?>

<?php
$form = ActiveForm::begin([
            'validateOnBlur' => true,
            'errorCssClass' => 'error',
            'fieldConfig' => [
                'errorOptions' => ['class' => 'help-block'],
                'options' => ['class' => 'form-group mb0 col-md-12 padding-left-0 padding-right-0'],
            ],
        ]);
?>
<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Complaint</h1>
    </div>
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="panel-body">
                <div class="row">  
                    <div class="col-md-12">
                        <div class="form clearfix">
                            <div class="multi form-group col-md-12 ">
                                <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3 disabled', $model->getAttributeLabel('project_code'), $readonly, 'project_code', true); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblcomplaint-project_code', 'form-group col-md-3', false, 'company_code', 'tblcomplaint-project_code', $readonly); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblcomplaint-company_code', 'form-group col-md-3', false, 'party_code', 'tblcomplaint-company_code', $readonly); ?>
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
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required', 'disabled' => $readonly])
                                ?>
                                <?=
                                $form->field($model, 'contact_person_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person_no'), 'class' => 'form-control floating-label required', 'disabled' => $readonly])
                                ?>
                                <?= Yii::$app->dropdown->generalMaster('complaint_at', $model, $form, 'complaint_at', 'fa fa-cog fa-1halfx text-muted', 'col-md-3'); ?>

                            </div>
                            <div class="multi form-group col-md-12 ">
                                <?PHP // Yii::$app->dropdown->generalMaster('complaint_type', $model, $form, 'complaint_type', 'fa fa-building fa-1halfx text-muted', 'col-md-3');  ?>
                                <?php // Yii::$app->dropdown->depend_dropdown('general', $model, $form, 'tblcomplaint-complaint_type', 'form-group col-md-3', false, 'complaint_sub_type', '', FALSE, 'fa fa-cog fa-1halfx text-muted');  ?>

                                <?php
                                if (!empty($model->complaint_datetime)) {
                                    $model->complaint_datetime = Yii::$app->controls->view_date_time($model->complaint_datetime);
                                    $complaint_datetime = Yii::$app->controls->view_date_time($model->complaint_datetime);
                                }
                                ?>
                                <?=
                                $form->field($model, 'complaint_datetime', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="glyphicon glyphicon-calendar fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => 'Date Time', 'class' => 'form-control floating-label required', 'disabled' => TRUE])
                                ?>

                                <?=
                                $form->field($model, 'other2', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('other2'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'email', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control multi_email floating-label required'])
                                ?>
                            </div>
                            <div class="multi form-group col-md-12 ">
                                <?=
                                $form->field($model, 'complaint_remarks', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('complaint_remarks'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'approval_remarks', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('approval_remarks'), 'class' => 'form-control floating-label', 'disabled' => $readonly])
                                ?>
                                <?= Html::activeHiddenInput($model, 'complaint_code'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="block shadow-z-1 paddingview  hide_search_filter trip_detail_grid hide_kv-panel-before kartik-grid-view-form-fields">

    <div class="block-title">
        <h1>Complaint Detail</h1>
    </div>
    <div class="">
        <div class="hide_date_picker_icon">
            <?php
            $attribute = [
                // ['attribute' => 'complaint_detail_code'],
                    ['attribute' => 'user_code',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form, $past_update) {
                        if ($past_update) {
                            return Yii::$app->dropdown->OrganizationUser($model, $form, '[' . $index . ']user_code', 'Select User', '', 'padding-left-0 padding-right-0 col-md-12 complt_user_code user_' . $model->complaint_detail_code, false, false, TRUE);
                        } else {
                            return Yii::$app->general->getforeignkey($model->userCode, 'name');
                        }
                    },
                ],
                    ['attribute' => 'machine_code',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return '<span class=\'machine_change_class\'>' . Yii::$app->dropdown->machineList($model, $form, 'tblcomplaint-party_code', '[' . $index . ']machine_code', FALSE, FALSE, 'padding-left-0 padding-right-0 col-md-12 machine_' . $model->complaint_detail_code, 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', $model->machine_code) . '</span>';
                    },
                ],
                    ['attribute' => 'complaint_sub_type',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        echo Html::hiddenInput('master_type', 'complaint_sub_type', ['id' => 'master_type']);
//                        return Html::activeHiddenInput($model, '[' . $index . ']complaint_type', ['value' => $model->complaint_type]) . Yii::$app->dropdown->depend_dropdown_grid('general', $model, $form, 'tblcomplaintdetail-' . $index . '-complaint_type', 'padding-left-0 padding-right-0 col-md-12 machine_' . $model->complaint_detail_code, false, '[' . $index . ']complaint_sub_type', '', FALSE, 'fa fa-cog fa-1halfx text-muted', $model->getAttributeLabel('complaint_sub_type'), false, $model->complaint_sub_type);
                        return Html::activeHiddenInput($model, '[' . $index . ']complaint_type', ['value' => $model->complaint_type]) . Yii::$app->dropdown->complaintSubType($model, $form, 'tblcomplaintdetail-' . $index . '-complaint_type,master_type', '[' . $index . ']complaint_sub_type', false, false, '', 'fa fa-user fa-1halfx text-muted', $model->getAttributeLabel('complaint_sub_type'), $model->complaint_sub_type, true);
                    },
                ],
                    ['attribute' => 'machine_sr_no', 'label' => yii::t('app', 'Serial No.(Current)'),
                    'value' => function ($model) {
                        return strtoupper($model->oldAttributes['machine_sr_no']);
                    },
                ],
                    ['attribute' => 'machine_sr_no',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        echo Html::hiddenInput('complaint_sr_no', 'INSTALLATION', ['id' => 'INSTALLATION']);
                        echo Html::hiddenInput('selected_sr_no', $model->machine_sr_no, ['id' => $index . '_machine_sr_no_selected']);
                        return Html::activeHiddenInput($model, '[' . $index . ']complaint_detail_code', ['value' => $model->complaint_detail_code]) . '<span class=\'machine_sr_no_class\'>' . Yii::$app->dropdown->productSerialNo($model, $form, 'tblcomplaintdetail-' . $index . '-machine_code,tblcomplaint-party_code,tblcomplaint-project_code,INSTALLATION,' . $index . '_machine_sr_no_selected', '[' . $index . ']machine_sr_no', false, false, '', 'fa fa-user fa-1halfx text-muted', 'Select Serial', $model->machine_sr_no, true) . '</span>';
                    },
                ],
                    ['label' => 'Warranty Status',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']warranty_period')->textInput(['class' => 'form-control', 'disabled' => TRUE])->label(FALSE);
                    },
                ],
                    ['label' => 'Warranty Period',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']warranty_remain')->textInput(['class' => 'form-control', 'disabled' => TRUE])->label(FALSE);
                    },
                ],
                    ['attribute' => 'complaint_resolved_type',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        if (empty($model->complaint_resolved_type) && count($model->tblComplaintTransaction) > 0) {
                            $model->complaint_resolved_type = Yii::$app->general->getGeneralMasterCode('complaint_resolve_type', 'Replace');
                        }
                        return Yii::$app->dropdown->generalMaster('complaint_resolve_type', $model, $form, '[' . $index . ']complaint_resolved_type', '', 'col-md-12 comp_resolve_type padding-left-0 padding-right-0 ', false, 'complaint_resolved_type');
                    },
                ],
                    ['attribute' => 'status_datetime',
                    'format' => 'raw',
                    'label' => Yii::t('app', 'Date'),
                    'value' => function ($model, $key, $index) use ($form, $complaint_datetime) {
                        $disable = false;
                        if ($model->complaint_status == Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved')) {
                            $disable = true;
                        } else {
                            $trans = new TblComplaintTransaction();
                            $disable = $trans->getTransactionDetail($model->complaint_detail_code) == 0 ? false : true;
                        }
                        $model->resolve_time = !empty($model->resolve_time) ? $model->resolve_time : $model->status_datetime;
                        $model->status_datetime = Yii::$app->controls->view_date($model->status_datetime);
                        return Yii::$app->controls->date($model, $form, '[' . $index . ']status_datetime', 'form-control-wrapper ml5 form-group col-md-4 tblcomplaintdetail-' . $model->complaint_detail_code . '-status_datetime', true, true, $disable, true, false, false, '', '', $complaint_datetime)->label(false);
                    },
                ],
                    ['attribute' => 'resolve_time',
                    'format' => 'raw',
                    'label' => Yii::t('app', 'Time'),
                    'value' => function ($model, $key, $index) use ($form) {
                        $disable = false;
                        if ($model->complaint_status == Yii::$app->general->getGeneralMasterCode('complaint_status', 'Resolved')) {
                            $disable = true;
                        } else {
                            $trans = new TblComplaintTransaction();
                            $disable = $trans->getTransactionDetail($model->complaint_detail_code) == 0 ? false : true;
                        }
                        $model->resolve_time = Yii::$app->controls->view_time($model->resolve_time);
                        return Yii::$app->controls->maskInput($model, $form, '[' . $index . ']resolve_time', 'width-60 input_min_width_auto pl0 time_' . $model->complaint_detail_code, '99:99', false, '', $disable);
                    },
                ],
                    ['attribute' => 'physical_damage',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']physical_damage')->checkbox(['class' => 'ml5 mt6', 'label' => false]);
                    },
                ],
                    ['attribute' => 'amount',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']amount')->textInput(['value' => $model->amount, 'class' => 'form-control number_input',])->label(FALSE);
                    },
                ],
                    ['attribute' => 'received',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']received')->checkbox(['class' => 'ml5 mt6', 'label' => false]);
                    },
                ],
                    ['attribute' => 'remarks',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']remarks')->textInput(['value' => $model->remarks, 'class' => 'form-control',])->label(FALSE);
                    },
                ],
                    ['attribute' => 'qc_remarks',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']qc_remarks')->textInput(['value' => $model->qc_remarks, 'class' => 'form-control',])->label(FALSE);
                    },
                ],
            ];

            $grid_option = [
                'id' => 'complaint-detail-grid',
                'attributes' => $attribute,
                'active_column' => false,
                'pjax' => true,
                'actions' => [
                    'transaction-detail' => function ($url, $model) {
                        $resolveType = Yii::$app->general->getGeneralMasterName($model->complaint_resolved_type);
                        $class = strtolower($resolveType) == 'replace' ? '' : 'disabled_div';
//                        $class = strtolower($model->complaint_resolved_type) == 'replace' ? '' : 'disabled_div';
                        $class .= ' edit_' . $model->complaint_detail_code . ' ';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'class' => 'view-transaction ' . $class, 'data-original-title' => 'Add/Edit Spare', 'data-val' => $model->complaint_detail_code];
                        return GhostHtml::a_alert('<i class="glyphicon glyphicon-pencil"></i>', ['/complaint/tbl-complaint/detail-transaction', 'id' => $model->complaint_detail_code], $options);
                    },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $model, $grid_option, FALSE, FALSE, FALSE);
            ?>
            <div class="form-group">
                <?=
                Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-primary', 'button' => 'save', 'value' => 'update', 'name' => 'update'])
                ?>
                <?=
                Html::submitButton(Yii::t('app', 'Update and Mail'), ['class' => 'btn btn-primary', 'button' => 'save', 'value' => 'update_and_mail', 'name' => 'update'])
                ?>
                <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
<div id='transaction_view'>

</div>
<?php
$script = "$(document).ready(function(){
       
    var setNewSrNo = '';
    var setNewGrepNo = '';
    $(document).on('click','.view-transaction',function(e){
    var id= $(this).attr('data-val');
  ViewTransaction(id);
    });
    function ViewTransaction(code){
        setNewSrNo = '';
        setNewGrepNo = '';
        var err = '';
        if(code != ''){
        var machine_code = $('.machine_'+code+' select').val();
        var user_code = $('.user_'+code+' select').val();
        var status_date = $('.tblcomplaintdetail-'+code+'-status_datetime').val();
        if(!status_date){
            err += 'Status date must not be blank.<br/>';
        }
        var status_time = $('.time_'+code+' input').val();
        if(!status_time){
            err += 'Status time must not be blank.<br/>';
        }
        if(err == ''){
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/complaint/tbl-complaint/detail-transaction']) . "',
                data: {'id' : code, 'machine_code' : machine_code,'user_code':user_code,'status_date':status_date,'status_time':status_time},
                beforeSend:function(data) {
                $('#loadercontent').show();
                $('#pageloader').show();
                },
                success: function(data) {
                  $('#transaction_view').html(data);
                   $('#DetailTransactionViewModal').modal('toggle');              
                   $('#loadercontent').hide();
                   $('#pageloader').hide();                                                                  
                },
                error: function(data) {  
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        }
        else{
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
        }
    }
});

 $(document).on('click','.edit_transaction',function(e){
            setNewSrNo = '';
            setNewGrepNo = '';
            $('.field-new_sr_no_input').show();
            $('#pageloader').show();
            $('#loadercontent').show();
            var complaint_transaction_code= $(this).attr('data-complaint_transaction_code');
            var user_code=  $('#tblcomplaintdetail-user_code').val();
            $.ajax({
                type: 'post',
                url: '" . Url::to(['get-transaction-record']) . "',
                data:{'complaint_transaction_code':complaint_transaction_code,'user_code':user_code},
                success: function(data) {
                    if(data.status == 'success'){
                        $('#tblcomplaintdetail-machine_code').val(data.machine_code);
                        $('#tblcomplaintdetail-user_code').val(data.user_code);
                        $('#tblcomplainttransaction-product_code').val(data.complaint_transaction_data.product_code);
                        $('#tblcomplainttransaction-product_code').trigger('change');
                        $('#tblcomplainttransaction-product_code').trigger('select2:select');  
                        $('#tblcomplainttransaction-product_code').prop('readonly', true).addClass('none-pointer-event')
                        $('#tblcomplainttransaction-old_sr_no').val(data.complaint_transaction_data.old_sr_no);
                        $('#tblcomplainttransaction-old_sr_no').attr('readonly', true);
                        $('#tblcomplainttransaction-old_pass').val(data.complaint_transaction_data.old_pass);
                        $('#tblcomplainttransaction-old_pass').attr('readonly', true);
                        $('#tblcomplainttransaction-new_pass').val(data.complaint_transaction_data.new_pass);
                        $('#tblcomplainttransaction-new_pass').attr('readonly', true);
                        $('#tblcomplainttransaction-complaint_transaction_code').val(data.complaint_transaction_data.complaint_transaction_code);
                        $('.transaction_form input').trigger('blur');
                        setNewSrNo = data.complaint_transaction_data.new_sr_no;
                        setNewGrepNo = data.complaint_transaction_data.new_grep_no;
                        setNewSrNoData();
                        $('#tblcomplainttransaction-new_sr_no').val(setNewSrNo);
//                        $('#tblcomplainttransaction-new_sr_no').trigger('change');
//                        $('#tblcomplainttransaction-new_sr_no').trigger('select2:select');
                        $('.field-tblcomplainttransaction-new_sr_no').hide();
                        $('#new_sr_no_input').val(setNewSrNo);
                        $('#new_sr_no_input').attr('readonly', true);
                        $('#tblcomplainttransaction-old_grep_no').val(data.complaint_transaction_data.old_grep_no);
                        $('#tblcomplainttransaction-old_grep_no').attr('readonly', true);
//                        $('#tblcomplainttransaction-new_grep_no').val(data.complaint_transaction_data.new_grep_no);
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
        
        $(document).on('click','.delete_txn',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            $('tr').removeClass('delete_txn_row');
            $(this).closest('tr').addClass('delete_txn_row');
            var complaint_transaction_code= $(this).attr('data-complaint_transaction_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['delete-transaction-record']) . "',
                data:{'id':complaint_transaction_code},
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
        
        $(document).on('change','.comp_resolve_type select',function(e){
             $('tr').removeClass('changeCompResolveType');
                var select_id = $(this).attr('id');
                var select_opt = $('#'+select_id+' option:selected').text().toLowerCase();
                $(this).closest('tr').addClass('changeCompResolveType');
                if(select_opt == 'replace') {
                    $('tr.changeCompResolveType .view-transaction').removeClass('disabled_div');
                } else {
                    $('tr.changeCompResolveType .view-transaction').addClass('disabled_div');
                }
        });
         $(document).on('change','span.machine_sr_no_class select', function() { 
        var tr_key = $(this).closest('tr').attr('data-key');
        $('#tblcomplaintdetail-'+tr_key+'-warranty_period').val('');
        $('#tblcomplaintdetail-'+tr_key+'-warranty_remain').val('');
           setWarranty(tr_key);
        });
        function setWarranty(tr_key){
        var machine_sr_no = $('#tblcomplaintdetail-'+tr_key+'-machine_sr_no').val();
        var machine_code = $('#tblcomplaintdetail-'+tr_key+'-machine_code').val();
        var complaint_code = $('#tblcomplaint-complaint_code').val();
         
        if(machine_sr_no !='' && machine_code != '' && machine_code != null && machine_code != undefined && complaint_code != '' && machine_sr_no != undefined){
             $.ajax({
            type: 'post',
            url:'" . Url::to(['get-warranty-period']) . "',
            data: {'machine_sr_no':machine_sr_no,'machine_code':machine_code,'complaint_code':complaint_code},
            success: function(data) {                                        
                var obj = $.parseJSON(data);
                if (obj.status == 'success')
                {
                    $('#tblcomplaintdetail-'+tr_key+'-warranty_period').val(obj.data);
                    $('#tblcomplaintdetail-'+tr_key+'-warranty_remain').val(obj.tilldata);
                }else{
                 bootbox.alert('<div class=\'row\'><div class=\'col-sm-12\'><div class=\'bg-info\'><i class=\'fa fa-info\'></i></div><span>" . Yii::t('app', 'Warranty Period And Remain not available.') . "</span></div></div>', function(result){
                 setTimeout(function(){
                   $('#tblmilkcollection-member').focus();},100);
                    }); 
                    $('#tblcomplaintdetail-'+tr_key+'-warranty_period').val('');
                    $('#tblcomplaintdetail-'+tr_key+'-warranty_remain').val('');
                }
            },
            error:function(data){
		
	    }
	});
        }
    }  
    function setNewSrNoData(){
        $( document ).ajaxSuccess(function( event, request, settings ) {
            var checkUrl = '" . Url::to(['/inventory/tbl-material-stock/get-serial-no']) . "';
            if(checkUrl == settings.url) {
                var srNo = $('#tblcomplainttransaction-new_sr_no').val();
                if(srNo == undefined || srNo == '' || srNo == null) {
                    $('#tblcomplainttransaction-new_sr_no').val(setNewSrNo);
                    if($('#tblcomplainttransaction-new_sr_no').val() == null) {
                        $('#tblcomplainttransaction-new_sr_no').val('');
                    }
                    $('#tblcomplainttransaction-new_sr_no').trigger('select2:select');
                }
            }
            var checkUrlGrep = '" . Url::to(['/complaint/tbl-complaint/get-grep-no-list']) . "';
            if(checkUrlGrep == settings.url) {
                var grepNo = $('#tblcomplainttransaction-new_grep_no').val();
                if(grepNo == undefined || grepNo == '' || grepNo == null) {
                    $('#tblcomplainttransaction-new_grep_no').val(setNewGrepNo);
                    if($('#tblcomplainttransaction-new_grep_no').val() == null) {
                        $('#tblcomplainttransaction-new_grep_no').val('');
                    }
                    $('#tblcomplainttransaction-new_grep_no').trigger('select2:select');
                }
            }
        });
    }

//   $(document).on('change','#tblcomplainttransaction-new_sr_no', function() {
//        $( document ).ajaxSuccess(function( event, request, settings ) {
//            var srNo = $('#tblcomplainttransaction-new_sr_no').val();
//            if(srNo == undefined || srNo == '' || srNo == null) {
//                $('#tblcomplainttransaction-new_sr_no').val(setNewSrNo);
//                if($('#tblcomplainttransaction-new_sr_no').val() == null) {
//                    $('#tblcomplainttransaction-new_sr_no').val('');
//                }
////                $('#tblcomplainttransaction-new_sr_no').trigger('select2:select');
//            }
//        });
////        $('#tblcomplainttransaction-new_grep_no').val('');
////            setNewGrepsNo();
//    });
    $(document).on('change','span.machine_change_class select', function() { 
    var tr_key = $(this).closest('tr').attr('data-key');
        setComplaintType(tr_key);
    });
     function setComplaintType(tr_key){
         
         var machine_code = $('#tblcomplaintdetail-'+tr_key+'-machine_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplaintdetail-'+tr_key+'-complaint_type').val(obj.complaint_type);
                        $('#tblcomplaintdetail-'+tr_key+'-complaint_type').trigger('change');  
                    }else{
                        $('#tblcomplaintdetail-'+tr_key+'-complaint_type').val('');
                        $('#tblcomplaintdetail-'+tr_key+'-complaint_type').trigger('change');  
                    }
                },
                error:function(data){

                }
            });
        }
    
    }
     function setNewGrepsNo(){
        var sr_no = $('#tblcomplainttransaction-new_sr_no').val();
        var product = $('#tblcomplainttransaction-product_code').val();
        var user = $('#tblcomplaintdetail-user_code').val();
        if(sr_no != '' && sr_no != null && sr_no != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['get-grep-no']) . "',
                data: {'sr_no':sr_no,'product':product,'user':user},
                success: function(data) {  
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplainttransaction-new_grep_no').val(obj.grep_no);
                    }else{
                        $('#tblcomplainttransaction-new_grep_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }
    }
";



$this->registerJs($script, View::POS_END, 'detail-transaction-script');
?>