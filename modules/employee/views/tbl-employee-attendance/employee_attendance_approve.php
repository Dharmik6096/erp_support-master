<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\helpers\Url;
use yii\web\JsExpression;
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
                                        'validateOnBlur' => false,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12', 'id' => 'update_emp_att_status'],
                                        ],
                            ]);
                            ?><div class="form clearfix form_section">
                                <h4 class="center-text form_section_header">Approve/Reject Attendance</h4>
                                <div class="col-sm-12">
                                    <?= Yii::$app->dropdown->generalMaster('leave_status', $model, $form, 'status', '', '', false, '', 'master_code', ['Pending', 'Reviewed'])->label('My superb label'); ?>
                                </div>
                                <?php
                                echo Html::activeHiddenInput($model, 'employee_attendance_code');
                                echo $form->field($model, 'remarks', ['options' => ['class' => 'col-md-12'],
                                    'template' => '{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required']);
                                ?></div>

                            <div class="col-md-3">
                                <?php
                                AjaxSubmitButton::begin([

                                    'label' => Yii::t('app', 'Save'),
                                    'id' => 'submit_trip_request',
                                    'ajaxOptions' => [
                                        'type' => 'POST',
                                        'url' => Url::to(['update-status']),
                                        'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                    $('#loadercontent').show();
                                                                    $('#pageloader').show();
                                                            }"),
                                        'success' => new JsExpression('function(data){  
                                                            if (data.status == "success"){
                                                                $(\'#loadercontent\').hide();
                                                                $(\'#pageloader\').hide();
                                                                bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+data.message+"</div></div>");
                                                                $("#collapse_"+data.emp_att_code).collapse("toggle");
                                                                $(".collapse_"+data.emp_att_code).addClass("disabled_div");
                                                                $("#collapse_attendance_update_section").collapse("toggle");
                                                                location.reload();
                                                            }else{
                                                                $(\'#loadercontent\').hide();
                                                                $(\'#pageloader\').hide();
                                                                $("div.help-block").remove();
                                                                var cnt=0;
                                                                $.each(data, function(key, val) {
                                                                    $("#"+key).after("<div class=\"help-block\">"+val+"</div>");
                                                                    $("#"+key).closest(".form-group").addClass("error");
                                                                });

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
                                ?>
                            </div>

                            <?php
                            ActiveForm::end();
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>