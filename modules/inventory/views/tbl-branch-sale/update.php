<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblLocations;
use yii\web\View;
use yii\web\JsExpression;
use demogorgorn\ajax\AjaxSubmitButton;
use zainiafzan\widget\Dropzone;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */
/* @var $form yii\widgets\ActiveForm */

$this->title = Yii::t('app', 'Update Branch Sale');
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-dispatch/index']);

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">

                            <?php
                            $form = ActiveForm::begin([
                                        'id' => 'branch-sale-form',
                                        //'action' => ['update'],
                                        'validateOnBlur' => true,
//                                        'enableAjaxValidation' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12',
                                                'id' => 'main_form'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">


                                <div class="multi form-group col-md-12" id="master-fields">
                                    <div class="disabled_div">
                                        <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                                        <?= Html::hiddenInput('branch_sale_code', $model->branch_sale_code, ['id' => 'branch_sale_code']); ?>
                                        <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'from_org_master_code', '', false); ?>
                                        <?= Html::hiddenInput('user_filter', TRUE, ['id' => 'tblbranchsale-user_filter']); ?>
                                        <?=
                                        //Yii::$app->dropdown->OrganizationUser($model, $form, 'from_user_code', 'Select From User', 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false); 
                                        // Yii::$app->dropdown->dropdown('user', $model, $form, 'fa fa-cog fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('from_user_code'), false, 'from_user_code');
                                        Yii::$app->dropdown->orgUser($model, $form, 'tblbranchsale-from_org_master_code,tblbranchsale-user_filter', 'from_user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select From User', true);
                                        ?>
                                        <?=
                                        Yii::$app->dropdown->userMappedOrg($model, $form, 'tblbranchsale-from_user_code', 'to_org_master_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select To Party', true);

                                        //Yii::$app->dropdown->orgDropdown($model, $form, 'to_org_master_code', 'Select To Party', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-3', false, $readonly, 'ORGANIZATION_TYPE', 'PARTY', FALSE, [], ['228']); 
//                                                $form->field($model, 'to_org_master_code', ['options' => ['class' => 'col-md-3'],
//                                                    'template' => '<div class="detail-icon"><i class="fa fa-group fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
//                                                ->widget(DepDrop::classname(), [
//                                                    'data' => [$model->to_org_master_code => $model->to_org_master_code],
//                                                    'pluginOptions' => [
//                                                        'depends' => ['tblbranchsale-from_user_code'],
//                                                        'placeholder' => Yii::t('app', 'Select To Party'),
//                                                        'initialize' => true,
//                                                        'url' => Url::to(['/usermanagement/user/user-mapped-org'])
//                                                    ]
//                                                ])->label(false);
                                        ?>
                                        <?= Html::hiddenInput('user_type', 'other', ['id' => 'user_type']); ?>
                                        <?= Yii::$app->dropdown->orgUser($model, $form, 'tblbranchsale-to_org_master_code,false,false,user_type', 'to_user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select To User', true); ?>
                                        <?php
                                        // $form->field($model, 'to_user_code', ['options' => ['class' => 'col-md-3'],
                                        //                 'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
                                        //             ->widget(DepDrop::classname(), [
                                        //                 'data' => [$model->to_user_code => $model->to_user_code],
                                        //                 'pluginOptions' => [
                                        //                     'depends' => ['user_type'],
                                        //                     'placeholder' => Yii::t('app', 'Select To User'),
                                        //                     'initialize' => true,
                                        //                     'url' => Url::to(['/usermanagement/user/org-vendor'])
                                        //                 ]
                                        //             ])->label(false);
                                        ?>
                                    </div>
                                    <?php
                                    $hideClass = '';
                                    $userRoles = Yii::$app->session['__userRoles'];
                                    if (in_array("bi_role", $userRoles)) {
                                        $hideClass = 'display:none';
                                    }
                                    ?>
                                    <div style='<?= $hideClass ?>'>
                                        <?=
                                        $form->field($model, 'invoice_no', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-file-text fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('invoice_no'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                    <div class="disabled_div">
                                        <?=
                                        $form->field($model, 'location_detail', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('location_detail'), 'class' => 'form-control floating-label required'])
                                        ?>
                                        <div class="col-md-3">
                                            <?= Yii::$app->controls->date($model, $form, 'sale_date', 'form-control-wrapper form-group col-md-4', true, false, false, false, false, false, $model->getAttributeLabel('sale_date')); ?>
                                        </div>
                                        <div class="col-md-3"><?= Yii::$app->dropdown->dropdownStatic('payment_mode', $model, $form, '', false, false) ?> </div>
                                        <div class="col-md-3"><?= Yii::$app->dropdown->dropdownStatic('material_type', $model, $form, '', false, false) ?> </div>
                                        <!--<div class="multi form-group col-md-12 ">-->
                                        <?=
                                        $form->field($model, 'remarks', ['options' => ['class' => 'col-md-3'],
                                            'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                </div>
                                <div class="col-sm-12 import_area dropzone_height_130">
                                    <div id='sample_download' class="text-right">

                                    </div> 
                                    <div class="modal-msg">
                                        <h4><?= Yii::t('app', 'Upload file having fields in following manner') ?> :<span class="text-right pull-right"><?= Html::a('<i class="fa fa-download"></i>', ['/import/default/download-sample', 'flag' => 'branch_sale_transaction', 'local_field' => ''], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'title' => 'Download Sample']); ?></span></h4>
                                        <p class="fields"><?php echo str_replace(',', ', ', 'product_code,sr_no,qty,rate,amount'); ?></p>
                                    </div>
                                    <div class="row">                    
                                        <?=
                                        Dropzone::widget([
                                            'id' => 'mainDrop',
                                            'options' => [
                                                'acceptedMimeTypes' => ".xls,.xlsx",
                                                'url' => Url::to(['import-branch-sale']),
                                                'addRemoveLinks' => true,
                                                'autoDiscover' => false,
                                                'maxFiles' => 1,
                                            ],
                                            'clientEvents' => [
                                                'success' => "function( file, response ){
                                                    var data=$.parseJSON(response);

                                                    if(data.status=='success'){
        //                                                this.removeFile(file);
                                                        $('#file_name').val(data.msg);
        //                                                $('#excelImport').modal('toggle');
                                                    } else {
                                                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-12\'><div class=\'bg-info\'><i class=\'fa fa-info\'></i></div><span>'+data.msg+'</span></div></div>');                                              
                                                    }
                                                }",
                                                'removedfile' => "function(file){
                                                                $('#file_name').val('');
                                                   }",
                                                'sending' => "function(file, xhr, formData){formData.append('" . Yii::$app->request->csrfParam . "','" . Yii::$app->request->getCsrfToken() . "')}"
                                            ]
                                        ]);
                                        ?>
                                    </div>
                                </div>
                                <?php
                                $disableClass = '';
                                $userRoles = Yii::$app->session['__userRoles'];
                                if (in_array("ho_role", $userRoles)) {
                                    $disableClass = 'disabled_div';
                                }
                                ?>
                                <div class="col-sm-12 manual_area <?= $disableClass ?>">
                                    <div class="br-s-eee dis-table">
                                        <h4 class="center-text">Machine Details</h4>
                                        <hr class="m0">
                                        <div class="col-md-11">
                                            <?= Html::hiddenInput('product_type', 'spare_type', ['id' => 'product_type']); ?>
                                            <?=
                                            //Yii::$app->dropdown->dropdown('spare_code', $trModel, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-4', $trModel->getAttributeLabel('product_code'), false, 'product_code', false); 
                                            Yii::$app->dropdown->userSpare($trModel, $form, 'tblbranchsale-from_user_code,product_type', 'product_code', false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted', 'Select Spare', true);
//                                                    $form->field($trModel, 'product_code', ['options' => ['class' => 'col-md-6'],
//                                                        'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
//                                                    ->widget(DepDrop::classname(), [
//                                                        'data' => [$trModel->product_code => $trModel->product_code],
//                                                        'pluginOptions' => [
//                                                            'depends' => ['tblbranchsale-from_user_code', 'product_type'],
//                                                            'placeholder' => Yii::t('app', 'Spare Item'),
//                                                            'initialize' => true,
//                                                            'url' => Url::to(['/inventory/tbl-material-stock/user-spares'])
//                                                        ]
//                                                    ])->label(false);
                                            ?>
                                            <?php // Yii::$app->dropdown->depend_dropdown('general_product', $trModel, $form, 'tblbranchsaletransaction-product_type', 'form-group col-md-4', false, 'product_code', 'tblbranchsaletransaction-product_type', false); ?>
                                            <!--Yii::$app->dropdown->depend_dropdown('district', $model, $form, $depends, 'form-group col-md-6', false, $value, $depends, false);-->
                                            <?=
                                            // $form->field($trModel, 'sr_no', ['options' => ['class' => 'col-md-4'],
                                            //     'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            // ])->textInput(['placeholder' => $trModel->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                                            Yii::$app->dropdown->spareSerialNo($trModel, $form, 'tblbranchsaletransaction-product_code,tblbranchsale-from_user_code', 'sr_no', false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted', 'Select Spare Serial No.', true);

//                                                      $form->field($trModel, 'sr_no', ['options' => ['class' => 'col-md-6'],
//                                                        'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
//                                                    ->widget(DepDrop::classname(), [
//                                                        'data' => [$trModel->sr_no => $trModel->sr_no],
//                                                        'pluginOptions' => [
//                                                            'depends' => ['tblbranchsaletransaction-product_code', 'tblbranchsale-from_user_code'],
//                                                            'placeholder' => Yii::t('app', 'Spare Serial No.'),
//                                                            'initialize' => true,
//                                                            'url' => Url::to(['/inventory/tbl-material-stock/spare-serialno'])
//                                                        ]
//                                                    ])->label(false);
                                            ?>
                                            <?=
                                            $form->field($trModel, 'qty', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('qty'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'rate', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('rate'), 'class' => 'form-control floating-label required'])
                                            ?>
                                            <?=
                                            $form->field($trModel, 'amount', ['options' => ['class' => 'col-md-4'],
                                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                            ])->textInput(['placeholder' => $trModel->getAttributeLabel('amount'), 'class' => 'form-control floating-label required', 'readonly' => $readonly])
                                            ?>
                                            <?= Html::hiddenInput('quantity', 228, ['id' => 'quantity']); ?>
                                            <?= Html::activeHiddenInput($trModel, 'is_serial_no'); ?>
                                        </div>


                                        <div class="col-md-1">
                                            <div class="mt22" >
                                                <?php
                                                $options = ['title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_machine'];
                                                echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
                                                ?>                                            
                                            </div>
                                        </div>
                                        <div class="col-sm-12 pad-10 mt15">
                                            <div class="col-sm-12">
                                                <table class="table table-hover table-padding table-vcenter hide-helpblock form-group-mb0 max-w-650 m-0-auto br-s-eee">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th class="pl5 br0"><?php //$trModel->getAttributeLabel('product_type')                   ?></th> -->
                                                            <th class="pl5 br0"><?= $trModel->getAttributeLabel('product_code') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('sr_no') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('qty') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('rate') ?></th>
                                                            <th class="br0"><?= $trModel->getAttributeLabel('amount') ?></th>

                                                            <th class="br0"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="append_machine">
                                                        <?php
                                                        if (!empty($SearchModel)) {
                                                            foreach ($SearchModel as $key => $detail) {
                                                                // $userHirarchyLevel->employee_code = $detail['level'];
                                                                $machine_name = Yii::$app->general->getforeignkey($detail->productCode, 'field_value');
                                                                $key = $detail->product_code . '_' . $detail->sr_no;
                                                                ?>
                                                                <?php
                                                                if ($detail->sr_no != '' || $detail->sr_no != null) {
                                                                    ?>
                                                                    <tr class="<?= $key ?>">
                                                                        <td><?= $machine_name ?><input type='hidden' class='product_code' name="TblBranchSaleTransaction[<?= $key ?>][product_code]" value="<?php echo $detail->product_code ?>"></td>
                                                                        <td><?= $detail->sr_no ?><input type='hidden' class='sr_no' name="TblBranchSaleTransaction[<?= $key ?>][sr_no]" value="<?php echo $detail->sr_no ?>"></td>
                                                                        <td><?= $detail->qty ?><input type='hidden' class='qty' name="TblBranchSaleTransaction[<?= $key ?>][qty]" value="<?php echo $detail->qty ?>"></td>
                                                                        <td><?= $detail->rate ?><input type='hidden' class='rate' name="TblBranchSaleTransaction[<?= $key ?>][rate]" value="<?php echo $detail->rate ?>"></td>
                                                                        <td><?= $detail->amount ?><input type='hidden' class='amount' name="TblBranchSaleTransaction[<?= $key ?>][amount]" value="<?php echo $detail->amount ?>"></td>
                                                                        <td class="pb8"><?= ' ' ?><a href='javascript:void(0);' class='remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right' title='Remove'><i class='fa fa-minus'></i></a></td>
                                                                    </tr>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <tr class="<?= $key ?>">
                                                                <input type='hidden' class='branch_sale_transaction_code' id='update-branch_sale_transaction_code' name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][branch_sale_transaction_code]" value="<?php echo $detail->branch_sale_transaction_code ?>">
                                                                <td><?= $machine_name ?><input type='hidden' class='product_code' id='update-product-code' name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][product_code]" value="<?php echo $detail->product_code ?>"></td>
                                                                <td><?= $detail->sr_no ?><input type='hidden' class='sr_no' name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][sr_no]" value="<?php echo $detail->sr_no ?>"></td>
                                                                <td><input type='text' class='qty form-control floating-label required' id='update-qty' placeholder="<?= $trModel->getAttributeLabel('qty') ?>" name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][qty]" value="<?php echo $detail->qty ?>"></td>
                                                                <td><input type='text' class='rate form-control floating-label required' id='update-rate' placeholder="<?= $trModel->getAttributeLabel('rate') ?>" name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][rate]" value="<?php echo $detail->rate ?>"></td>
                                                                <td><input type='text' readonly class='amount form-control floating-label required' id='update-amount' placeholder="<?= $trModel->getAttributeLabel('amount') ?>" name="TblBranchSaleTransactionUpdateDelete[<?= $key ?>][amount]" value="<?php echo $detail->amount ?>"></td>
                                                                <td class="pb8"><?= ' ' ?><a href='javascript:void(0);' class='remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right' title='Remove'><i class='fa fa-minus'></i></a></td>
                                                                </tr> 
                                                                <?php
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?= Html::hiddenInput('file_name', '', ['id' => 'file_name']); ?>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?php
                                    AjaxSubmitButton::begin([
                                        'label' => Yii::t('app', 'Save'),
                                        'id' => 'submit',
                                        'ajaxOptions' => [
                                            'type' => 'POST',
                                            'url' => Url::to(['update', 'id' => $model->branch_sale_code]),
                                            'beforeSend' => new JsExpression("function(data){  
                                                                    var errMsg = '';
                                                                   var materialType= $('#tblbranchsale-material_type').val();                                
                                                                   if(materialType=='0' && ($('#file_name').val())==''){                                                                                  
                                                                       errMsg += 'Please Attach File.';
                                                                   } else if(materialType=='1' && $('.append_machine tr').length==0){
                                                                        errMsg += 'Add Machine Details.';
                                                                   }
                                                                   if(errMsg != ''){
                                                                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+errMsg+'</div></div>');
                                                                        return false;
                                                                   }
                                                                   $('#loadercontent').show();
                                                                   $('#pageloader').show();
                                                            }"),
                                            'success' => new JsExpression('function(data){                             
                                                                            if (data.status == "success"){
                                                                                    window.location="' . \Yii::$app->request->getHostInfo() . '"+data.url;
                                                                            }else{
                                                                                $(\'#loadercontent\').hide();
                                                                                $(\'#pageloader\').hide();
                                                                                $("div.help-block").remove();
                                                                                var cnt=0;
                                                                                $.each(data, function(key, val) {
                                                                                    $("#"+key).after("<div class=\"help-block\">"+val+"</div>");
                                                                                    $("#"+key).closest(".form-group").addClass("error");
                                                                                });
                                                                                if(cnt==0 && typeof data.message != "undefined")                                           
                                                                                    bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle text-danger\'></i></div><div class=\'col-sm-10 padding-left-0\'>"+data.message+"</div></div>");

                                                                            }
                                                             }'),
                                            'error' => new JsExpression('function(){
//                                                                    $("#importModal").modal("toggle");
                                                             }'),
                                        ],
                                        'options' => ['class' => 'btn btn-primary',
                                            'type' => 'submit'],
                                    ]);
                                    AjaxSubmitButton::end();
                                    ?>
                                    <?php // Yii::$app->controls->cancel($model, 'index'); ?>
                                    <?php
//                                        Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary submit_btn'])
                                    ?>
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

<?php // $this->render('_excel_popup')  ?>



<?php
$script = "
    Dropzone.autoDiscover = false;
    $('.import_area').hide();
    $('.manual_area').show();
    
    $('#tblbranchsale-material_type').on('change', function(){
        var materialType = $(this).val();
        $('.import_area').hide();
        $('.manual_area').hide();
        if(materialType == 0) {
            $('.import_area').show();
        } else if(materialType == 1) {
            $('.manual_area').show();
        }
    });

    $('.append_machine').on('change', '#update-qty', function () {
        var qty=$(this).closest('tr').find('#update-qty').val();
        var row = $(this).closest('tr').index()
        var product_code=$(this).closest('tr').find('#update-product-code').val();
        var from_user_code = $('#tblbranchsale-from_user_code').val();
        var fetchedQty = $('#tblBranchSaleTransactionUpdateData-qty'+row).val();
        var fetchedRate = $('#tblBranchSaleTransactionUpdateData-rate'+row).val();
        var rate=$(this).closest('tr').find('#update-rate').val();
        var err = '';
        if(qty <= 0){
            err += 'Quantity must be positive.<br/>';
        }
        if(rate <= 0){
            err += 'Rate must be positive.<br/>';
        }
        var calculationFlag = 0;
        if(product_code != '' && product_code != null && product_code != undefined){
            $.ajax({
                type: 'post',
                async: false,
                url:'" . Url::to(['/inventory/tbl-material-stock/get-user-spare-qty']) . "',
                data: {'product_code':product_code, 'user_code':from_user_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        var totalQtyofSpare = parseFloat(obj.qty) + parseFloat(fetchedQty);
                        if(totalQtyofSpare >= qty)
                        {
                            calculationFlag= 1;
                        }
                        else{
                            err += 'Please add valid Quantity.<br/>';
                        }
                     
                }else{
                    err += 'Something went wrong can\'t fetch data.<br/>';
                }
                },
                error:function(data){
                    err += data;
                }
            });
        }
        if(calculationFlag == 1 && err == ''){
            var amount = rate * qty;
            $(this).closest('tr').find('#update-amount').val(amount);
            calculationFlag = 0;
        }
        else{
            $(this).closest('tr').find('#update-qty').val(fetchedQty);
            // var rate =$(this).closest('tr').find('#update-rate').val();
            var amount = fetchedRate * fetchedQty;
            $(this).closest('tr').find('#update-amount').val(amount);
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
            // alert('error');
        }
    });
    
    $('.append_machine').on('change', '#update-rate', function () {
        var row = $(this).closest('tr').index()
        var fetchedQty = $('#tblBranchSaleTransactionUpdateData-qty'+row).val();
        var fetchedRate = $('#tblBranchSaleTransactionUpdateData-rate'+row).val();
        var qty=$(this).closest('tr').find('#update-qty').val();
        var rate=$(this).closest('tr').find('#update-rate').val();
        var err = '';
        if(qty <= 0){
            err += 'Quantity must be positive.<br/>';
        }
        if(rate <= 0){
            err += 'Rate must be positive.<br/>';
        }
        if(err == ''){
            $(this).closest('tr').find('#update-amount').val(rate * qty);
        }
        else{
            $(this).closest('tr').find('#update-qty').val(fetchedQty);
            $(this).closest('tr').find('#update-rate').val(fetchedRate);
            var amount = fetchedRate * fetchedQty;
            $(this).closest('tr').find('#update-amount').val(amount);
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
            // alert('error');
        }
    });


