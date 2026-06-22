<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\helpers\Url;
use yii\web\JsExpression;

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$detailCreateClass = $type == 'create' ? 'disabled_div' : '';
$btnLabel = $type == 'create' ? 'Save' : 'Update';
$userId = Yii::$app->session->get('UserCode');
$sp_name = 'sp_portal_trip_advance_and_expense_amount';
$output = \Yii::$app->general->getSpData($sp_name, [$userId]);
$advanceAmt = !empty($output[0]['advance_amount']) ? $output[0]['advance_amount'] : '0.00';
$expAmt = !empty($output[0]['expense_amount']) ? $output[0]['expense_amount'] : '0.00';
$allowChange = empty($model->data_lock) ? true : false;
$appendClass = $allowChange ? '' : ' disabled_div ';
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="<?= $class ?>" id="<?= $id ?>" style="">
                <div class="panel-body">
                    <div class="row <?= $appendClass ?>">  
                        <div class="col-md-12 pb8 padding-left-0 padding-right-0">
                            <div class="col-md-12">
                                <b>Total Advance:</b> <?= $advanceAmt; ?>
                            </div>
                            <div class="col-md-12">
                                <b>Total Expense:</b> <?= $expAmt; ?>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <?php
                            $form = ActiveForm::begin([
                                        'validateOnBlur' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12', 'id' => 'create_trip_request'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix form_section">
                                <h4 class="pl5 form_section_header">Trip Request</h4>
                                <div class="col-sm-3">
                                    <?php // Yii::$app->controls->date($model, $form, 'from_date', 'form-control-wrapper form-group col-md-3', false, date('d-m-Y'), false, true, false, false, $model->getAttributeLabel('from_date'))->label(false); ?>
                                    <?= Yii::$app->controls->date($model, $form, 'from_date', 'form-control-wrapper form-group col-md-3', false, false, false, true, false, false, $model->getAttributeLabel('from_date'))->label(false); ?>
                                </div>
                                <div class="col-sm-3">
                                    <?php // Yii::$app->controls->date($model, $form, 'to_date', 'form-control-wrapper form-group col-md-3', false, date('d-m-Y'), false, true, false, false, $model->getAttributeLabel('to_date'))->label(false); ?>
                                    <?= Yii::$app->controls->date($model, $form, 'to_date', 'form-control-wrapper form-group col-md-3', false, false, false, true, false, false, $model->getAttributeLabel('to_date'))->label(false); ?>
                                </div>
                                <?php // Yii::$app->dropdown->dropdown('region', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('region_code'), false, 'region_code'); ?>
                                <?= Yii::$app->dropdown->generalMaster('trip_region', $model, $form, 'region_code', 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', false, 'region_code'); ?>
                                <?= Yii::$app->dropdown->generalMaster('expense_sub_type', $model, $form, 'travelling_mode', 'gi gi-user fa-1halfx text-muted', 'col-md-3', false, '', 'master_code', [], true, ['expense_type'], ['travell', 'travel']); ?>
                                <?= Yii::$app->dropdown->generalMaster('trip_purpose', $model, $form, 'purpose', 'gi gi-user fa-1halfx text-muted', 'col-md-3'); ?>
                                <?=
                                $form->field($model, 'budget_amount', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('budget_amount'), 'class' => 'form-control floating-label required'])
                                ?>                               
                                <?=
                                $form->field($model, 'advance_amount', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('advance_amount'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Html::hiddenInput('org_master_codes', '4120,4121,4129', ['id' => 'org_master_codes']); ?>
                                <?= Html::hiddenInput('employee_filter', true, ['id' => 'employee_filter']); ?>
                                <?= Html::hiddenInput('checkRls', false, ['id' => 'checkRls']); ?>
                                <?= Yii::$app->dropdown->orgUser($model, $form, 'org_master_codes,employee_filter,checkRls', 'approval_authority', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select ' . $model->getAttributeLabel('approval_authority'), true); ?>

                                <?= Yii::$app->dropdown->OrganizationUserWithoutRls($subord_model, $form, 'user_code', 'Select ' . $subord_model->getAttributeLabel('user_code'), 'fa fa-user fa-1halfx text-muted', 'form-group col-md-6', false, false, FALSE, TRUE); ?>

                                <?= Html::activeHiddenInput($model, 'trip_code'); ?>
                                <div class="col-md-3">
                                    <?php
                                    if ($allowChange) {
                                        AjaxSubmitButton::begin([
                                            'label' => Yii::t('app', $btnLabel),
                                            'id' => 'submit_trip_request',
                                            'ajaxOptions' => [
                                                'type' => 'POST',
                                                'url' => Url::to(['create']),
                                                'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                    $('#loadercontent').show();
                                                                    $('#pageloader').show();
                                                            }"),
                                                'success' => new JsExpression('function(data){  
//                                                console.log(data.status);
//                                                console.log(data.trip_code);
                                                                    if (data.status == "success"){
                                                                        $("#tbltriprequest-trip_code").val(data.trip_code);
                                                                        $("#tripCodeForFinalize").val(data.trip_code);
                                                                        $("#tbltripdetail-trip_code").val(data.trip_code);
                                                                        $(\'#loadercontent\').hide();
                                                                        $(\'#pageloader\').hide();
                                                                        $("div.help-block").remove();
                                                                        bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+data.message+"</div></div>");
                                                                        $(".create_trip_request").text("UPDATE");
                                                                        $(".disabled_div").removeClass("disabled_div");
                                                                        $(".class_disable").addClass("disabled_div");
                                                                        $("#tbltripdetail-region_code").val($("#tbltriprequest-region_code").val());
                                                                        $("#tbltripdetail-travelling_mode").val($("#tbltriprequest-travelling_mode").val());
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
                                            'options' => ['class' => 'btn btn-primary create_trip_request',
                                                'type' => 'submit'],
                                        ]);
                                        AjaxSubmitButton::end();
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="form-group">

                            </div>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                    <?php if ($allowChange) { ?>
                        <div class="row mt20 trip_detail_section <?= $detailCreateClass ?>  <?= $appendClass ?>">  
                            <div class="col-md-12">
                                <?php
                                $form = ActiveForm::begin([
                                            'validateOnBlur' => FALSE,
                                            'enableAjaxValidation' => true,
                                            'validateOnChange' => false,
                                            'errorCssClass' => 'error',
                                            'fieldConfig' => [
                                                'errorOptions' => ['class' => 'help-block'],
                                                'options' => ['class' => 'form-group col-md-12 ', 'id' => 'create_trip_detail'],
                                            ],
                                ]);
                                ?>
                                <div class="form clearfix form_section">
                                    <h4 class="pl5 form_section_header">Trip Detail</h4>
                                    <div class="col-sm-3">
                                        <?= Yii::$app->controls->date($detail_model, $form, 'from_date', 'form-control-wrapper form-group col-md-3', false, false, false, true, false, false, $detail_model->getAttributeLabel('from_date'))->label(false); ?>
                                    </div>
                                    <div class="col-sm-3">
                                        <?= Yii::$app->controls->date($detail_model, $form, 'to_date', 'form-control-wrapper form-group col-md-3', false, false, false, true, false, false, $detail_model->getAttributeLabel('to_date'))->label(false); ?>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="trip_detail_form">
                                        <div class="col-md-3 padding-left-0 padding-right-0">
                                            <?php
                                            echo Html::hiddenInput('changeOrgDropdown', true, ['id' => 'changeOrgDropdown']);
                                            echo Yii::$app->dropdown->partyList($detail_model, $form, 'changeOrgDropdown', 'org_master_code', false, false, 'form-group col-sm-11 pr5 ', 'fa fa-user fa-1halfx text-muted', 'Select Organization', true);
                                            ?>
                                            <?php // Yii::$app->dropdown->orgDropdown($detail_model, $form, 'org_master_code', $detail_model->getAttributeLabel('org_master_code'), 'fa fa-group fa-1halfx text-muted', 'form-group col-md-10', false, false, 'ORGANIZATION_TYPE', 'PARTY', true); ?>
                                            <div class="col-md-1 padding-right-0 m0 padding-left-0 ">
                                                <div class="mt15" >
                                                    <?php
                                                    $options = ['title' => 'Add Proposed Party', 'data-original-title' => "Add Proposed Party", 'class' => 'btn  ml0 margin0_10 pd0', 'id' => 'add_party', 'data-toggle' => "tooltip"];
                                                    echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['/trip/tbl-trip-request/create-proposed-party'], $options)
                                                    ?>                                            
                                                </div>
                                            </div>
                                        </div>

                                        <?=
                                        $form->field($detail_model, 'purpose', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="glyphicon glyphicon-question-sign fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $detail_model->getAttributeLabel('purpose'), 'class' => 'form-control floating-label required'])
                                        ?>
                                        <?= Yii::$app->dropdown->generalMaster('trip_region', $detail_model, $form, 'region_code', 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', false, 'region_code'); ?>
                                        <?= Yii::$app->dropdown->generalMaster('expense_sub_type', $detail_model, $form, 'travelling_mode', 'gi gi-user fa-1halfx text-muted', 'col-md-3', false, '', 'master_code', [], true, ['expense_type'], ['travell', 'travel']); ?>

                                        <?= Yii::$app->dropdown->generalMaster('trip_priority', $detail_model, $form, 'priority', ' fa fa-sort-amount-asc fa-1halfx text-muted', 'col-md-3'); ?>
                                        <div class="class_disable">                               
                                            <?= Yii::$app->dropdown->OrganizationUserWithoutRls($detail_model, $form, 'substitute', 'Select ' . $detail_model->getAttributeLabel('substitute'), 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false); ?>
                                        </div> 
                                        <?=
                                        $form->field($detail_model, 'remarks', ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $detail_model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                        ?>
                                        <?= Html::activeHiddenInput($detail_model, 'trip_detail_code'); ?>
                                        <?= Html::activeHiddenInput($detail_model, 'trip_code'); ?>
                                        <div class="col-md-3">
                                            <?php
                                            AjaxSubmitButton::begin([
                                                'label' => Yii::t('app', 'Add Trip Detail'),
                                                'id' => 'submit_trip_detail',
                                                'ajaxOptions' => [
                                                    'type' => 'POST',
                                                    'url' => Url::to(['create-trip-detail']),
                                                    'beforeSend' => new JsExpression("function(data){  
                                                        $('#loadercontent').show();
                                                        $('#pageloader').show();
                                                    }"),
                                                    'success' => new JsExpression('function(data){  
//                                                console.log(data.status);
//                                                console.log(data.trip_code);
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
                                                    var trip_detail_code = $("#tbltripdetail-trip_detail_code").val();
                                                    var save_msg = "";
                                                    if(trip_detail_code != "") {
                                                        save_msg = "' . Yii::t('app', 'Trip Detail Successfully Updated.') . '";
                                                    } else {
                                                        save_msg = "' . Yii::t('app', 'Trip Detail Successfully Created.') . '";
                                                    }
                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+save_msg+"</div></div>");
                                                    $(".trip_detail_grid").html(data);
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    $(".trip_detail_form input").not("#tbltripdetail-trip_code").val("");
                                                    $(".trip_detail_form input").trigger("blur");
                                                    $(".trip_detail_form select").val("");
                                                    $(".trip_detail_form #tbltripdetail-substitute").trigger("change");
                                                    $(".trip_detail_form #tbltripdetail-substitute").trigger("select2:select");
                                                    $("#tbltripdetail-is_visited").prop("checked", false);
                                                    $(".class_disable").addClass("disabled_div");
                                                    $("#tbltripdetail-org_master_code").trigger("change");
                                                    $("#tbltripdetail-org_master_code").trigger("select2:select");
                                                    $(".trip_lock").removeClass("disp_none");
                                                }
                                             }'),
                                                    'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                                                ],
                                                'options' => ['class' => 'btn btn-primary create_trip_detail',
                                                    'type' => 'submit'],
                                            ]);
                                            AjaxSubmitButton::end();
                                            ?>
                                        </div>
                                    </div>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=" mt15 hide_search_filter hide_kv-panel-before">

    <div class="block shadow-z-1 paddingview hide_search_filter disp_grid">
        <div class='trip_detail_grid'>
            <?=
            $this->render('trip_detail_grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'actions' => true,
                'tripReqMdel' => $model
            ]);
            ?>
        </div>
        <?php
        $saveLocalClass = empty($model->data_lock) && !empty($model->trip_code) && !empty($dataProvider->getModels()) ? '' : 'disp_none';
        ?>
        <div class="<?= $saveLocalClass ?> trip_lock">
            <?php
            $form = ActiveForm::begin([
                        'validateOnBlur' => true,
                        'errorCssClass' => 'error',
                        'fieldConfig' => [
                            'errorOptions' => ['class' => 'help-block'],
                            'options' => ['class' => 'form-group col-md-12', 'id' => 'trip-data-lock'],
                        ],
            ]);
            ?>
            <?= Html::activeHiddenInput($model, 'trip_code', ['id' => 'tripCodeForFinalize']); ?>
            <div class="col-md-3">
                <?php
                AjaxSubmitButton::begin([
                    'label' => Yii::t('app', 'Save and Lock'),
                    'id' => 'submit_trip_request_data_lock',
                    'ajaxOptions' => [
                        'type' => 'POST',
                        'url' => Url::to(['finalize-trip']),
                        'beforeSend' => new JsExpression("function(data){  
                                                        $('#loadercontent').show();
                                                        $('#pageloader').show();
                                                    }"),
                        'success' => new JsExpression('function(data){  
                                                if (data.status == "error"){
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    var save_msg = "";
                                                    save_msg = "' . Yii::t('app', 'Trip locked Successfully.') . '";
                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+save_msg+"</div></div>");
                                                }else{
//                                                    $(\'#loadercontent\').hide();
//                                                    $(\'#pageloader\').hide();
                                                    window.location="' . \Yii::$app->request->getHostInfo() . '"+data.url;
                                                }
                                             }'),
                        'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                    ],
                    'options' => ['class' => 'btn btn-primary create_trip_details',
                        'type' => 'submit'],
                ]);
                AjaxSubmitButton::end();
                ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    <!--<div id="TripRequestDetailTransactionView"></div>-->
</div>
<div id="TripDetailTransactionView"></div>

<div class="proposedPartyForm">
    <?=
    $this->render('_proposed_party_form', [
        'model' => $partyModel
    ]);
    ?>
</div>
<?php
$script = "
    $(document).on('change','#tbltripdetail-priority', function() {  
    $('#tbltripdetail-substitute').val('');
    $('#tbltripdetail-substitute').trigger('change');
    $('#tbltripdetail-substitutee').trigger('select2:select');
         removeDisable();
    });
    function removeDisable(){
    var prio =  $('#tbltripdetail-priority option:selected').text();
    if(prio == 'Low') {
        $('.class_disable').removeClass('disabled_div');
    } else {
        $('.class_disable').addClass('disabled_div');
    }
}
    var j = 1;
    $(document).ready(function(){
//    console.log('testtest' + j);
    j = j +1;
        $(document).on('click','.edit_trip_detail',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_detail_code= $(this).attr('data-trip_detail_code');
            $.ajax({
                type: 'post',
                url: '" . Url::to(['get-trip-detail-record']) . "',
                data:{'trip_detail_code':trip_detail_code},
                success: function(data) {
                    if(data.status == 'success'){
                        $('#tbltripdetail-org_master_code').val(data.trip_detail_data.org_master_code);
                        $('#tbltripdetail-org_master_code').trigger('change');
                        $('#tbltripdetail-org_master_code').trigger('select2:select');
                        $('#tbltripdetail-from_date').val(data.trip_detail_data.from_date);
                        $('#tbltripdetail-to_date').val(data.trip_detail_data.to_date);
                        $('#tbltripdetail-purpose').val(data.trip_detail_data.purpose);
                        $('#tbltripdetail-priority').val(data.trip_detail_data.priority);
                        $('#tbltripdetail-substitute').val(data.trip_detail_data.substitute);
                        $('#tbltripdetail-trip_detail_code').val(data.trip_detail_data.trip_detail_code);
                        $('#tbltripdetail-trip_code').val(data.trip_detail_data.trip_code);
                        $('#tbltripdetail-substitute').trigger('change');
                        $('#tbltripdetail-substitute').trigger('select2:select');
                        $('#tbltripdetail-remarks').val(data.trip_detail_data.remarks);
                        $('#tbltripdetail-region_code').val(data.trip_detail_data.region_code);
                        $('#tbltripdetail-travelling_mode').val(data.trip_detail_data.travelling_mode);
                        $('.trip_detail_form input').trigger('blur');
                        if(data.trip_detail_data.is_visited == 1) {
                            $('#tbltripdetail-is_visited').prop('checked', true);
                        } else {
                            $('#tbltripdetail-is_visited').prop('checked', false);
                        }
                        $('#submit_trip_detail').text('Update Trip Detail');
                        removeDisable();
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
        
        $(document).on('click','.delete_trip_detail',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            $('tr').removeClass('delete_detail_row');
            $(this).closest('tr').addClass('delete_detail_row');
            var tr_length = $('.trip_detail_grid tbody tr:not(\'.delete_detail_row\') td').length;
            
            var trip_detail_code= $(this).attr('data-trip_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['delete-trip-detail-record']) . "',
                data:{'trip_detail_code':trip_detail_code},
                success: function(data) {
                    if(data.status == 'success'){
                        $('tr.delete_detail_row').remove();
                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>');
                    }
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                    if(tr_length == 0) {
                        $('.trip_lock').addClass('disp_none');
                    }
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
        
        $(document).on('click','.add_trip_detail_txn',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_detail_code= $(this).attr('data-trip_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/tbl-trip-request/trip-detail-transaction']) . "',
                data:{'trip_detail_code':trip_detail_code},
                success: function(data) {     
                    $('#TripDetailTransactionView').html(data);
                    $('#TripDetailTransactionViewModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
        
        
    });
    $(document).on('click','#tbltripdetail-is_visited',function(e){
        if($(this).is(':checked')){
            $('.allow_txn').removeClass('disabled_div');
        } else {
            $('.allow_txn').addClass('disabled_div');
        }
    });
    
    $('#add_party').on('click', function(){
        $('#proposedPartyForm').modal('toggle');
    });
";
$this->registerJs($script, View::POS_END, 'edit-trip-detail-form');
?>