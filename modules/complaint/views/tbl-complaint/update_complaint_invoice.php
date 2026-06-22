<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use kartik\depdrop\DepDrop;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Complaint Invoice');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/update-complaint-invoice']);

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$diableDiv = $type == 'update' ? 'disabled_div' : '';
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
                            <div class="form clearfix">
                                <div class="multi form-group col-md-12">
                                    <?=
                                    $form->field($model, 'new_sr_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-check-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('new_sr_no') . ' / Complaint No.', 'class' => 'form-control floating-label required'])
                                    ?>

                                    <?=
                                            $form->field($model, 'non_sr_product_code', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
                                            ->widget(DepDrop::classname(), [
                                                'data' => [$model->non_sr_product_code => $model->non_sr_product_code],
                                                'pluginOptions' => [
                                                    'depends' => ['tblcomplainttransaction-new_sr_no'],
                                                    'placeholder' => Yii::t('app', 'Select Product'),
                                                    'initialize' => true,
                                                    'url' => Url::to(['/complaint/tbl-complaint/get-transaction-spare'])
                                                ]
                                            ])->label(false);
                                    ?>

                                    <?=
                                    $form->field($model, 'project_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('project_code'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>
                                    <?=
                                    $form->field($model, 'party_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('party_code'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>
                                    <?=
                                    $form->field($model, 'product_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-cog fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('product_code'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>
                                    <?=
                                    $form->field($model, 'user_code', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('user_code'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>

                                    <?=
                                    $form->field($model, 'complaint_date', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-calendar fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('complaint_date'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                    ?>
                                    <?=
                                    $form->field($model, 'invoice_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('invoice_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <div class="col-md-3">
                                        <?= Yii::$app->controls->date($model, $form, 'invoice_date', 'form-control-wrapper form-group col-md-4', true, false, false, true, false, false, $model->getAttributeLabel('invoice_date'))->label(false); ?>
                                    </div>
                                </div>
                                <div class="multi form-group col-md-12">
                                    <div class="col-md-3">
                                        <div class="complaint_info">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary', 'button' => 'save', 'id' => 'submit_btn'])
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

    $(document).on('change','#tblcomplainttransaction-new_sr_no', function() { 
        $('.complaint_info').html('');
        getProduct($('#tblcomplainttransaction-new_sr_no').val().trim());
    });
    $(document).on('change','#tblcomplainttransaction-party_code', function() { 
        $('.complaint_info').html('');
        getProduct($('#tblcomplainttransaction-new_sr_no').val().trim());
    });
    $(document).on('change','#tblcomplainttransaction-non_sr_product_code', function() { 
        $('.complaint_info').html('');
        getProduct($('#tblcomplainttransaction-new_sr_no').val().trim(),$('#tblcomplainttransaction-non_sr_product_code').val().trim());
    });

    function getProduct(sr_no, transaction_code = ''){
        $('#tblcomplainttransaction-party_code').val('').addClass('empty');
        $('#tblcomplainttransaction-project_code').val('').addClass('empty');
        $('#tblcomplainttransaction-user_code').val('').addClass('empty');
        $('#tblcomplainttransaction-complaint_date').val('').addClass('empty');
        $('#tblcomplainttransaction-product_code').val('').addClass('empty');
        if(sr_no != '' && sr_no != null && sr_no != undefined){
            $('#pageloader').show();
            $('#loadercontent').show();
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint/get-product-name']) . "',
                data: {'machine_sr_no':sr_no, 'transaction_code':transaction_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblcomplainttransaction-product_code').val(obj.product_name).removeClass('empty');
                        $('#tblcomplainttransaction-party_code').val(obj.party_name).removeClass('empty');
                        $('#tblcomplainttransaction-project_code').val(obj.project_name).removeClass('empty');
                        $('#tblcomplainttransaction-user_code').val(obj.user).removeClass('empty');
                        $('#tblcomplainttransaction-complaint_date').val(obj.complaint_date).removeClass('empty');
                        // $('.complaint_info').html('<b>Project : </b>'+obj.project_name +' </br> <b>Party :</b> '+obj.party_name+' </br> <b>User :</b> '+obj.user +' </br> <b>Complaint Date :</b> '+obj.complaint_date);
                        $('#loadercontent').hide();
                        $('#pageloader').hide();
                    }else if (obj.status == 'error') {
                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj.msg+'</div></div>');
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
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-log');
?>