window.onload=fetchTableValue();

function fetchTableValue(){
    var table=$('.append_machine').find('tr');
    var i
    for(i=0; i<table.length; i++){
        var product_code=$(table[i]).find('.product_code').val();
        var qty=$(table[i]).find('.qty').val();
        var rate=$(table[i]).find('.rate').val();
        var sr_no=$(table[i]).find('.sr_no').val();
        var tr_class = product_code+'_'+sr_no;
        var append_data = '<tr class='+tr_class+'>';
        append_data += '<input type=\'hidden\' class=\'product_code\' id =\'tblBranchSaleTransactionUpdateData-product_code'+i+'\' name=\'TblBranchSaleTransactionUpdateData['+tr_class+'][product_code]\' value='+product_code+'>';
        append_data += '<input type=\'hidden\' class=\'sr_no\' id =\'tblBranchSaleTransactionUpdateData-sr_no'+i+'\' name=\'TblBranchSaleTransactionUpdateData['+tr_class+'][sr_no]\' value='+sr_no+'>';
        append_data += '<input type=\'hidden\' class=\'qty\' id =\'tblBranchSaleTransactionUpdateData-qty'+i+'\' name=\'TblBranchSaleTransactionUpdateData['+tr_class+'][qty]\' value='+qty+'>';
        append_data += '<input type=\'hidden\' class=\'rate\' id =\'tblBranchSaleTransactionUpdateData-rate'+i+'\' name=\'TblBranchSaleTransactionUpdateData['+tr_class+'][rate]\' value='+rate+'>';
        append_data += '<input type=\'hidden\' class=\'amount\' id =\'tblBranchSaleTransactionUpdateData-amount'+i+'\' name=\'TblBranchSaleTransactionUpdateData['+tr_class+'][amount]\' value='+rate * qty+'>';
        append_data += '</tr>';
        $('.append_machine').append(append_data);
    }
}


    $('#tblbranchsaletransaction-rate').on('change', function(){
        var err = '';
        var rate = $(this).val();
        var qty = $('#tblbranchsaletransaction-qty').val();
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Quantity must be a Number.<br/>';
           }
           if(qty <= 0){
                err += 'Quantity must be positive.<br/>';
            }
        }
        if(rate != ''){
            if(isNaN(rate)){
                err += 'Rate must be a Number.<br/>';
            }
            if(rate <= 0){
                err += 'Rate must be positive.<br/>';
            }
        }
        if(err == ''){
            var amount = qty * rate;
            console.log(amount);
            $('#tblbranchsaletransaction-amount').val(amount);
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });

    $('#tblbranchsaletransaction-qty').on('change', function(){
        var err = '';
        var qty = $(this).val();
        var rate = $('#tblbranchsaletransaction-rate').val();
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Quantity must be a Number.<br/>';
           }
           if(qty <= 0){
                err += 'Quantity must be positive.<br/>';
            }
        }
        if(rate != ''){
            if(isNaN(rate)){
                err += 'Rate must be a Number.<br/>';
            }
            if(rate <= 0){
                err += 'Rate must be positive.<br/>';
            }
        }
        if(err == ''){
            var amount = qty * rate;
            console.log(amount);
            $('#tblbranchsaletransaction-amount').val(amount);
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    
    $('#tblbranchsaletransaction-product_code').on('change',function(){
        var err = '';
        var product_code = $(this).val();
        var from_user_code = $('#tblbranchsale-from_user_code').val();

        if(product_code != '' && product_code != null && product_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/inventory/tbl-material-stock/get-user-spare-qty']) . "',
                data: {'product_code':product_code, 'user_code':from_user_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#quantity').val(obj.qty);
                      
                    }else{
                        $('#quantity').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    });

    $('#add_machine').on('click', function(){
        var err = '';
        $('#master-fields').addClass('disabled_div');
        var machine_type = $('#tblbranchsaletransaction-product_type').val();
        var fetchedQty = parseFloat($('#quantity').val());
        if(machine_type == ''){
            err += 'Machine Type can not be Blank.<br/>';
        }
        var machine = $('#tblbranchsaletransaction-product_code').val();
        if(machine == ''){
            err += 'Machine Code can not be Blank.<br/>';
        }
        var sr_no = $('#tblbranchsaletransaction-sr_no').val();
        var qty = $('#tblbranchsaletransaction-qty').val();
        var rate = $('#tblbranchsaletransaction-rate').val();
        var amount = $('#tblbranchsaletransaction-amount').val();
        var is_serial_no = $('#tblbranchsaletransaction-is_serial_no').val();
        if(sr_no == '' && is_serial_no==1){
            err += 'Serial No can not be Blank.<br/>';
        }
        if(qty != ''){
            if(isNaN(qty)){
                err += 'Qty must be a Number.<br/>';
            }
            if(qty > fetchedQty)
            {
                err += 'Selected user not have that much stock of selected spare.<br/>';
            } 
            if(qty <= 0){
                err += 'Quantity must be positive.<br/>';
            }
        } else {
            err += 'Qty can not be Blank.<br/>';
        }
        if(rate != ''){
            if(isNaN(rate)){
                err += 'Rate must be a Number.<br/>';
            }
            if(rate <= 0){
                err += 'Rate must be positive.<br/>';
            }
        } else {
            err += 'Rate can not be Blank.<br/>';
        }
        if(amount != ''){
            if(isNaN(amount)){
                err += 'Amount must be a Number.<br/>';
            }
            if(rate <= 0){
                err += 'Amount must be positive.<br/>';
            }
        } else {
            err += 'Amount can not be Blank.<br/>';
        }
        if(err == ''){
            var tr_class = machine+'_'+sr_no;
            var machine_type_name = $('#tblbranchsaletransaction-product_type option:selected').text();
            var machine_name = $('#tblbranchsaletransaction-product_code option:selected').text();
            var append_data = '<tr class='+tr_class+'>';
            //append_data += '<td>'+machine_type_name+'<input type=\'hidden\' class='' name=\'TblBranchSaleTransaction['+tr_class+'][product_type]\' value='+machine_type+'></td>';
            append_data += '<td>'+machine_name+'<input type=\'hidden\' class=\'product_code\' name=\'TblBranchSaleTransactionUpdate['+tr_class+'][product_code]\' value='+machine+'></td>';
            append_data += '<td>'+sr_no+'<input type=\'hidden\' class=\'sr_no\' name=\'TblBranchSaleTransactionUpdate['+tr_class+'][sr_no]\' value='+sr_no+'></td>';
            append_data += '<td>'+qty+'<input type=\'hidden\' class=\'qty\' name=\'TblBranchSaleTransactionUpdate['+tr_class+'][qty]\' value='+qty+'></td>';
            append_data += '<td>'+rate+'<input type=\'hidden\' class=\'rate\' name=\'TblBranchSaleTransactionUpdate['+tr_class+'][rate]\' value='+rate+'></td>';
            append_data += '<td>'+amount+'<input type=\'hidden\' class=\'amount\' name=\'TblBranchSaleTransactionUpdate['+tr_class+'][amount]\' value='+amount+'></td>';
            append_data += '<td class=\'pb8\'><a href=\'javascript:void(0);\' class=\'remove_machine btn btn-effect-ripple btn-fab btn-fab-xs btn-danger product-del pull-right\' title=\'Remove\'><i class=\'fa fa-minus\'></i></a></td>';
            append_data += '</tr>';
            $('.append_machine').append(append_data);
            $('#tblbranchsaletransaction-product_type').val('');
            $('#tblbranchsaletransaction-product_code').val('');
            $('#tblbranchsaletransaction-sr_no').val('');
            $('#tblbranchsaletransaction-qty').val('');
            $('#tblbranchsaletransaction-rate').val('');
            $('#tblbranchsaletransaction-amount').val('');
            $('#tblbranchsaletransaction-is_serial_no').val('');
            $('#tblbranchsaletransaction-sr_no, #tblbranchsaletransaction-qty, #tblbranchsaletransaction-rate, #tblbranchsaletransaction-amount').trigger('change');
        } else {
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+err+'</div></div>');
        }
    });
    $(document).on('click', '.remove_machine', function () {
        var product_code=$(this).closest('tr').find('.product_code').val();
        var user_code = $('#tblbranchsale-from_user_code').val();
        var branch_sale_code = $('#branch_sale_code').val();
        var sr_no=$(this).closest('tr').find('.sr_no').val();
        var qty=$(this).closest('tr').find('.qty').val();
        var rate=$(this).closest('tr').find('.rate').val();
        var amount=$(this).closest('tr').find('.amount').val();

        $.ajax({
            type: 'post',
            url:'" . Url::to(['/inventory/tbl-branch-sale/check-product']) . "',
            data: {'product_code':product_code,'user_code':user_code,'branch_sale_code':branch_sale_code},
            success: function(data) {                                        
                var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                    var tr_class = product_code+'_'+sr_no;
                    var append_data = '<tr class='+tr_class+'>';
                    append_data += '<input type=\'hidden\' class=\'product_code\' name=\'TblBranchSaleTransactionDelete['+tr_class+'][product_code]\' value='+product_code+'>';
                    append_data += '<input type=\'hidden\' class=\'sr_no\' name=\'TblBranchSaleTransactionDelete['+tr_class+'][sr_no]\' value='+sr_no+'>';
                    append_data += '<input type=\'hidden\' class=\'qty\' name=\'TblBranchSaleTransactionDelete['+tr_class+'][qty]\' value='+qty+'>';
                    append_data += '<input type=\'hidden\' class=\'rate\' name=\'TblBranchSaleTransactionDelete['+tr_class+'][rate]\' value='+rate+'>';
                    append_data += '<input type=\'hidden\' class=\'amount\' name=\'TblBranchSaleTransactionDelete['+tr_class+'][amount]\' value='+amount+'>';
                    append_data += '</tr>';
                    $('.append_machine').append(append_data);
                }
            },
            error:function(data){
            }
        });
        $(this).closest('tr').remove();
    });
    
    $('#tblbranchsaletransaction-sr_no').on('change', function (){
        if($(this).val() != ''){
            $('#tblbranchsaletransaction-qty').val('1');
            $('#tblbranchsaletransaction-qty').trigger('change');
            $('#tblbranchsaletransaction-qty').prop('readonly', true);
        } else {
            $('#tblbranchsaletransaction-qty').prop('readonly', false);
        }
    });
    $(document).on('change','#tblbranchsaletransaction-product_code', function() { 
    $('#tblbranchsaletransaction-is_serial_no').val('');
        checkSrNo();
    });

    function checkSrNo(){
        var machine_code = $('#tblbranchsaletransaction-product_code').val();
        if(machine_code != '' && machine_code != null && machine_code != undefined){
            $.ajax({
                type: 'post',
                url:'" . Url::to(['/complaint/tbl-complaint/check-sr-no']) . "',
                data: {'machine_code':machine_code},
                success: function(data) {                                        
                    var obj = $.parseJSON(data);
                    if (obj.status == 'success')
                    {
                        $('#tblbranchsaletransaction-is_serial_no').val(obj.sr_no);
                      
                    }else{
                        $('#tblbranchsaletransaction-is_serial_no').val('');
                    }
                },
                error:function(data){

                }
            });
        }

    }
";
$this->registerJs($script, View::POS_END, 'branch-sale');
?> 	