<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use demogorgorn\ajax\AjaxSubmitButton;
use yii\web\JsExpression;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Item Mapping');
$this->params['backUrl'] = Url::to(['/usermanagement/tbl-user-item-mapping/index']);
?>
<?php //echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>
<div class="block shadow-z-1 paddingview">
 
    <div class="block shadow-z-1 paddingview hide_search_filter">
        <div class="block-title">
            <h1><?= $role?> Role Items</h1>
            <?php
            $title = Yii::t('app', 'Add Product');
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'title' => $title, 'class' => 'btn btn-effect-ripple mr15 pd12 btn-fab btn-fab-xs btn-danger product-del pull-right', 'id' => 'add_product_detail'];
            echo GhostHtml::a_alert('<i id = "" class="fa fa-plus"></i>', ['#'], $options)
            ?> 
        </div>
            <?php
            $attribute = [
                ['attribute' => 'mapped_item_code', 'enableSorting' => false],
                ['attribute' => 'product_code', 'enableSorting' => false,'value' => function($model) {
                    return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                }],
                ['attribute' => 'product_type','enableSorting' => false]
            ];
            $grid_option = [
                'id' => 'usermanagement-item-mapping-detail',
                'attributes' => $attribute,
                'active_column' => false,
                'actions' => [
                    'delete_product_detail' => function ($url, $model) {
                        $class = ' btn margin0_10 pd0 ';
                        $title = 'Delete';
                        $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_product_detail ml15 ', 'data-user_item_mapping_code' => $model->user_item_mapping_code, 'disabled' => ''];
                        return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/usermanagement/tbl-user-item-mapping/delete-product', 'user_item_mapping_code' => $model->user_item_mapping_code], $options);
                    },
                ]
            ];
            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>
    </div>
</div>


<div class="addProductDetailModel">

    <div class="modal modal-default fade" id="addProductDetailModelView" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                    <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Add Product') ?></h4>
                </div>

                <div class="panel">
                    <div class="panel-body">
                        <div class='row pad-10'>

                            <div class="col-sm-12">
                            <?php
                                $form = ActiveForm::begin([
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
                                <div class="col-sm-6 disabled_div">
                                    <?= Yii::$app->dropdown->dropdown('role', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-12', $model->getAttributeLabel('role_name'), false, 'role_name', false); ?>
                                </div>
                                <div class="col-sm-6">
                                    <?php
                                    echo Html::hiddenInput('spare_type', 'spare_type', ['id' => 'spare_type']);
                                    echo Html::hiddenInput('machine_type', 'machine_type', ['id' => 'machine_type']);
                                    echo Html::hiddenInput('role_mapping', false, ['id' => 'role_mapping']);
                                    $depends = 'spare_type,machine_type,role_mapping';
                                    $model->product_code = '';
                                        echo Yii::$app->dropdown->machineSpare($model, $form, $depends, 'product_code', FALSE, FALSE, 'col-sm-12', 'fa fa-cogs fa-1halfx text-muted', 'Select Product', '', TRUE);
                                    ?>
                                </div>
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


</div>

<div id="ComplaintLogView"></div>


<?php
$script = "
$(document).ready(function(){
    $(document).on('click','.delete_product_detail',function(e){
        var id= $(this).attr('data-user_item_mapping_code');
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
                            url: '" . Url::to(['/usermanagement/tbl-user-item-mapping/delete-product']) . "',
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
});
$(document).on('click','#add_product_detail',function(e){
    $('#addProductDetailModelView').modal('toggle'); 
});";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>      