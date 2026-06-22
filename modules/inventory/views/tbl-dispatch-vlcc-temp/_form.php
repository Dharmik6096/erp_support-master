<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\web\View;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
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
        <h1>Registrations</h1>
    </div>
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="panel-body">
                <div class="row">  
                    <div class="form clearfix">
                        <div class="multi form-group col-md-12 ">
                            <?=
                            $form->field($model, 'org_master_code', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('Company'), 'class' => 'form-control floating-label required', 'readonly' => TRUE])
                            ?>

                            <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, 'project_code'); ?>

                            <?php Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tbldispatchvlcctemp-project_code', 'form-group col-md-3', false, 'company_code', 'tbldispatchvlcc-project_code'); ?>
                            <?php Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tbldispatchvlcctemp-company_code', 'form-group col-md-3 unitwise', false, 'party_code', 'tbldispatchvlcc-company_code'); ?>
                        </div>
                        <div class="multi form-group col-md-12 ">
                            <?php Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tbldispatchvlcctemp-party_code', 'form-group col-md-3', false, 'plant_code', 'tbldispatchvlcc-party_code'); ?>
                            <?php Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tbldispatchvlcctemp-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                            <?php Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tbldispatchvlcctemp-project_code', 'form-group col-md-3', false, 'location_code', 'tbldispatchvlcc-project_code'); ?>
                            <?=
                            $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                            ?>
                        </div>
                        <div class="multi form-group col-md-12 ">
                            <?=
                            $form->field($model, 'vlcc_name', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_name'), 'class' => 'form-control floating-label required'])
                            ?>
                            <?=
                            $form->field($model, 'bmc_code', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('bmc_code'), 'class' => 'form-control floating-label required'])
                            ?>
                            <div class="col-md-3">
                                <?= Yii::$app->controls->date($model, $form, 'dispatch_datetime', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('dispatch_datetime')); ?>
                            </div>
                            <?=
                            $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control floating-label required'])
                            ?>
                            <?=
                            $form->field($model, 'contact_person_no', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person_no'), 'class' => 'form-control floating-label required', 'readonly' => TRUE])
                            ?>
                        </div>
                        <?= Html::activeHiddenInput($dispdetailModel, 'dispatch_vlcc_code_temp'); ?>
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
                ['attribute' => 'inquiry_machine',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return Yii::$app->general->getforeignkey($model->inquiryProductCode, 'field_value');
                    },
                ],
                ['attribute' => 'machine_code',
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'width:150px'],
                    'value' => function ($model, $key, $index) use ($form) {
                        return Yii::$app->dropdown->generalMaster('machine_type', $model, $form, '[' . $index . ']machine_code', '', '  padding-left-0 padding-right-0 col-md-12 machine_' . $model->dispatch_detail_vlcc_code_temp, false, 'machine_code');
                    },
                ],
                ['attribute' => 'machine_sr_no',
                    'format' => 'raw',
                    'value' => function ($model, $key, $index) use ($form) {
                        return $form->field($model, '[' . $index . ']machine_sr_no')->textInput(['value' => $model->machine_sr_no, 'class' => 'form-control',])->label(FALSE);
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
                'id' => 'app-detail-grid',
                'attributes' => $attribute,
                'active_column' => false,
                'actions' => [
                    'delete_product_detail' => function ($url, $model) {
                        $class = ' btn margin0_10 pd0 ';
                        $title = 'Delete';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_product_detail ml15 ', 'data-dispatch_detail_vlcc_code_temp' => $model->dispatch_detail_vlcc_code_temp, 'disabled' => ''];
                        return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/inventory/tbl-dispatch-vlcc-temp/delete-product-detail', 'dispatch_detail_vlcc_code_temp' => $model->dispatch_detail_vlcc_code_temp], $options);
                    },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $model, $grid_option, FALSE, FALSE, FALSE);
            ?>
        </div>
    </div>
    <div class="form-group">
        <?=
        Html::submitButton(Yii::t('app', 'Approve'), ['class' => 'btn btn-primary', 'value' => 'approve', 'name' => 'approve'])
        ?>
        <?=
        Html::submitButton(Yii::t('app', 'Reject'), ['class' => 'btn btn-primary', 'value' => 'reject', 'name' => 'reject'])
        ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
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
                                    echo Yii::$app->dropdown->generalMaster('machine_type', $dispdetailModel, $form_product, 'machine_code', 'fa fa-cog fa-1halfx text-muted', '  padding-left-0 padding-right-0 col-md-12', false, 'machine_code');
                                    ?>
                                </div>
                                <?=
                                $form_product->field($dispdetailModel, 'machine_sr_no', ['options' => ['class' => 'col-md-6'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $dispdetailModel->getAttributeLabel('machine_sr_no'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form_product->field($dispdetailModel, 'remarks', ['options' => ['class' => 'col-md-12'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-comments-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $dispdetailModel->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Html::activeHiddenInput($dispdetailModel, 'dispatch_vlcc_code_temp'); ?>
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
<?php
$script = "
            $(document).ready(function(){
                $(document).on('click','.delete_product_detail',function(e){
                    var id= $(this).attr('data-dispatch_detail_vlcc_code_temp');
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
                                        url: '" . Url::to(['/inventory/tbl-dispatch-vlcc-temp/delete-product-detail']) . "',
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
      
            });";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>      