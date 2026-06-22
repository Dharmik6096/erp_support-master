<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\web\View;
use yii\helpers\Html;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;

$action = Url::to(['accept-material']);
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-stock/index']);
?>
<?php
$this->title = Yii::t('app', 'Accept Material');
?>
<?php
if (isset($userwise) && $userwise) {
    $action = Url::to(['accept-material-user-wise']);
    echo $this->render('_search', ['model' => $searchModel]);
}
?>
<div class="panel panel-default panel-grid panel-main">

    <div class="panel-body">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'material-intransit',
                    'action' => $action,
        ]);
        ?>
        <div class="set_scroll_grid">   
            <?php
            echo Html::hiddenInput('status', '', ['id' => 'status']);
            $array = $dataProvider->getModels();
            $isSrno = isset($array->sr_no) ? 'readOnly' : '';
            $attribute = [
                    ['class' => 'kartik\grid\CheckboxColumn',
                    'rowSelectedClass' => GridView::TYPE_SUCCESS,
                    'headerOptions' => ['class' => 'skip-export'], 'contentOptions' => ['class' => 'skip-export'],
                    'checkboxOptions' => function($model) {
                        return ['class' => 'checkbox grid_checkbox', 'value' => $model['intransit_code']];
                    }],
                    ['attribute' => 'product_code', 'value' => function($model) {
                        return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                    }, 'filter' => false],
                    ['attribute' => 'sr_no', 'filter' => false],
                    ['attribute' => 'qty', 'filter' => false],
                    ['attribute' => 'qty',
                    'format' => 'raw',
                    'label' => Yii::t('app', 'Accept Qty'),
                    'value' => function ($model, $key, $index) use ($form) {
                        $readonly = !empty($model->sr_no) ? true : false;
                        return Html::activeHiddenInput($model, '[' . $index . ']intransit_code', ['value' => $model->intransit_code]) . $form->field($model, '[' . $index . ']qty')->textInput(['class' => 'form-control number-validate', 'data-val' => $model->qty, 'value' => $model->qty, 'readonly' => $readonly])->label(FALSE);
                    }, 'filter' => false
                ],
                    ['attribute' => 'type', 'value' => function($model) {
                        return ($model->type == 0) ? 'New' : 'Faulty';
                    }, 'filter' => false],
                    ['attribute' => 'from_user_code', 'value' => function($model) {
                        return Yii::$app->general->getforeignkey($model->userCode, 'name');
                    }, 'filter' => false],
                    ['attribute' => 'from_org_master_code', 'value' => function($model) {
                        return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
                    }, 'filter' => false],
                    ['attribute' => 'invoice_no', 'filter' => false],
                    ['attribute' => 'grep_no', 'filter' => false],
                    ['attribute' => 'created_at', 'label' => Yii::t('app', 'Transaction Date'), 'filter' => false, 'value' => function($model) {
                        return Yii::$app->controls->view_date($model->created_at);
                    }],
                    ['attribute' => 'remarks', 'filter' => false],
            ];

            $grid_option = [
                'id' => 'material-intransit-list',
                'attributes' => $attribute,
                'active_column' => false,
                'showPageSummary' => false,
            ];

            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option, ['#'], false);
            ?>
        </div>
        <div class="panel-footer" >
            <?php
            if (!empty($dataProvider->getModels())) {
                echo Html::button(Yii::t('app', 'Accept'), ['class' => 'btn btn-primary submit_btn', 'button' => 'save', 'id' => 'adjust', 'name' => 'adjust']);
                echo Html::button(Yii::t('app', 'Reject'), ['class' => 'btn btn-primary submit_btn', 'id' => 'reject', 'name' => 'reject']);
            }
            ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<?php
$script = '
        $(".kv-panel-before").hide();
        $(".kv-panel-after").hide();
        $("#adjust").click(function() {
          $("#status").val("adjust");
            var len = $("input[class=\"checkbox grid_checkbox kv-row-checkbox\"]:checked").length;
            if(len == 0){
            bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Please Select Atleast One Product.</div></div>");
                return false;
                 } else {
                $("#material-intransit").submit();
                }
                });

                $("tr td input").not(".checkbox").prop("disabled", true);
                $(".checkbox").on("click", function(){
                var checkIndex = $(".checkbox").index(this);
                var SelectClass = "tblmaterialintransit-" + checkIndex + "-";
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
                

        $("#reject").click(function() {
            $("#status").val("reject");
            var len = $("input[class=\"checkbox grid_checkbox kv-row-checkbox\"]:checked").length;
            if(len == 0){
            bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Please Select Atleast One Product.</div></div>");
                return false;
                 } else {
                $("#material-intransit").submit();
                }
                });

                $("tr td input").not(".checkbox").prop("disabled", true);
                $(".checkbox").on("click", function(){
                var checkIndex = $(".checkbox").index(this);
                var SelectClass = "tblmaterialintransit-" + checkIndex + "-";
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

        ';
$this->registerJs($script, View::POS_END, '  material-intransit');


