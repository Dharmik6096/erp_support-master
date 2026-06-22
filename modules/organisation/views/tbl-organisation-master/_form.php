<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$HideClass = $type == 'create' ? "" : "display:none";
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
                            <div class="col-sm-12 pd0">
                                <?php /*
                                  $form->field($model, 'org_master_code', ['options' => ['class' => 'col-md-3'],
                                  'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                  ])->textInput(['placeholder' => $model->getAttributeLabel('org_master_code'), 'class' => 'form-control floating-label required'])
                                 */ ?>
                            </div>
                            <div class="col-sm-12">
                                <?= Yii::$app->dropdown->generalMaster('ORGANIZATION_TYPE', $model, $form, 'org_master_type', 'gi gi-user fa-1halfx text-muted', 'col-md-3', $readonly, '', 'master_code', Yii::$app->general->SelfChildOrgType()); ?>
                                <?php
                                Yii::$app->dropdown->orgDropdown($model, $form, 'company_code', 'Select Company', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-3 PARTY ZONE MCC hide_org hidden', false, $readonly, 'ORGANIZATION_TYPE', 'COMPANY');
                                ?>
                                <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblorganisationmaster-company_code', 'form-group col-md-3 ZONE MCC hide_org hidden', false, 'party_code', 'tblorganisationmaster-company_code', $readonly); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tblorganisationmaster-party_code', 'form-group col-md-3 MCC hide_org hidden', false, 'plant_code', 'tblorganisationmaster-party_code', $readonly); ?>
                                <?php //Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tblorganisationmaster-plant_code', 'form-group col-md-3 MCC hide_org hidden', false, 'mcc_code'); ?>

                                <?=
                                $form->field($model, 'organisation_name', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('organisation_name'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'email', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'nearest_branch', '', $readonly, 'gi mdi-action-account-balance fa-1halfx  text-muted', Yii::t('app', 'Select Branch')); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('branch_region', $model, $form, 'tblorganisationmaster-nearest_branch', 'form-group col-md-3', FALSE, 'region_code', '', $readonly, 'gi mdi-action-account-balance fa-1halfx  text-muted', Yii::t('app', 'Select Region')); ?>
                                <?= Yii::$app->dropdown->dropdown('states', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('state_code'), false, 'state_code'); ?>

                                <?php Yii::$app->dropdown->depend_dropdown('district', $model, $form, 'tblorganisationmaster-state_code', 'form-group col-md-3', false, 'district_code', 'tblorganisationmaster-state_code'); ?>

                                <?php Yii::$app->dropdown->depend_dropdown('sub_district', $model, $form, 'tblorganisationmaster-district_code', 'form-group col-md-3', false, 'sub_district_code', 'tblorganisationmaster-district_code'); ?>

                                <?php Yii::$app->dropdown->depend_dropdown('village', $model, $form, 'tblorganisationmaster-sub_district_code', 'form-group col-md-3', false, 'village_code', 'tblorganisationmaster-sub_district_code'); ?>

                                <?=
                                $form->field($model, 'bank_code', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('bank_code'), 'class' => 'form-control floating-label required'])
                                ?>

                                <?=
                                $form->field($model, 'branch_code', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-user mdi-action-account-balance fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('branch_code'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'account_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi mdi-action-account-circle fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('account_no'), 'class' => 'form-control floating-label required'])
                                ?>
                                <div class="col-md-12 padding-left-0 padding-right-0"style="<?= $HideClass ?>">
                                    <?php Yii::$app->dropdown->dependedDropdownMultiple('org_type_user', $model, $form, 'tblorganisationmaster-org_master_type', 'org_user', 'form-group col-md-6', 'gi gi-user fa-1halfx text-muted', '', FALSE, 'Select User', '', '/usermanagement/user/org-type-user'); ?>
                                    <?php Yii::$app->dropdown->dependedDropdownMultiple('org_project', $model, $form, 'tblorganisationmaster-company_code', 'org_project', 'form-group col-md-6', 'gi gi-globe_af fa-1halfx text-muted', '', FALSE, 'Select Project'); ?>
                                </div>
                                <?php
//                                $form->field($model, 'nearest_branch', ['options' => ['class' => 'col-md-3'],
//                                    'template' => '<div class="detail-icon"><i class="gi mdi-action-account-balance fa-1halfx text-muted"></i></div>{input}{error}{hint}'
//                                ])->textInput(['placeholder' => $model->getAttributeLabel('nearest_branch'), 'class' => 'form-control floating-label required'])
                                ?>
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
    $(document).ready(function(){
        setOrg();
        $('.hide_org').removeClass('hidden');
    });
    $('#tblorganisationmaster-org_master_type').on('change', function(){
        setOrg();
    });
    
    function setOrg(){
        $('.hide_org').hide();
        var show_class = $('#tblorganisationmaster-org_master_type option:selected').text();
        if(show_class != 'Select Type'){
            $('.'+show_class).show();
            if(show_class=='COMPANY'){
            $('#tblorganisationmaster-company_code').val('');
            $('#tblorganisationmaster-company_code').trigger('change');
            }
        }
    }

    $(document).off('change', '#tblorganisationmaster-org_user').on('change', '#tblorganisationmaster-org_user', function () {
       var show_classs = $('#tblorganisationmaster-org_master_type option:selected').text();
        if(show_classs != 'Select Type'){
            if(show_classs=='COMPANY' || show_classs=='PARTY'){
                  $('.multiselectDropDown option:first').attr('disabled', true);
            }
            else{
                $('.multiselectDropDown option:first').attr('disabled', false);
            }
        }
    });
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-assignment');
?>
