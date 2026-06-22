<?php

use zainiafzan\widget\Dropzone;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
?>
<div class="modal modal-default fade" id="excelImport" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close close-import" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo Yii::t('app', 'Import File'); ?></h4>
            </div>


            <?php
            $form = ActiveForm::begin(['options' => [
                            'validateOnBlur' => true,
                            'class' => 'popup-form',
                            'id' => 'import-excel-form',
                            'enableAjaxValidation' => false,
                        ], 'fieldConfig' => [
            ]]);
            ?>
            <div class="modal-body">   
                <div id='sample_download'>
                    <?= Html::a('Download Sample', ['/import/default/download-sample', 'flag' => 'material_dispatch_transaction', 'local_field' => ''], ['class' => 'btn btn-primary']); ?>
                </div> 
                <div class="modal-msg">
                    <h4><?= Yii::t('app', 'Upload file having fields in following manner') ?> :</h4>
                    <p class="fields"><?php echo str_replace(',', ', ', 'product_code,sr_no,qty'); ?></p>
                </div>
                <div class="row">                    
                    <?=
                    Dropzone::widget([
                        'id' => 'mainDrop',
                        'options' => [
                            'acceptedMimeTypes' => ".xls,.xlsx",
                            'url' => Url::to(['import-material-dispatch']),
                            'addRemoveLinks' => true,
                            'autoDiscover' => false,
                            'maxFiles' => 1,
                        ],
                        'clientEvents' => [
                            'success' => "function( file, response ){
                                            var data=$.parseJSON(response);
                                            
                                            if(data.status=='success'){
                                                this.removeFile(file);
                                                $('#file_name').val(data.msg);
                                                $('#excelImport').modal('toggle');
                                            } else {
                                                bootbox.alert('<div class=\'row\'><div class=\'col-sm-12\'><div class=\'bg-info\'><i class=\'fa fa-info\'></i></div><span>'+data.msg+'</span></div></div>');                                              
                                            }
                                        }",
                            'sending' => "function(file, xhr, formData){formData.append('" . Yii::$app->request->csrfParam . "','" . Yii::$app->request->getCsrfToken() . "')}"
                        ]
                    ]);
                    ?>
                </div>

            </div>
            <div class="modal-footer">              
                <button type="button" class="btn btn-default btn-raised close-import" data-dismiss="modal"><?= Yii::t('app', 'Cancel') ?></button>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>