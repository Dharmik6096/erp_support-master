<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\detail\DetailView;
use yii\widgets\ActiveForm;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use zainiafzan\widget\Dropzone;

$tripDetailTxnClass = $model->is_visited ? 'allow_txn' : 'allow_txn disabled_div';
$allowChangeVistedFlag = '';
$this->title = Yii::t('app', 'Trip Details');
?>

<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1> <?= $this->title ?></h1>
        </div>
        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                    [
                    'columns' => [
                            ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . $model->getPartyName() . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'from_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('from_date') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_date') . '</span><br/>' . Yii::$app->controls->view_date($model->from_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'to_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('to_date') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_date') . '</span><br/>' . Yii::$app->controls->view_date($model->to_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'priority',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('priority') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('priority') . '</span><br/>' . Yii::$app->general->getforeignkey($model->priorityType, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'substitute',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('substitute') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('substitute') . '</span><br/>' . Yii::$app->general->getforeignkey($model->user, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'is_visited',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('is_visited') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('is_visited') . '</span><br/>' . ($model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'purpose',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('purpose') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('purpose') . '</span><br/>' . $model->purpose . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'region_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('region_code') . '"><i class="fa fa-sort-amount-asc fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('region_code') . '</span><br/>' . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'travelling_mode',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('travelling_mode') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('travelling_mode') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ]
        ])
        ?>
    </div>
</div>

<div class="block shadow-z-1 paddingview hide_search_filter hide_kv-panel-before panel">
    <div class="block-title mb0"><h2>Add MOM</h2></div> 
    <?php
    $form = ActiveForm::begin([
                'options' => [
                    'id' => 'save_trip_transaction_form',
                    'field-class' => 'form-group col-sm-3'
                ],
                'validateOnBlur' => false,
                'errorCssClass' => 'error',
//                                        'fieldConfig' => [
//                                            'errorOptions' => ['class' => 'help-block'],
//                                            'options' => ['class' => 'form-group col-sm-3 ', 'id' => 'create_trip_detail_transaction'],
//                                        ],
    ]);
    ?>
    <div class="form clearfix pb10 trip_transaction_form panel-body pd0 word_break_td">
        <!--<h4 class="pl5 form_section_header">Trip Transaction</h4>-->
        <?php // $tripDetailTxnClass  ?>
        <div class="col-md-2 mt15 label-mb0">
            <?= $form->field($model, 'is_visited', ['options' => ['class' => 'form-group col-sm-11'], 'template' => '{label}<div class="check-box">{input}</div>{error}{hint}',])->checkbox() ?>
        </div>
        <div class="col-md-10 mt15 label-mb0">
            <?php
            echo $form->field($model, 'remarks', ['options' => ['class' => ''],
                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
            ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required']);
            ?>
        </div>
        <div class="col-sm-12 padding-left-0 padding-right-0 mt15 label-mb0 reset_inputs <?= $tripDetailTxnClass ?>">
            <div class="col-sm-12 padding-left-0 padding-right-0">
                <div class="col-md-3">
                    <?= Yii::$app->controls->date($transactionModel, $form, 'meeting_date', 'form-control-wrapper form-group col-md-4', true, false, false, true, false, false, $transactionModel->getAttributeLabel('meeting_date'))->label(false); ?>
                </div>

                <div class="col-sm-3">
                    <?php
                    echo Yii::$app->controls->maskInput($transactionModel, $form, 'time', 'col-md-6 pl0', '99:99', false, $transactionModel->getAttributeLabel('time'));
                    ?>

                    <?php
                    echo Yii::$app->controls->maskInput($transactionModel, $form, 'to_time', 'col-md-6 pl0', '99:99', false, $transactionModel->getAttributeLabel('to_time'));
                    ?>
                </div>
                <?php
                echo $form->field($transactionModel, 'location_detail', ['options' => ['class' => 'col-md-6'],
                    'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                ])->textInput(['placeholder' => $transactionModel->getAttributeLabel('location_detail'), 'class' => 'form-control floating-label required']);

                echo $form->field($transactionModel, 'purpose', ['options' => ['class' => 'col-md-12'],
                    'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                ])->textInput(['placeholder' => $transactionModel->getAttributeLabel('purpose'), 'class' => 'form-control floating-label required']);
                ?>
            </div>
            <div class="col-sm-12 padding-left-0 padding-right-0">
                <div class="col-sm-11 trip_participants_area  padding-left-0 padding-right-0 mt15 label-mb0">
                    <?php
                    echo $form->field($participantModel, 'contact_person', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $participantModel->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required']);

                    echo $form->field($participantModel, 'designation', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="gi  gi-group fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $participantModel->getAttributeLabel('designation'), 'class' => 'form-control floating-label required']);

                    echo $form->field($participantModel, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $participantModel->getAttributeLabel('mobile_no'), 'class' => 'form-control floating-label required']);

                    echo $form->field($participantModel, 'email', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $participantModel->getAttributeLabel('email'), 'class' => 'form-control floating-label required']);
                    ?>
                </div>
                <div class="col-md-1">
                    <div class="mt22" >
                        <?php
                        $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_participants'];
                        echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                        ?>                                            
                    </div>
                </div>
                <div class="col-sm-12">
                    <table class="participants_table table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 m-0-auto br-s-eee bt0">
                        <thead>
                            <tr>
                                <th><?= $participantModel->getAttributeLabel('contact_person') ?></th>
                                <th><?= $participantModel->getAttributeLabel('designation') ?></th>
                                <th><?= $participantModel->getAttributeLabel('mobile_no') ?></th>
                                <th><?= $participantModel->getAttributeLabel('email') ?></th>
                                <th><?= Yii::t('app', 'Action') ?></th>
                            </tr>
                        </thead>
                        <tbody class="append_participants">

                        </tbody>
                    </table>
                </div>
            </div>
            <?= Html::activeHiddenInput($transactionModel, 'trip_transaction_code'); ?>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-12 padding-left-0 padding-right-0 mt10 <?= $tripDetailTxnClass ?>">
            <!--            <div class="block-title col-sm-12 mt10 padding-left-0 padding-right-0">
                            <h2>Add MOM</h2>
                        </div>-->
            <div class="col-sm-11 mt15 label-mb0">
                <div class="col-sm-4 padding-left-0 ">
                    <?php
                    echo $form->field($txnDetailModel, 'mom', ['options' => ['class' => ''],
                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $txnDetailModel->getAttributeLabel('mom'), 'class' => 'form-control floating-label required']);
                    ?>
                </div>
                <div class="col-sm-4 padding-left-0 ">
                    <?php
                    echo $form->field($txnDetailModel, 'responsibility', ['options' => ['class' => ''],
                        'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $txnDetailModel->getAttributeLabel('responsibility'), 'class' => 'form-control floating-label required']);
                    ?>
                    <?= Html::activeHiddenInput($txnDetailModel, 'trip_transaction_detail_code'); ?>
                </div>
                <?= Yii::$app->dropdown->OrganizationUserWithoutRls($txnDetailModel, $form, 'action_taken_by', 'Select ' . $txnDetailModel->getAttributeLabel('action_taken_by'), 'fa fa-user fa-1halfx text-muted', 'form-group col-md-4 padding-right-0 ', false, false); ?>

                <?php // $form->field($model, 'meeting_note')->textInput() ?>
                <?= Html::activeHiddenInput($model, 'trip_detail_code'); ?>
                <?= Html::activeHiddenInput($model, 'trip_code'); ?>
            </div>
            <div class="col-md-1">
                <div class="mt22" >
                    <?php
                    $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_meeting_note'];
                    echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                    ?>                                            
                </div>
            </div>
            <div class="col-sm-12">
                <table class="meeting_notes_table table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 m-0-auto br-s-eee bt0">
                    <thead>
                        <tr>
                            <th><?= $txnDetailModel->getAttributeLabel('mom') ?></th>
                            <th><?= $txnDetailModel->getAttributeLabel('responsibility') ?></th>
                            <th><?= $txnDetailModel->getAttributeLabel('action_taken_by') ?></th>
                            <th><?= Yii::t('app', 'Action') ?></th>
                        </tr>
                    </thead>
                    <tbody class="append_meeting_notes">

                    </tbody>
                </table>
            </div>
        </div>

        <?= Html::activeHiddenInput($transactionModel, 'trip_detail_code'); ?>
        <?= Html::activeHiddenInput($transactionModel, 'trip_code'); ?>
        <?= Html::hiddenInput('file_name', '', ['id' => 'file_name', 'class' => 'form-control file_name', 'placeholder' => Yii::t('app', 'File Name')]) ?>
        <div class="col-md-3 <?= $tripDetailTxnClass ?>">
            <?php
            AjaxSubmitButton::begin([
                'label' => Yii::t('app', 'Add MOM'),
                'id' => 'submit_trip_transaction',
                'ajaxOptions' => [
                    'type' => 'POST',
                    'url' => Url::to(['trip-detail-transaction', 'trip_code' => $model->trip_code, 'org_master_code' => $model->org_master_code]),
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
                                                    $("#submit_trip_transaction").text("Add Trip Trasaction");
                                                    var trip_transaction_code = $("#tbltriptransaction-trip_transaction_code").val();
                                                    var save_msg = "";
                                                    if(trip_transaction_code != "") {
                                                        save_msg = "' . Yii::t('app', 'Trip Transaction Successfully Updated.') . '";
                                                    } else {
                                                        save_msg = "' . Yii::t('app', 'Trip Transaction Successfully Created.') . '";
                                                    }
                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+save_msg+"</div></div>");
                                                    $(".trip_transaction_records").html(data);
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    $(".trip_transaction_form .reset_inputs input").not("#tbltripdetail-meeting_note").val("");
                                                    $(".trip_transaction_form .reset_inputs input").trigger("blur");
                                                    $(".append_meeting_notes").empty();
                                                    $(".append_participants").empty();
                                                    $("#file_name").val("");
                                                    $("#mainDrop").empty();
                                                }
                                             }'),
                    'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                ],
                'options' => ['class' => 'btn btn-primary mt20 create_trip_transaction pull-left',
                    'type' => 'submit'],
            ]);
            AjaxSubmitButton::end();
            ?>
            <p class="mb0 mt15 text-center"><?= Html::a('<i class="fa fa-paperclip"></i>', 'javascript:void(0)', ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary upload_file pull-center', 'title' => Yii::t('app', 'Attachment'), 'data-original-title' => Yii::t('app', 'Attachment'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-val' => $txnDetailModel->trip_transaction_detail_code, 'data-trip_transaction_detail_code' => $txnDetailModel->trip_transaction_detail_code]) ?></p>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
<div class="modal modal-default fade" id="attachmentModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close close-import" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo Yii::t('app', 'Attach File'); ?></h4>
            </div>
            <div class="modal-body import_area dropzone_height_130">
                <?=
                Dropzone::widget([
                    'id' => 'mainDrop',
                    'options' => [
                        'acceptedMimeTypes' => ".jpg, .png, .jpeg, .txt, .xlsx, .xls, .pdf, .csv, .zip, .doc, .docx, .ppt",
                        'url' => Url::to(['save-attachement']),
                        'addRemoveLinks' => true,
                        'autoDiscover' => false,
                        'maxFiles' => 1,
                    ],
                    'clientEvents' => [
                        'success' => "function( file, response ){
                                        var data=$.parseJSON(response); 
                                        if(data.status=='success'){
                                            $('#file_name').val(data.msg);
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
    </div>
</div>
<div class="block shadow-z-1 paddingview hide_search_filter hide_kv-panel-before kartik-grid-view-form-fields">
    <div class="block-title"><h2>MOM</h2></div> 
    <div class="trip_transaction_records">
        <?=
        $this->render('trip_transaction_grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actions' => true
        ]);
        ?>
    </div>
</div>

