<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\View;
use yii\helpers\Url;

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
                            <div class="col-sm-12">
                                <div class="form clearfix form_section">
                                    <h4 class="pl5 form_section_header">Current Detail</h4>
                                    <?=
                                    $form->field($model, 'invoice_no', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-file-text fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('invoice_no'), 'class' => 'form-control floating-label required'])
                                    ?>
                                    <?=
                                    $form->field($model, 'old_project_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => 'Project', 'class' => 'form-control floating-label required', 'readOnly' => TRUE])
                                    ?>
                                    <?= Html::activeHiddenInput($model, 'old_project_code'); ?>

                                    <?=
                                    $form->field($model, 'old_party_name', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => 'Party', 'class' => 'form-control floating-label required', 'readOnly' => TRUE])
                                    ?>
                                    <?= Html::activeHiddenInput($model, 'old_org_master_code'); ?>
                                    <div class="clearfix"></div>
                                    <br/>
                                </div>
                                <div class="clearfix"></div>
                                <div class="row mt20 trip_detail_section">  
                                    <div class="col-md-12  trip_detail_form">
                                        <div class="form clearfix form_section">
                                            <h4 class="pl5 form_section_header">New Detail</h4>
                                            <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('new_project_code'), false, 'new_project_code'); ?>
                                            <?= Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblmastertransfer-new_project_code', 'form-group col-md-3', false, 'new_company_code'); ?>
                                            <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblmastertransfer-new_company_code', 'form-group col-md-3', false, 'new_org_master_code', 'tblmastertransfer-new_company_code'); ?>
                                            <div class="clearfix"></div>
                                            <br/>
                                            <?= $form->field($model, 'update_transaction')->checkbox(['class' => 'ml5 mt6', 'label' => 'Want to update Installation and Complaint ?']); ?>

                                        </div>
                                    </div>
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
</div>

<?php
$script = "
     $(document).on('blur', '#tblmastertransfer-invoice_no', function() {  
          setCurrentData();
       });
    
    function setCurrentData(){
               $('#tblmastertransfer-old_org_master_code').val('');
               $('#tblmastertransfer-old_project_code').val('');
               $('#tblmastertransfer-old_party_name').val('');
               $('#tblmastertransfer-old_project_name').val('');
        var tr_code = $('#tblmastertransfer-invoice_no').val();
        if(tr_code != '' && tr_code != null && tr_code != undefined){
             $.ajax({
            type: 'post',
            url:'" . Url::to(['current-org-detail']) . "',
            data: {'invoice_no':tr_code},
            success: function(data) {                                        
                var obj = $.parseJSON(data);
                if (obj.status == 'success')
                {
                   $('#tblmastertransfer-old_org_master_code').val(obj.party_code);
                   $('#tblmastertransfer-old_project_code').val(obj.project_code);
                   $('#tblmastertransfer-old_party_name').val(obj.party_name);
                   $('#tblmastertransfer-old_project_name').val(obj.project_name);
                   $('#tblmastertransfer-old_project_name').trigger('focus');
                   $('#tblmastertransfer-old_project_name').trigger('blur');
                   $('#tblmastertransfer-old_party_name').trigger('focus');
                   $('#tblmastertransfer-old_party_name').trigger('blur');
                   $('#tblmastertransfer-new_project_code').focus();

                }else{
                bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>" . Yii::t('app', 'Invalid Invoice No.') . "</div></div>', function(result){
                 setTimeout(function(){
                 $('#tblmastertransfer-invoice_no').focus();},100);
                    }); 
                }
            },
            error:function(data){
		
	    }
	});
        }
    }
       
        ";
$this->registerJs($script, View::POS_END, 'old-org-detail-set');
?>

