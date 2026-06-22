<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\web\View;
use yii\helpers\Html;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;

$action = Url::to(['transffer-stock']);
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-stock/index']);
?>
<?php
$this->title = Yii::t('app', 'Transfer Material Userwise');
?>
<?php
if (isset($userwise) && $userwise) {
    $action = Url::to(['transffer-stock-user-wise']);
    echo $this->render('_search_userwise', ['model' => $searchModel]);
}
?>
<div class="panel panel-default panel-grid panel-main">

    <div class="panel-body">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'transfer-stock-user-wise',
                    'action' => $action,
        ]);
        ?>
        <div class="set_scroll_grid">   
            <?php
            $array = $dataProvider->getModels();
            $attribute = [
                ['class' => 'kartik\grid\CheckboxColumn',
                    'rowSelectedClass' => GridView::TYPE_SUCCESS,
                    'headerOptions' => ['class' => 'skip-export'], 'contentOptions' => ['class' => 'skip-export'],
                    'checkboxOptions' => function($model) {
                return ['class' => 'checkbox grid_checkbox', 'value' => $model['material_stock_code']];
            }],
                ['attribute' => 'product_code', 'value' => function($model) {
                        return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                    }, 'filter' => false],
                ['attribute' => 'sr_no', 'filter' => false],
                ['attribute' => 'qty', 'filter' => false],
                ['attribute' => 'qty',
                    'format' => 'raw',
                    'label' => Yii::t('app', 'Transfer Qty'),
                    'value' => function ($model, $key, $index) use ($form) {
                        $readonly = !empty($model->sr_no) ? true : false;
                        return Html::activeHiddenInput($model, '[' . $index . ']material_stock_code', ['value' => $model->material_stock_code]) . $form->field($model, '[' . $index . ']qty')->textInput(['class' => 'form-control number-validate', 'data-val' => $model->qty, 'value' => $model->qty, 'readonly' => $readonly])->label(FALSE);
                    }, 'filter' => false
                        ],
                        ['attribute' => 'type', 'value' => function($model) {
                                return ($model->type == 0) ? 'New' : 'Faulty';
                            }, 'filter' => false],
                        ['attribute' => 'invoice_no', 'filter' => false],
                        ['attribute' => 'grep_no', 'filter' => false],
                        ['attribute' => 'dispatch_date', 'label' => Yii::t('app', 'Date'), 'filter' => false, 'value' => function($model) {
                                return Yii::$app->controls->view_date($model->dispatch_date);
                            }],
                        ['attribute' => 'remarks', 'filter' => false],
//                ['attribute' => 'user_code', 'value' => function($model) {
//                        return Yii::$app->general->getforeignkey($model->userCode, 'name');
//                    }, 'filter' => false],
//                ['attribute' => 'org_master_code', 'value' => function($model) {
//                        return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
//                    }, 'filter' => false],
                    ];

                    $grid_option = [
                        'id' => 'transffer-stock-list',
                        'attributes' => $attribute,
                        'active_column' => false,
                        'showPageSummary' => false,
                    ];

                    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option, ['#'], false);
                    ?>
                </div>
                <div class="" >
                    <div class="col-sm-12">
                        <?php
                        // Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'to_org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select To Party');
                        //Yii::$app->dropdown->orgDropdown($txnModel, $form, 'to_org_master_code', 'Select To Party', 'fa fa-group fa-1halfx text-muted', 'col-md-3', false, false, 'ORGANIZATION_TYPE', 'PARTY', FALSE, ['228']); 
                        ?>
                        <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                        <?=
                        // Yii::$app->dropdown->depend_dropdown('party', $txnModel, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'to_org_master_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select To Party');
                        Yii::$app->dropdown->orgDropdown($txnModel, $form, 'to_org_master_code', 'Select To Party', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-3', false, false, 'ORGANIZATION_TYPE', 'PARTY', false, [], ['228'], false);
                        ?>
                        <?= Html::hiddenInput('check_bi', 1, ['id' => 'check_bi']); ?>
                        <?= Html::hiddenInput('user_type', FALSE, ['id' => 'user_type']); ?>
                        <?= Html::hiddenInput('is_active', FALSE, ['id' => 'is_active']); ?>
                        <?php // Yii::$app->dropdown->OrganizationUser($model, $form, 'to_user_code', 'Select To User', 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false); ?>
                        <?= Html::hiddenInput('user_filter', true, ['id' => 'tblmaterialstocktransaction-user_filter']); ?>
                        <?= Html::hiddenInput('checkRls', false, ['id' => 'tblmaterialstocktransaction-checkRls']); ?>
                        <?= Yii::$app->dropdown->orgUser($txnModel, $form, 'tblmaterialstocktransaction-to_org_master_code,tblmaterialstocktransaction-user_filter,tblmaterialstocktransaction-checkRls,user_type,is_active,check_bi', 'to_user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select To User'); ?>
                        <!--                    <div class="col-md-3">
                        <?= Yii::$app->controls->date($txnModel, $form, 'transaction_date', 'form-control-wrapper form-group col-sm-2', false, false, false, false, false, false, 'Date'); ?>
                                            </div>-->
                        <?=
                        $form->field($txnModel, 'remarks', ['options' => ['class' => 'col-md-3'],
                            'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                        ])->textInput(['placeholder' => $txnModel->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                        ?>
                    </div>
                    <?php
                    if (!empty($dataProvider->getModels())) {
                        echo Html::button(Yii::t('app', 'Transfer'), ['class' => 'btn btn-primary submit_btn', 'id' => 'adjust']);
                    }
                    ?>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <?php
            $script = '
        $(".kv-panel-before").hide();
        $(".kv-panel-after").hide();
        $("#adjust").click(function() {
            var len = $("input[class=\"checkbox grid_checkbox kv-row-checkbox\"]:checked").length;
            if(len == 0){
            bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Please Select Atleast One Product.</div></div>");
                return false;
            } else {
                $("#transfer-stock-user-wise").submit();
            }
        });
        
        $("tr td input").not(".checkbox").prop("disabled", true);
        $(".checkbox").on("click", function(){
            var checkIndex = $(".checkbox").index(this);
            var SelectClass = "tblmaterialstock-" + checkIndex + "-";
            $("input[id*=\'"+SelectClass+"\']").prop("disabled", !$(this).is(":checked"));
        });
        
        $(".select-on-check-all").on("click", function(){
            $("tr td input").not(".checkbox").prop("disabled", !$(this).is(":checked"));
        });
            
         
        $(".number-validate").on("blur", function(){
            var oldVal = $(this).attr("data-val");
            var newVal = $(this).val();
            if(newVal != ""){
                if($.isNumeric(newVal)) {
                    if(newVal > parseFloat(oldVal)){
                        $(this).focus();
                        $(".submit_btn").addClass("disabled_div");
                        } else {
                        $(".submit_btn").removeClass("disabled_div");
                    }
                }
            }
        });
        $(document).on("change","#tblmaterialstocktransaction-user_filter", function() {
             var newVal = $(this).val();
                if(newVal==1){
                   $("#checkRls").val("0");
                }else{
                   $("#checkRls").val("1");
                }
                $("#checkRls").trigger("change");
        });
      ';
            $this->registerJs($script, View::POS_END, 'transfer-stock-user-wise');

            