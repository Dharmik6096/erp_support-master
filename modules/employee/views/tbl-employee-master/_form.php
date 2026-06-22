<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\components\GeneralFunctions;
use yii\web\View;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use app\modules\usermanagement\components\GhostHtml;
use app\modules\geo\models\TblStates;
use app\modules\geo\models\TblDistricts;
use yii\bootstrap\Modal;

//$class = $type == 'create' ? "panel-collapse collapse" : "";
$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
//use kartik\select2\Select2;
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
//                                        'action' => ['create'],
                                        'validateOnBlur' => true,
//                                        'enableAjaxValidation' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">

                                <div class="multi form-group col-md-12 ">

                                    <?php /*
                                      $form->field($model, 'employee_code', ['options' => ['class' => 'col-md-6'],
                                      'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                      ])->textInput(['placeholder' => $fol floating-label required', 'readonly' => $readonly])
                                     */ ?>
                                    <?php /*
                                      $form->field($model, 'employee_type_code', ['options' => ['class' => 'col-md-6'],
                                      'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                      ])->textInput(['placeholder' => $model->getAttributeLabel('Employee Type'), 'class' => 'form-control floating-label required'])
                                     */ ?>

                                </div>
                                <div class="multi form-group col-md-12">


                                    <?=
                                    $form->field($model, 'first_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('first_name'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'middle_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('middle_name'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'last_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('last_name'), 'class' => 'form-control floating-label required'])
                                    ?>     
                                    <?= Yii::$app->dropdown->generalMaster('user_type', $model, $form, 'user_type', 'gi gi-user fa-1halfx text-muted', 'col-md-3', $readonly, '', 'field_value', 'OTHER'); ?>

                                </div>
                                <div class="multi form-group col-md-12">
                                    <div class="col-md-6 padding-left-0 padding-right-0">
                                        <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                                        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-6', FALSE, 'org_master_code', '', FALSE, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch'); ?>

                                        <div class="col-md-6">
                                            <?= Yii::$app->controls->date($model, $form, 'birth_date', 'form-control-wrapper form-group col-md-6', true, false, false, false, false, false, $model->getAttributeLabel('birth_date')); ?>
                                        </div>

                                        <?= Yii::$app->dropdown->generalMaster('gender', $model, $form, 'gender_code', 'gi gi-user fa-1halfx text-muted', 'col-md-6'); ?>

                                        <?= Yii::$app->dropdown->generalMaster('blood_group', $model, $form, 'blood_group_code', 'fa fa-medkit fa-1halfx  text-muted', 'col-md-6'); ?>
                                    </div>
                                    <?= Yii::$app->dropdown->dependedDropdownMultiple('party_location', $model, $form, 'tblemployeemaster-org_master_code', 'user_location_code', 'form-group col-md-6', 'gi gi-google_maps fa-1halfx text-muted', '', FALSE, 'Select User Location'); ?>
                                    <?php // Yii::$app->dropdown->depend_dropdown('party_location', $model, $form, 'tblemployeemaster-org_master_code', 'form-group col-md-3', FALSE, 'location_code', '', $readonly, 'gi gi-google_maps fa-1halfx text-muted', '', true); ?>

                                </div>
                                <div class="multi form-group col-md-12">
                                    <?= Yii::$app->dropdown->generalMaster('religion', $model, $form, 'religion_code', 'gi mdi-action-account-circle fa-1halfx text-muted', 'col-md-3'); ?>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'joining_date', 'form-control-wrapper form-group col-md-3', true, false, false, false, false, false, $model->getAttributeLabel('joining_date')); ?>
                                    </div>

                                    <?= Yii::$app->dropdown->generalMaster('department', $model, $form, 'department_code', 'gi  gi-building fa-1halfx text-muted', 'col-md-3'); ?>
                                    <?= Yii::$app->dropdown->generalMaster('designation', $model, $form, 'designation_code', 'gi  gi-group fa-1halfx text-muted', 'col-md-3'); ?>
                                </div>


                                <div class="multi form-group col-md-12">
                                    <?=
                                    $form->field($model, 'contact_no_one', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('contact_no_one'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'contact_no_two', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('contact_no_two'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'email_id', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('email_id'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'ref_code_hr', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('ref_code_hr'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>

                                <div class="multi form-group col-md-12">

                                    <?=
                                    $form->field($model, 'location_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('location_code'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'address', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('address'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'pan_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-nameplate fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('pan_no'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'aadhar_card_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-nameplate fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('aadhar_card_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>

                                <div class="multi form-group col-md-12">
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
                                    $form->field($model, 'bank_account_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('bank_account_no'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                    $form->field($model, 'ifsc', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('ifsc'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>


                                <div class="multi form-group col-md-12">

                                    <?= Yii::$app->dropdown->dropdown('states', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('state_code'), false, 'state_code'); ?>

                                    <?php Yii::$app->dropdown->depend_dropdown('district', $model, $form, 'tblemployeemaster-state_code', 'form-group col-md-3', false, 'district_code', 'tblemployeemaster-state_code'); ?>

                                    <?php Yii::$app->dropdown->depend_dropdown('sub_district', $model, $form, 'tblemployeemaster-district_code', 'form-group col-md-3', false, 'sub_district_code', 'tblemployeemaster-district_code'); ?>

                                    <?php Yii::$app->dropdown->depend_dropdown('village', $model, $form, 'tblemployeemaster-sub_district_code', 'form-group col-md-3', false, 'village_code', 'tblemployeemaster-sub_district_code'); ?>
                                    <?=
                                    $form->field($model, 'beneficiary_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('beneficiary_name'), 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?php if ($type == 'edit') { ?>
                                        <div class="col-md-3">
                                            <?= Yii::$app->controls->date($model, $form, 'leaving_date', 'form-control-wrapper form-group col-md-3', true, false, false, false, false, false, $model->getAttributeLabel('leaving_date')); ?>
                                        </div>
                                    <?php }; ?>
                                </div>                         

                                <?php
                                Modal::begin([
                                    'header' => Yii::t('app', ' Add Level'),
                                    'toggleButton' => false,
                                    'id' => 'level_modal',
                                    'closeButton' => [
                                        'label' => 'Close',
                                        'class' => 'btn btn-danger btn-sm pull-right',
                                    ],
                                    'size' => 'modal-lg',
                                ]);
                                ?>
                                <div class="panel-body">
                                    <div class="row">  
                                        <div class="col-md-12">
                                            <div class="multi form-group col-md-12">
                                                <?= Yii::$app->dropdown->dropdownStatic('level_type', $userHirarchyModel, $form, 'form-control-wrapper form-group col-md-4', false, false, 'level'); ?>

                                                <?= Yii::$app->dropdown->dropdown('role', $userHirarchyModel, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-4', $userHirarchyModel->getAttributeLabel('role_id'), false, 'role_id', false); ?>

                                                <div class="col-md-1">
                                                    <div class="mt22" >
                                                        <?php
                                                        $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger level-del pull-right', 'id' => 'add_level'];
                                                        echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                                                        ?>                                            
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-sm-12 pad-10">
                                                <table class="table table-bordered table-striped kv-grid-table table-hover kv-table-wrap">                                            <thead>
                                                        <tr>
                                                            <th class="pl5 br0"><?= $userHirarchyModel->getAttributeLabel('level') ?></th>
                                                            <th class="br0"><?= $userHirarchyModel->getAttributeLabel('role') ?></th>

                                                            <th class="br0"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="append_level">
                                                        <?php
                                                        if (!empty($userHirarchyLevel)) {
                                                            foreach ($userHirarchyLevel as $key => $detail) {
                                                                // $userHirarchyLevel->employee_code = $detail['level'];
                                                                // $machine_name = Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                                                                ?>
                                                                <tr class="<?= $key ?>">
                                                                    <td>Level <?= $detail->level ?><input type='hidden' class='level' name="TblUserHirarchyLevel[<?= $key ?>][level]" value="<?php echo $detail->level ?>"></td>
                                                                    <td><?= $detail->role_id ?><input type='hidden' class='role' name="TblUserHirarchyLevel[<?= $key ?>][role_id]" value="<?php echo $detail->role_id ?>"></td>
                                                                    <td class="pb8"><?= ' ' ?><a href='javascript:void(0);' class='remove_level btn btn-effect-ripple btn-fab btn-fab-xs btn-danger level-del pull-right' title='Remove'><i class='fa fa-minus'></i></a></td>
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
                                </div>
                                <?php
                                Modal::end();
                                ?>
                                <div class="form-group">
                                    <div class="col-md-12 top-bottom-15 padding-50">
                                        <?= Html::button(Yii::t('app', $btn) . ' Level', ['id' => 'modal-btn', 'class' => 'btn btn-danger']) ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12 top-bottom-15 padding-50">
                                        <?=
                                        Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                        ?>
                                        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                    </div>
                                </div>

                                <?php //Pjax::end();    ?>
                                <?php ActiveForm::end(); ?>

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

var level_array=[];
var role_array=[];
$('#modal-btn').on('click', function (event) {
    $('#level_modal').modal('show');
});

window.onload=getTableValue();

function getTableValue(){
    var table=$('.append_level').find('tr');
    var i
    for(i=0; i<table.length; i++){
        var level=$(table[i]).find('.level').val();
        var role = $(table[i]).find('.role').val();
        level_array.push(level);
        role_array.push(role);
    }
}

$('#add_level').on('click', function(){
    var err = '';
    var level = $('#tbluserhirarchylevel-level').val();
    var role = $('#tbluserhirarchylevel-role_id').val();

    if(level == ''){
        err += 'Level can not be Blank.<br/>';
    }
    if(role == ''){
        err += 'Role can not be Blank.<br/>';
    }        
    
    level_array.filter(function(lvl) {
        if(lvl==level)
        err += 'You can\'t add same level again.<br/>';
      });

    role_array.filter(function(role_array) {
        if(role_array==role)
        err += 'You can\'t add same role again.<br/>';
      });

    if(err == '') {
        var tr_class = level+'_'+role;
        var level_name = $('#tbluserhirarchylevel-level option:selected').text();
        var role_name = $('#tbluserhirarchylevel-role_id option:selected').text();
        var append_data = '<tr class='+tr_class+'>';
        append_data += '<td>'+level_name+'<input type=\'hidden\' class=\'level\' name=\'TblUserHirarchyLevel['+tr_class+'][level]\' value='+level+'></td>';
        append_data += '<td>'+role_name+'<input type=\'hidden\' class=\'role\' name=\'TblUserHirarchyLevel['+tr_class+'][role_id]\' value='+role+'></td>';
        append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_level btn btn-effect-ripple btn-fab btn-fab-xs btn-danger level-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
        append_data += '</tr>';
        level_array.push(level);
        role_array.push(role);
        $('.append_level').append(append_data);
        $('#tbluserhirarchylevel-level').val('');
        $('#tbluserhirarchylevel-role_id').val('');
        // $('#tblinstallationdetail-level').trigger('change');
    } else {
        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
    }
});
$(document).on('click', '.remove_level', function () {
    var level = $(this).closest('tr').find('.level').val();
    var role = $(this).closest('tr').find('.role').val();

    level_index = level_array.indexOf(level);
    if (level_index > -1) {
        level_array.splice(level_index, 1);
    }
    role_index = role_array.indexOf(role);
    if (role_index > -1) {
        role_array.splice(role_index, 1);
    }
    $(this).closest('tr').remove();
});


";
$this->registerJs($script, View::POS_END, 'employee-masters');
?>
