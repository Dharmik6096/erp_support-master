<?php

use app\modules\general\models\TblGeneralMaster;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;

$readonly = $editable == TRUE ? FALSE : TRUE;
$class = $editable == TRUE ? '' : 'none-pointer-event';
?>

<?php
$form = ActiveForm::begin([
            'validateOnBlur' => false,
            'errorCssClass' => 'error',
            'fieldConfig' => [
                'errorOptions' => ['class' => 'help-block'],
                'options' => ['class' => 'form-group mb0 col-md-12 padding-left-0 padding-right-0'],
            ],
        ]);
?>
<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Installation</h1>
    </div>
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="panel-body">
                <div class="row">  
                    <div class="col-md-12">
                        <div class="form clearfix">
                            <?php if ($editable) { ?>
                                <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3 disabled', $model->getAttributeLabel('project_code'), $readonly, 'project_code', true); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblinstallation-project_code', 'form-group col-md-3', false, 'company_code', 'tblinstallation-project_code', $readonly); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblinstallation-company_code', 'form-group col-md-3', false, 'party_code', 'tblinstallation-company_code', $readonly); ?>
                            <?php } else { ?>
                                <div class="col-md-3 field-tblinstallation-remarks">
                                    <div class="detail-icon">
                                        <i class="gi  gi-building fa-1halfx text-muted"></i>
                                    </div>
                                    <div class="form-control-wrapper">
                                        <?= Html::activeHiddenInput($model, 'project_code'); ?>
                                        <?php echo Html::textInput('project_code', Yii::$app->general->getforeignkey($model->projectCode, 'project_name'), ['id' => 'temp_project_code', 'class' => 'form-control', 'disabled' => true]); ?>
                                        <div class="floating-label">Project</div>
                                        <span class="material-input"></span>
                                    </div>
                                    <div class="help-block"></div>
                                </div>

                                <div class="col-md-3 field-tblinstallation-remarks">
                                    <div class="detail-icon">
                                        <i class="gi  gi-building fa-1halfx text-muted"></i>
                                    </div>
                                    <div class="form-control-wrapper">
                                        <?= Html::activeHiddenInput($model, 'company_code'); ?>
                                        <?php echo Html::textInput('company_code', Yii::$app->general->getforeignkey($model->companyCode, 'organisation_name'), ['id' => 'temp_company_code', 'class' => 'form-control', 'disabled' => true]); ?>
                                        <div class="floating-label">Project</div>
                                        <span class="material-input"></span>
                                    </div>
                                    <div class="help-block"></div>
                                </div>

                                <div class="col-md-3 field-tblinstallation-remarks">
                                    <div class="detail-icon">
                                        <i class="gi  gi-building fa-1halfx text-muted"></i>
                                    </div>
                                    <div class="form-control-wrapper">
                                        <?= Html::activeHiddenInput($model, 'party_code'); ?>
                                        <?php echo Html::textInput('party_code', Yii::$app->general->getforeignkey($model->partyCode, 'organisation_name'), ['id' => 'temp_party_code', 'class' => 'form-control', 'disabled' => true]); ?>
                                        <div class="floating-label">Project</div>
                                        <span class="material-input"></span>
                                    </div>
                                    <div class="help-block"></div>
                                </div>
                            <?php } ?>

                            <?php Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tblinstallation-party_code', 'form-group col-md-3', false, 'plant_code', 'tblinstallation-party_code'); ?>
                            <?php Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tblinstallation-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                            <?=
                            $form->field($model, 'other1', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('other1'), 'class' => 'form-control floating-label required'])
                            ?>
                            <?= Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tblinstallation-project_code', 'form-group col-md-3', false, 'location_code', 'tblinstallation-project_code', FALSE, 'gi gi-google_maps fa-1halfx text-muted'); ?>
                            <?=
                            $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                            ?>
                            <?=
                            $form->field($model, 'vlcc_detail', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_detail'), 'class' => 'form-control floating-label required'])
                            ?>

                            <div class="col-md-2">
                                <?php $model->time = !empty($model->time) ? $model->time : $model->installation_datetime; ?>
                                <?= Yii::$app->controls->date($model, $form, 'installation_datetime', 'form-control-wrapper form-group col-md-4', true, false, false, true, false, false, $model->getAttributeLabel('installation_datetime'))->label(false); ?>
                            </div>
                            <?php
                            $model->time = Yii::$app->controls->view_time($model->time);
                            echo Yii::$app->controls->maskInput($model, $form, 'time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('time'));
                            ?>

                            <?php if ($editable) { ?>
                                <?= Yii::$app->dropdown->OrganizationUser($model, $form, 'user_code', 'Select ' . $model->getAttributeLabel('user_code'), 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3 ' . $class, false, TRUE); ?>
                            <?php } else { ?>
                                <div class='form-group col-md-3 <?= $class ?>'>
                                    <div class="detail-icon">
                                        <i class="fa fa-user fa-1halfx text-muted"></i>
                                    </div>
                                    <div class="form-control-wrapper">
                                        <?= Html::activeHiddenInput($model, 'user_code'); ?>
                                        <?php echo Html::textInput('user_code', Yii::$app->general->getforeignkey($model->userCode, 'name'), ['id' => 'temp_user_code', 'class' => 'form-control', 'disabled' => true]); ?>
                                        <div class="floating-label">Project</div>
                                        <span class="material-input"></span>
                                    </div>
                                    <div class="help-block"></div>
                                </div>
                            <?php } ?>
                            <?=
                            $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control multi_email floating-label required'])
                            ?>
                            <?=
                            $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon"><i class="gi gi-earphone fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control multi_email floating-label required'])
                            ?>
                            <?php
//                            $form->field($model, 'amount', ['options' => ['class' => 'col-md-3'],
//                                'template' => '<div class="detail-icon"><i class="fa fa-money fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
//                            ])->textInput(['placeholder' => $model->getAttributeLabel('amount'), 'class' => 'form-control multi_email floating-label required'])
                            ?>

                            <?= Yii::$app->dropdown->dropdownStatic('installation_type', $model, $form, 'form-control-wrapper form-group col-md-3', false, false, 'installation_type') ?>

                            <?=
                            $form->field($model, 'other2', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('other2'), 'class' => 'form-control floating-label required'])
                            ?>
                            <?=
                            $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon"><i class="gi gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control multi_email floating-label required'])
                            ?>

                            <?=
                            $form->field($model, 'email', ['options' => ['class' => 'col-md-6'],
                                'template' => '<div class="detail-icon"><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control multi_email floating-label required'])
                            ?>
                            <?php // $form->field($model, 'received', ['options' => ['class' => 'form-group col-sm-2 ml13'], 'template' => '{label}<div class="check-box">{input}</div>{error}{hint}',])->checkbox() ?>

                            <?=
                            $form->field($model, 'approval_remarks', ['options' => ['class' => 'col-md-6'],
                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('approval_remarks'), 'class' => 'form-control floating-label', 'disabled' => $readonly])
                            ?>
                            <?= Html::activeHiddenInput($instDetailModel, 'installation_code'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="block shadow-z-1 paddingview  hide_search_filter trip_detail_grid hide_kv-panel-before kartik-grid-view-form-fields">

    <div class="block-title">
        <h1>Product Detail</h1>
        <?php
        $title = Yii::t('app', 'Add Product');
        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'title' => $title, 'class' => 'btn btn-effect-ripple mr15 pd12 btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_product_detail'];
        echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
        ?> 
    </div>
    <div class="">
        <div class="hide_date_picker_icon">
            <?php
            $attribute = [
                    ['attribute' => 'product_code',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return Yii::$app->dropdown->machineList($model, $form, 'tblinstallation-party_code', '[' . $index . ']product_code', FALSE, FALSE, 'padding-left-0 padding-right-0 col-md-12 product_codes machine_' . $model->inst_detail_code, 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', $model->product_code, true);
                        //return Yii::$app->dropdown->generalMaster('machine_type', $model, $form, '[' . $index . ']product_code', '', '  padding-left-0 padding-right-0 col-md-12 product_codes machine_' . $model->inst_detail_code, false, 'product_code', 'master_code', '', FALSE, '', '', '', false, '', FALSE, '', '', true, true, $model->product_code);
                    },
                ],
                    ['attribute' => 'sr_no', 'label' => yii::t('app', 'Serial No.(Current)'),
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model) {
                        return strtoupper($model->oldAttributes['sr_no']);
                    },
                ],
                    ['attribute' => 'sr_no',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
//                        return Html::activeHiddenInput($model, '[' . $index . ']inst_detail_code', ['value' => $model->inst_detail_code]) . '<span class=\'sr_no_class\'>' . Yii::$app->dropdown->productSerialNo($model, $form, 'tblinstallationdetail-' . $index . '-product_code,tblinstallation-party_code,tblinstallation-project_code,tblinstallationdetail-' . $index . '-inst_detail_code,tblinstallation-installation_datetime', '[' . $index . ']sr_no', false, false, '', 'fa fa-user fa-1halfx text-muted', 'Select Serial', $model->sr_no, true) . '</span>';
                        return Html::activeHiddenInput($model, '[' . $index . ']inst_detail_code', ['value' => $model->inst_detail_code]) . '<span class=\'sr_no_class\'>' . $form->field($model, '[' . $index . ']sr_no')->dropDownList([], ['prompt' => 'Select Serial', 'class' => 'form-control serial_no', 'id' => 'sr_no_' . $index])->label(false) . '</span>';
                    },
                ],
                    ['attribute' => 'warranty_period',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']warranty_period')->textInput(['class' => 'form-control', 'disabled' => TRUE])->label(FALSE);
                    },
                ],
                    ['attribute' => 'warranty_end_date',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']warranty_end_date')->textInput(['class' => 'form-control', 'disabled' => TRUE])->label(FALSE);
                    },
                ],
                    ['attribute' => 'remarks',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']remarks')->textInput(['value' => $model->remarks, 'class' => 'form-control',])->label(FALSE);
                    },
                ],
            ];

            $grid_option = [
                'id' => 'installation-detail-grid',
                'attributes' => $attribute,
                'active_column' => false,
                'actions' => [
                    'delete_product_detail' => function ($url, $model) {
                        $class = ' btn margin0_10 pd0 ';
                        $title = 'Delete';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_product_detail ml15 ', 'data-inst_detail_code' => $model->inst_detail_code, 'disabled' => ''];
                        return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/installation/tbl-installation/delete-product-detail', 'inst_detail_code' => $model->inst_detail_code], $options);
                    },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $model, $grid_option, FALSE, FALSE, FALSE);
            ?>
        </div>
    </div>
</div>
<div class="block shadow-z-1 paddingview  hide_search_filter trip_detail_grid hide_kv-panel-before kartik-grid-view-form-fields">

    <div class="block-title">
        <h1>Other Details</h1>
    </div>
    <div class="">
        <div class="hide_date_picker_icon">
            <?php
            $attribute = [
                    ['attribute' => 'master_code',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:250px'],
                    'value' => function ($model, $key, $index) use ($form, $readonly) {
                        return Yii::$app->dropdown->generalMaster('installation_misc', $model, $form, '[' . $index . ']master_code', '', '  padding-left-0 padding-right-0 col-md-12 misc_type_' . $model->inst_misc_code, $readonly, 'master_code');
                    },
                ],
                    ['attribute' => 'misc_detail',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:250px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return Yii::$app->dropdown->dropdownStatic('misc_detail', $model, $form, '  padding-left-0 padding-right-0 col-md-12 misc_detail_' . $model->inst_misc_code, false, false, '[' . $index . ']misc_detail', FALSE, '', TRUE);
                    },
                ],
                    ['attribute' => 'remarks',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return Html::activeHiddenInput($model, '[' . $index . ']inst_misc_code', ['value' => $model->inst_misc_code]) . $form->field($model, '[' . $index . ']remarks')->textInput(['value' => $model->remarks, 'class' => 'form-control',])->label(FALSE);
                    },
                ],
            ];

            $grid_option = [
                'id' => 'installation-misc-grid',
                'attributes' => $attribute,
                'active_column' => false,
            ];
            Yii::$app->grid->bind($miscdataProvider, $model, $grid_option, FALSE, FALSE, FALSE);
            ?>
            <div class="form-group">
                <?=
                Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-primary', 'value' => 'update', 'name' => 'update'])
                ?>
                <?=
                Html::submitButton(Yii::t('app', 'Update and Mail'), ['class' => 'btn btn-primary', 'value' => 'update_and_mail', 'name' => 'update'])
                ?>
                <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>



