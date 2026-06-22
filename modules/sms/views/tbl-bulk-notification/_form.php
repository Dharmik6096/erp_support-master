<?php

use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
?>
<!--<a class="btn btn-fab btn-raised btn-danger add myButton bottom-right" href="javascript:void(0)" data-target="#collapseOne" data-toggle="collapse">
    <i class="mdi-content-add" id="arrow"></i>
</a>-->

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
                                <?= Yii::$app->dropdown->dropdown('app_type', $model, $form, 'glyphicon glyphicon-phone fa-1halfx text-muted', 'col-sm-3', TRUE); ?>
                                <div class="user_type_div">
                                    <?= Yii::$app->dropdown->generalMaster('user_type', $model, $form, 'user_type', 'gi gi-user fa-1halfx text-muted', 'col-md-3', FALSE, '', 'field_value'); ?>
                                </div>
                                <div class="type_not_other_div">
                                    <?= Yii::$app->dropdown->generalMaster('department', $model, $form, 'department_code', 'gi  gi-building fa-1halfx text-muted', 'col-md-3'); ?>
                                    <?= Html::hiddenInput('eipl_code', 228, ['id' => 'eipl_code']); ?>
                                    <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'eipl_code', 'form-group col-md-3', FALSE, 'branch_code', '', FALSE, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch'); ?>
                                </div>
                                <div class="type_other_div">
                                    <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, 'project_code'); ?>
                                    <?= Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblbulknotification-project_code', 'form-group col-md-3', false, 'company_code', 'tblbulknotification-project_code'); ?>
                                    <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblbulknotification-company_code', 'form-group col-md-3 unitwise', false, 'party_code', 'tblbulknotification-company_code'); ?>
                                </div>
                                <div class="user_div">
                                    <?= Html::hiddenInput('user_filter', '', ['id' => 'user_filter']); ?>
                                    <?= Html::hiddenInput('user_type_wise', '', ['id' => 'user_type_wise']); ?>
                                    <?= Html::hiddenInput('checkRls', false, ['id' => 'checkRls']); ?>
                                    <?= Yii::$app->dropdown->orgUser($model, $form, 'user_type_wise,user_filter,checkRls', 'user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User'); ?>
                                </div>
                                <div class="col-sm-3">
                                    <?= Yii::$app->controls->date($model, $form, 'wef_date', 'form-control-wrapper form-group col-md-3', FALSE, date('d-m-Y'), false, false, false, false, $model->getAttributeLabel('wef_date')); ?>
                                </div>
                                <?=
                                $form->field($model, 'campaign_name', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('campaign_name'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($model, 'title', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('title'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($model, 'message', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('message'), 'class' => 'form-control floating-label required'])
                                ?>     
                                <div class="multi form-group col-md-12">
                                    <div class="form-group">
                                        <div class="col-md-12 top-bottom-15 padding-50">
                                            <?= Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary']) ?>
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
    </div>
</div>
<?php
$script = "
    $(document).ready(function() {
       hideDiv();
        setUser();
    });
    
    $('#tblbulknotification-app_type').change(function(){
        setUser();
        hideDiv();
    });
    $('#tblbulknotification-user_type').change(function(){
          setUser();
          hideDiv();
    });
    $('#tblbulknotification-branch_code').change(function(){
          setUser();
    });
    $('#tblbulknotification-party_code').change(function(){
        setUser();
        
    });
    function setUser(){
        $('#user_filter').val('');
        $('#user_type_wise').val('');
        $('#user_filter').trigger('change');
        $('#user_type_wise').trigger('change');
        var appType =$('#tblbulknotification-app_type').val();
        var branchCode =$('#tblbulknotification-branch_code').val();
        var partyCode =$('#tblbulknotification-party_code').val();
        var userType =$('#tblbulknotification-user_type').val();
        if(appType=='1'){
            if(userType !='' && userType !='OTHER' && branchCode !=''){
                $('#user_filter').val(1);
                $('#user_type_wise').val(branchCode);
                $('#user_filter').trigger('change');
                $('#user_type_wise').trigger('change');
            }else if(userType !='' && userType =='OTHER' && partyCode !=''){
                $('#user_filter').val(0);
                $('#user_type_wise').val(partyCode);
                $('#user_filter').trigger('change');
                $('#user_type_wise').trigger('change');
            }
        }
    }
    function hideDiv(){
        $('.type_not_other_div').hide();
        $('.type_other_div').hide();
        var type =$('#tblbulknotification-app_type').val();
        var userType =$('#tblbulknotification-user_type').val();
        if(type == 1) {
            $('.user_type_div').show();
            $('.user_div').show();
             if(userType !='' && userType !='OTHER'){
                $('.type_not_other_div').show();
                $('.type_other_div').hide();
            }else if(userType !='' && userType =='OTHER'){
                $('.type_not_other_div').hide();
                $('.type_other_div').show();
            }
        }else if(type=='2'){
            $('.user_type_div').hide();
            $('.user_div').hide();
            $('.type_not_other_div').hide();
            $('.type_other_div').show();

        }
    }
";
$this->registerJs($script, View::POS_END, 'bulk-notification-script');
?>
