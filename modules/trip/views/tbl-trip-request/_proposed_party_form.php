<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\helpers\Url;
use yii\web\JsExpression;
?>
<div class="modal modal-default fade" id="proposedPartyForm" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= 'Create Proposed Party' ?></h4>
            </div>
            <div class="block shadow-z-1 paddingview search-filters">
                <div class="row panel-body">
                    <?php
                    $form = ActiveForm::begin([
                                'validateOnBlur' => FALSE,
                                'enableAjaxValidation' => true,
                                'validateOnChange' => false,
                                'errorCssClass' => 'error',
                                'fieldConfig' => [
                                    'errorOptions' => ['class' => 'help-block'],
                                    'options' => ['class' => 'form-group col-md-12 ', 'id' => 'create_proposed_party'],
                                ],
                    ]);
                    ?>

                    <?=
                    $form->field($model, 'organisation_name', ['options' => ['class' => 'col-md-6'],
                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $model->getAttributeLabel('organisation_name'), 'class' => 'form-control floating-label required'])
                    ?>
                    <?=
                    $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-6'],
                        'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required'])
                    ?>
                    <?=
                    $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-6'],
                        'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control floating-label required'])
                    ?>
                    <?=
                    $form->field($model, 'email', ['options' => ['class' => 'col-md-6'],
                        'template' => '<div class="detail-icon "><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control floating-label required'])
                    ?>

                    <?= Html::hiddenInput('p_org_master_code', 228, ['id' => 'p_org_master_code']); ?>
                    <?= Yii::$app->dropdown->dropdown('party', $model, $form, 'gi mdi-action-account-balance fa-1halfx  text-muted', 'form-group col-md-6', $model->getAttributeLabel('nearest_branch'), false, 'nearest_branch'); ?>
                    <?php // Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'p_org_master_code', 'form-group col-md-6', FALSE, 'nearest_branch', '', false, 'gi mdi-action-account-balance fa-1halfx  text-muted', Yii::t('app', 'Select Branch')); ?>
                    <?= Yii::$app->dropdown->depend_dropdown('branch_region', $model, $form, 'tblproposedparty-nearest_branch', 'form-group col-md-6', FALSE, 'region_code', '', false, 'gi mdi-action-account-balance fa-1halfx  text-muted', Yii::t('app', 'Select Region')); ?>


                    <div class="col-md-12 mt15 pb0 pt0 left_text text">
                        <?php
                        AjaxSubmitButton::begin([

                            'label' => Yii::t('app', 'Save'),
                            'id' => 'submit_proposed_party',
                            'ajaxOptions' => [
                                'type' => 'POST',
                                'url' => Url::to(['create-proposed-party']),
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
                                                    var save_msg = "";
                                                    save_msg = "' . Yii::t('app', 'Proposed Party Successfully Created.') . '";
                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+save_msg+"</div></div>");
                                                    $(\'#loadercontent\').hide();
                                                    $(\'#pageloader\').hide();
                                                    $("#proposedPartyForm input").val("");
                                                    $("#proposedPartyForm select").val("");
                                                    $("#proposedPartyForm").modal("toggle");
                                                    $("#changeOrgDropdown").trigger("change");
                                                }
                                             }'),
                                'error' => new JsExpression('function(){
//                                                                    $("#proposedPartyForm").modal("toggle");
                                                             }'),
                            ],
                            'options' => ['class' => 'btn btn-primary create_trip_detail',
                                'type' => 'submit'],
                        ]);
                        AjaxSubmitButton::end();
                        ?>
                    </div>
                    <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>
    </div>
</div>