<div class="addProductDetailModel">

    <div class="modal modal-default fade" id="addProductDetailModelView" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                    <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Add Product Detail') ?></h4>
                </div>

                <div class="panel">
                    <div class="panel-body">
                        <div class='row pad-10'>

                            <div class="col-sm-12">
                                <?php
                                $form_product = ActiveForm::begin([
                                            'id' => 'add-product-details',
//                                        'action' => ['create'],
                                            'validateOnBlur' => true,
//                                        'enableAjaxValidation' => true,
                                            'errorCssClass' => 'error',
                                            'fieldConfig' => [
                                                'errorOptions' => ['class' => 'help-block'],
                                                'options' => ['class' => 'form-group col-md-12',
                                                    'id' => 'add-product-details_form'],
                                            ],
                                ]);
                                ?>
                                <div class="col-sm-6">
                                    <?php
                                    echo Yii::$app->dropdown->machineList($instDetailModel, $form_product, 'tblinstallation-party_code', 'product_code', FALSE, FALSE, 'padding-left-0 padding-right-0 col-md-12', 'fa fa-cogs fa-1halfx text-muted', 'Select Machine', '', true);
                                    //echo Yii::$app->dropdown->generalMaster('machine_type', $instDetailModel, $form_product, 'product_code', 'fa fa-cog fa-1halfx text-muted', '  padding-left-0 padding-right-0 col-md-12', false, 'product_code', 'master_code', '', FALSE, '', '', '', false, '', FALSE, '', '', true, true);
                                    ?>
                                </div>
                                <?php echo Html::hiddenInput('complaint_sr_no', 'CREATEINSTALLATION', ['id' => 'create_installation']); ?>
                                <?= Yii::$app->dropdown->productSerialNo($instDetailModel, $form, 'tblinstallationdetail-product_code,tblinstallation-party_code,tblinstallation-project_code,create_installation,tblinstallation-installation_datetime', 'sr_no', false, false, 'col-md-6', 'fa fa-user fa-1halfx text-muted', 'Select Serial', '', true); ?>
                                <?php
                                // $form_product->field($instDetailModel, 'sr_no', ['options' => ['class' => 'col-md-6'],
                                //     'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                // ])->textInput(['placeholder' => $instDetailModel->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form_product->field($instDetailModel, 'remarks', ['options' => ['class' => 'col-md-12'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-comments-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $instDetailModel->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Html::activeHiddenInput($instDetailModel, 'installation_code'); ?>
                                <div class="col-md-3">
                                    <?php
                                    AjaxSubmitButton::begin([
                                        'label' => Yii::t('app', 'Save'),
                                        'id' => 'submit_product_details',
                                        'ajaxOptions' => [
                                            'type' => 'POST',
                                            'url' => Url::to(['add-product-detail']),
                                            'beforeSend' => new JsExpression("function(data){  
                                                        $('#loadercontent').show();
                                                        $('#pageloader').show();
                                                    }"),
                                            'success' => new JsExpression('function(data){  
                                                        if (data.status == "error"){
                                                            $(\'#loadercontent\').hide();
                                                            $(\'#pageloader\').hide();
                                                            $("div.help-block").remove();
                                                            var cnt=0;
                                                            $.each(data.errors, function(key, val) {
                                                                $("#"+key).after("<div class=\"help-block\">"+val+"</div>");
                                                                $("#"+key).parent("div").addClass("has-error");
                                                            });
                                                            $(\'#loadercontent\').hide();
                                                            $(\'#pageloader\').hide();
                                                        }else{
                                                            location.reload(true);
                                                        }
                                                     }'),
                                            'error' => new JsExpression('function(){
//                                                                    $("#addProductDetailModelView").modal("toggle"); 
                                                             }'),
                                        ],
                                        'options' => ['class' => 'btn btn-primary mt20 create_trip_transaction',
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
        </div>
    </div>
</div>
<?=
$this->render('@app/modules/installation/views/tbl-installation/sr_no_dropdown', [
])
?>
<?php
$script = "
            $(document).ready(function(){
                setOtherFieldLabel();
                $(document).on('click','.delete_product_detail',function(e){
                    var id= $(this).attr('data-inst_detail_code');
                    bootbox.confirm({
                        message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Are you sure you want to delete this product?</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'Cancel',
                                            className: 'btn btn-primary'
                              },
                            'confirm': {
                                            label: 'Ok',
                                            className: 'btn btn-danger'
                             }
                        },
                        callback: function(result) {
                            if (result) {
                                $('#pageloader').show();
                                $('#loadercontent').show();
                                 $.ajax({
                                        type: 'get',
                                        url: '" . Url::to(['/installation/tbl-installation/delete-product-detail']) . "',
                                        data: {'id' : id},
                                        success: function(data) {

                                            var obj1 = $.parseJSON(data);
                                            if (obj1.status == 'success') {
                                                location.reload(true);
                                            } else if (obj1.status == 'error') {
                                                bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj1.msg+'</div></div>');
                                                $('#loadercontent').hide();
                                                $('#pageloader').hide();
                                            } else {
                                                $('#loadercontent').hide();
                                                $('#pageloader').hide();
                                            }
                                        },
                                        error:function(data){
                                            $('#loadercontent').hide();
                                            $('#pageloader').hide();
                                                    //alert('Your data has not been submitted..Please try again');
                                                }
                            });
                            }
                        }
                    });
                });
                $(document).on('click','#add_product_detail',function(e){
                    $('#addProductDetailModelView').modal('toggle'); 
                });
          
});

$(document).on('change','#tblinstallation-party_code', function() {
    $('.field-tblinstallation-other2 .floating-label').html('Other Two.');
    setOtherFieldLabel();
});

function setOtherFieldLabel(){
    var party_code = $('#tblinstallation-party_code').val();
    if(party_code !=''){
        $.ajax({
        type: 'post',
        url:'" . Url::to(['/organisation/tbl-organisation-master/get-org-status']) . "',
        data: {'party_code':party_code},
        success: function(data) {                                        
            var obj = $.parseJSON(data);
            if (obj.status == 'success')
            {
                if(obj.org_status == 1){
                    $('.field-tblinstallation-other2 .floating-label').html('SIM No.');
                }else{
                    $('.field-tblinstallation-other2 .floating-label').html('Other Two');
                }
            }
        },
        error:function(data){}
    });
    }
}
";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>      