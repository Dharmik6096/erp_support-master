<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
use zainiafzan\widget\Dropzone;

if ($allow_other) {
    $url = Url::to(['create-portal', 'id' => $model->expense_master_code, 'ref_type' => $ref_type, 'ref_code' => $ref_code]);
} else {
    $url = Url::to(['create', 'id' => $model->expense_master_code, 'ref_type' => $ref_type, 'ref_code' => $ref_code]);
}
$readonly = $type == 'create' ? FALSE : TRUE;
$disable_class = $type == 'create' ? '' : 'disabled';
$class = empty($model->expense_master_code) ? '' : 'disabled';
?>
<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="" style="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">
                            <?php
                            $form = ActiveForm::begin([
                                        'options' => ['id' => 'expense-detail-form',
                                        ],
                                        'enableClientValidation' => true,
                                        'validateOnSubmit' => true,
                                        'validateOnBlur' => false,
                                        'validateOnChange' => false,
                            ]);
                            ?>
                            <?php echo $form->errorSummary([$model, $detailModel]); ?>
                            <div class="form clearfix form_section class_disable">
                                <h4 class="pl5 form_section_header">Expense Master</h4>
                                <?= Html::activeHiddenInput($model, 'expense_master_code', ['value' => $model->expense_master_code]) ?>
                                <div class="col-sm-3">
                                    <?= Yii::$app->controls->date($model, $form, 'from_date', 'form-control-wrapper form-group col-md-3 ' . $class, true, false, false, false, false, false, $model->getAttributeLabel('from_date')); ?>
                                </div>
                                <div class="col-sm-3">
                                    <?= Yii::$app->controls->date($model, $form, 'to_date', 'form-control-wrapper form-group col-md-3 ' . $class, true, false, false, false, false, false, $model->getAttributeLabel('to_date')); ?>
                                </div>
                                <?=
                                $form->field($model, 'remarks', ['options' => ['class' => 'col-sm-3 ' . $class],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($model, 'narration', ['options' => ['class' => 'col-sm-3 ' . $class],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('narration'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?php
                                if ($allow_other) {
                                    echo Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']);
                                    echo Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', false, 'org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch');
                                    echo Html::hiddenInput('emp_code', true, ['id' => 'tblexpensemaster-employee_code']);
                                    $depends = 'tblexpensemaster-org_master_code,tblexpensemaster-employee_code';
                                    echo Yii::$app->dropdown->orgUser($model, $form, $depends, 'user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User');
                                }
                                ?>
                            </div>
                            <div class="clearfix"></div>
                            <div class="form clearfix mt20 form_section">
                                <h4 class="pl5 form_section_header">Expense Detail</h4>
                                <?= Yii::$app->dropdown->generalMaster('expense_type', $detailModel, $form, 'expense_type', 'fa fa-cog fa-1halfx text-muted', 'reset_field col-md-3'); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('general', $detailModel, $form, 'tblexpensedetail-expense_type', 'form-group reset_field col-md-3', false, 'expense_sub_type', '', FALSE, 'fa fa-cog fa-1halfx text-muted'); ?>
                                <?=
                                $form->field($detailModel, 'value1', ['options' => ['class' => 'col-sm-3 val1_hide reset_field'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('value1'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($detailModel, 'value2', ['options' => ['class' => 'col-sm-3 val2_hide reset_field'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('value2'), 'class' => 'form-control floating-label required'])
                                ?>
                                <div class="col-md-2 val1_date reset_field">
                                    <?= Yii::$app->controls->date($detailModel, $form, 'from_date', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, Yii::t('app', 'From Date')); ?>
                                </div>
                                <div class="val1_date reset_field">
                                    <?php
                                    echo Yii::$app->controls->maskInput($detailModel, $form, 'in_time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('in_time'));
                                    ?>
                                </div>
                                <div class="col-md-2 val1_date reset_field">
                                    <?= Yii::$app->controls->date($detailModel, $form, 'to_date', 'form-control-wrapper form-group col-md-3', true, false, false, false, false, false, Yii::t('app', 'To Date')); ?>
                                </div>
                                <div class="val1_date reset_field">
                                    <?php
                                    echo Yii::$app->controls->maskInput($detailModel, $form, 'out_time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('out_time'));
                                    ?>
                                </div>
                                <?=
                                $form->field($detailModel, 'value3', ['options' => ['class' => 'col-sm-3 val3_hide reset_field'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('value3'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($detailModel, 'value4', ['options' => ['class' => 'col-sm-3 val4_hide reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa fa-tags fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('value4'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?php
//                                $form->field($detailModel, 'narration', ['options' => ['class' => 'col-sm-3 place_hide'],
//                                    'template' => '<div class="detail-icon"><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
//                                ])->textInput(['placeholder' => Yii::t('app', 'Place'), 'class' => 'form-control floating-label required'])
                                ?>
                                <div class="col-md-3 date_hide reset_field">
                                    <?= Yii::$app->controls->date($detailModel, $form, 'expense_date', 'form-control-wrapper form-group col-md-3', true, false, false, false, false, false, Yii::t('app', 'Date')); ?>
                                </div>
                                <?=
                                $form->field($detailModel, 'taxable_amount', ['options' => ['class' => 'col-sm-3 reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('taxable_amount'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($detailModel, 'cgst_amount', ['options' => ['class' => 'col-sm-3 reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('cgst_amount'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($detailModel, 'sgst_amount', ['options' => ['class' => 'col-sm-3 reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('sgst_amount'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($detailModel, 'igst_amount', ['options' => ['class' => 'col-sm-3 reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('igst_amount'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($detailModel, 'amount', ['options' => ['class' => 'col-sm-3 reset_field'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-inr fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $detailModel->getAttributeLabel('amount'), 'class' => 'form-control floating-label required', 'readonly' => TRUE])
                                ?>
                                <?= Html::hiddenInput('file_name', '', ['id' => 'file_name']); ?>

                                <div class="col-sm-12 form-group hide_drop_box import_area dropzone_height_130">

                                    <?=
                                    Dropzone::widget([
                                        'id' => 'mainDrop',
                                        'options' => [
                                            'acceptedMimeTypes' => ".jpg, .png, .jpeg, .pdf, .doc, .docx, .xls, .xlsx",
                                            'url' => Url::to(['save-attachement']),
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
                                <div class="col-sm-2 reset_field">
                                    <?= Html::activeHiddenInput($detailModel, 'expense_detail_code', ['value' => $detailModel->expense_detail_code]) ?>
                                </div>

                                <div class="col-sm-12 shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">
                                    <div class="form-group">
                                        <?php
                                        AjaxSubmitButton::begin([
                                            'label' => Yii::t('app', 'Add'),
                                            'id' => 'submit_expense_detail',
                                            'ajaxOptions' => [
                                                'type' => 'POST',
                                                'url' => $url,
                                                'beforeSend' => new JsExpression("function(data){
                                                $('#loadercontent').show();
                                                $('#pageloader').show();
                                                }"),
                                                'success' => new JsExpression('function(data){
                                                                var data=$.parseJSON(data);
                                                                $(\'#loadercontent\').hide();
                                                                $(\'#pageloader\').hide();
                                                                if (data.status == "success"){ 
                                                                    $(".help-block").text("");
                                                                    $(".form-group").removeClass("has-error");         
                                                                    $(".error-summary").hide();
                                                                    $(".error-summary li").remove();
                                                                
                                                                    $("#expense-detail-form .reset_field input").val("").trigger("blur");
                                                                    $("#expense-detail-form .reset_field select").val("");
                                                                    $("#tblexpensedetail-expense_sub_type").trigger("change");
                                                                    $("#tblexpensedetail-expense_sub_type").trigger("select2:select");
                                                                    $("#tblexpensemaster-expense_master_code").val(data.expense_master_code);
                                                                    reloadGrid();
                                                                    $(".class_disable").addClass("disabled_div");
                                                                    $("#mainDrop").empty();
                                                                    $(".panel-body").scrollTop(0);
                                                                      bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+data.msg+"</div></div>");
                                                                }else{
                                                                    $(".help-block").text("");
                                                                    $(".form-group").removeClass("has-error");
                                                                    $(".error-summary").hide();
                                                                    $(".error-summary li").remove();
                                                                    $.each(data, function(key, val) {
                                                                        $(".error-summary ul").append("<li>"+val+"</li>");
                                                                    });
                                                                    $(".error-summary").show();
                                                                }
                                                 }'),
                                            ],
                                            'options' => ['class' => 'btn btn-primary',
                                                'type' => 'submit'],
                                        ]);
                                        AjaxSubmitButton::end();
                                        ?>
                                        <?= Yii::$app->controls->reset(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

