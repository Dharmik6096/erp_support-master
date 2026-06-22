<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\general\models\TblGeneralMaster */
/* @var $form yii\widgets\ActiveForm */

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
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
                                        'validateOnBlur' => FALSE,
                                        'validateOnChange' => FALSE,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block '],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">
                                <div class="multi form-group col-md-12 ">
                                    <?php
                                    $data = Yii::$app->general->getDependKey();
                                    $backendValue = array_keys($data);
                                    $dispValues = array_column($data, 'disp_value');
                                    $final_array = array_combine($backendValue, $dispValues);
                                    ?>
                                    <?=
                                    $form->field($model, 'master_type', ['options' => ['class' => 'col-sm-3'],
                                        'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])->dropDownList($final_array, ['prompt' => Yii::t('app', 'Master Type'), 'disabled' => false])->label(Yii::t('app', 'Master Type'));
                                    ?>
                                    <?= Html::activeHiddenInput($model, 'depend_key'); ?>
                                    <div class="parent_id">
                                        <?= Yii::$app->dropdown->generalParentKey($model, $form, 'tblgeneralmaster-depend_key', 'parent_id', false, false, 'form-group col-sm-3', 'fa fa-cogs fa-1halfx text-muted', 'Select ' . $model->getAttributeLabel('parent_id'), 'parent_id', TRUE); ?>
                                    </div>
                                    <?=
                                    $form->field($model, 'field_value', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('field_value'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <div class="number-validate">
                                        <?=
                                        $form->field($model, 'item_code', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('item_code'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                    <div class="col-md-3 mt6 label-mb0">
                                        <?= $form->field($model, 'is_serial_no', ['options' => ['class' => 'form-group col-sm-11'], 'template' => '{label}<div class="check-box">{input}</div>{error}{hint}',])->checkbox() ?>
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
          $(document).on('change','#tblgeneralmaster-master_type', function() { 
          $('#tblgeneralmaster-depend_key').val('');
        dependData();
    });

    function dependData(){
        var master_type = $('#tblgeneralmaster-master_type').val();
        if(master_type != '' && master_type != null && master_type != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['depend-data-key']) . "',
                data: {'master_type':master_type},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                     $('.parent_id').show();
                        $('#tblgeneralmaster-depend_key').val(obj.data.depend_key);
                        $('#tblgeneralmaster-depend_key').trigger('change');
                        $(document).ajaxStop(function () {
                            $('select#tblgeneralmaster-parent_id option:first').html(obj.data.prompt);
                            $('#select2-chosen-1').html(obj.data.prompt);
                            
                        });
                    }else{
                        $('.parent_id').hide();
                        $('#tblgeneralmaster-depend_key').val('');
                        $('#tblgeneralmaster-depend_key').trigger('change');
                    }
                },
                error:function(data){

                }
            });
        }

    }  
   
";
Yii::$app->view->registerJs($script, View::POS_END, 'general-master');
?>