<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use kartik\depdrop\DepDrop;
use yii\captcha\Captcha;
use yii\helpers\Url;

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
                                    <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>

                                    <?=
                                            $form->field($model, 'branch_code', ['options' => ['class' => 'col-md-3'],
                                                'template' => '<div class="detail-icon"><i class="fa fa-group fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
                                            ->widget(DepDrop::classname(), [
                                                'data' => [$model->branch_code => $model->branch_code],
                                                'pluginOptions' => [
                                                    'depends' => ['org_master_code'],
                                                    'placeholder' => Yii::t('app', 'Select Party'),
                                                    'initialize' => true,
                                                    'url' => Url::to(['/complaint/tbl-complaint-log/fetch-branch'])
                                                ]
                                            ])->label(false);
                                    ?>

                                        <?php //Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'branch_code', '', false,'fa fa-building fa-1halfx text-muted','Select Branch');  ?>
                                    <div class=" <?= $diableDiv ?>">
                                        <?=
                                        $form->field($model, 'village_name', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('village_name'), 'class' => 'form-control floating-label required'])
                                        ?>

                                        <?=
                                        $form->field($model, 'contact_no', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="gi gi-earphone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('contact_no'), 'class' => 'form-control floating-label required'])
                                        ?>

                                        <?= Yii::$app->dropdown->generalMaster('inquiry_type', $model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', FALSE, 'product_code', 'master_code'); ?>

                                        <?= Html::activeHiddenInput($model, 'complaint_type'); ?>
                                        <?php echo Html::hiddenInput('master_type', 'complaint_sub_type', ['id' => 'master_type']); ?>
                                        <?= Yii::$app->dropdown->complaintSubTypeFreeAccess($model, $form, 'tblcomplaintlog-complaint_type,master_type', 'problem_type', false, false, 'form-control-wrapper form-group col-md-3', 'fa fa-check-square-o fa-1halfx text-muted', $model->getAttributeLabel('problem_type')); ?>

                                        <?=
                                        $form->field($model, 'sr_no', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-check-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                                        ?>

                                        <?=
                                        $form->field($model, 'customer_remark', ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('customer_remark'), 'class' => 'form-control floating-label required'])
                                        ?>
                                        <?php
                                        if ($type == 'create') {

                                            echo $form->field($model, 'verifycode')->widget(Captcha::className(), [
                                                'captchaAction' => '/complaint/tbl-complaint-log/captcha',
                                                'imageOptions' => [
                                                    'id' => 'my-captcha-image'
                                                ],
                                                'options' => [
                                                    'class' => 'form-control input-lg',
                                                ],
                                                'template' => '<div class="row"><div class="padding-50 col-lg-5">{image}</div></div><div class="row"><div class="col-lg-3">{input}</div></div>',
                                            ]);
                                            echo Html::button('Re-captcha', ['id' => 'refresh-captcha', 'class' => 'btn btn-info']);
                                        }
                                        ?>
                                        <?php $this->registerJs("
                                            $('#refresh-captcha').on('click', function(e){
                                                e.preventDefault();

                                                $('#my-captcha-image').yiiCaptcha('refresh');
                                            })
                                        "); ?>

                                    </div>
                                </div>
                                <div class="multi form-group col-md-12 ">
                                    <?php
                                    if ($type != 'create') {
                                        echo Yii::$app->dropdown->dropdownStatic('complaint_log_status', $model, $form, 'form-control-wrapper form-group col-md-3', false, false, 'status');

                                        echo $form->field($model, 'remark', ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('remark'), 'class' => 'form-control floating-label required']);
                                    }
                                    ?>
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
    window.onload=checkSrNo();

    $(document).on('change','#tblcomplaintlog-product_code', function() { 
        checkSrNo();
    });

    function checkSrNo(){
        var product_code = $('#tblcomplaintlog-product_code').val();
        if(product_code != '' && product_code != null && product_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint-log/check-sr-no']) . "',
                data: {'machine_code':product_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        // $('#tblcomplaintlog-is_serial_no').val(obj.sr_no);
                        $('#tblcomplaintlog-complaint_type').val(obj.complaint_type);
                        $('#tblcomplaintlog-complaint_type').trigger('change');   
                    }
                },
                error:function(data){

                }
            });
        }

    }
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-log');
?>
