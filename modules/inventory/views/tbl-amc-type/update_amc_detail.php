<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

//use yii\grid\GridView;
?>

<?php
$form = ActiveForm::begin([
            'validateOnBlur' => true,
            'errorCssClass' => 'error',
            'fieldConfig' => [
                'errorOptions' => ['class' => 'help-block'],
                'options' => ['class' => 'form-group mb0 col-md-12 padding-left-0 padding-right-0'],
            ],
        ]);
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Machine Details</h2></div>

    <?php
    $attribute = [
            ['attribute' => 'amc_type_detail_code', 'enableSorting' => false],
            ['attribute' => 'product_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            }],
            ['attribute' => 'sr_no',
            'format' => 'raw',
            'contentOptions' => ['style' => 'width:150px'],
            'enableSorting' => false,
            'value' => function ($model, $key, $index) use ($form, $updatedRecord) {
                if ($model->allowEditSrNo() || ($model->sr_no == '' && $updatedRecord == true)) {
                    return $form->field($model, '[' . $index . ']sr_no')->textInput(['value' => $model->sr_no, 'class' => 'form-control update_sr_no',])->label(FALSE);
                } else {
                    return Html::activeHiddenInput($model, '[' . $index . ']sr_no', ['value' => $model->sr_no]) . $model->sr_no;
                }
            }],
            ['attribute' => 'password', 'enableSorting' => false],
            ['attribute' => 'warranty_period', 'enableSorting' => false, 'value' => function($model) {
                $dispDate = Yii::$app->general->getforeignkey($model->detailCode, 'amc_datetime');
                return $model->getWarrantyPeriod($dispDate, 'month') . ' ' . Yii::t('app', 'Month');
            }],
            ['attribute' => 'warranty_till_date', 'enableSorting' => false, 'label' => 'Warranty End Date', 'value' => function($model) {
                return !empty($model->warranty_till_date) ? date('d-m-Y', strtotime($model->warranty_till_date)) : $model->warranty_till_date;
            }],
        //counting Warranty Remains in Days
        ['label' => 'Warranty Remain', 'enableSorting' => false, 'value' => function($model) {
                if (!empty($model->warranty_till_date)) {
                    $Date = date_create(date('Y-m-d'));
                    if ($tillDate = date_create(date('Y-m-d', strtotime($model->warranty_till_date))) < $Date) {
                        return '0 Days';
                    } else {
                        $tillDate = date_create(date('Y-m-d', strtotime($model->warranty_till_date)));
                        $diff = date_diff($tillDate, $Date);
                        $difference = $diff->format("%a");
                        return $difference . ' ' . Yii::t('app', 'Days');
                    }
                } else {
                    return 'N/A';
                }
            }],
    ];
    $grid_option = [
        'id' => 'amc-type-detail-view',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($ddataProvider, $dsearchModel, $grid_option);
    ?>
    <div class="form-group">
        <?=
        Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-primary', 'value' => 'update', 'name' => 'update'])
        ?>
        <?php
//        Html::submitButton(Yii::t('app', 'Update and Mail'), ['class' => 'btn btn-primary', 'value' => 'update_and_mail', 'name' => 'update'])
        ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>