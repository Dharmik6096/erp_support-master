<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\View;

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
        ['attribute' => 'dispatch_detail_code', 'enableSorting' => false],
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
        ['attribute' => 'warranty_month',
            'label' => 'Warranty(Month)',
            'format' => 'raw',
            'contentOptions' => ['style' => 'width:150px'],
            'enableSorting' => false,
            'value' => function($model, $key, $index) use ($form, $updatedRecord) {
                $dispDate = Yii::$app->general->getforeignkey($model->detailCode, 'dispatch_datetime');
                $period = $model->getWarrantyPeriod($dispDate, 'month');
                $model->warranty_month = $period;
                if ($model->allowEditSrNo() || ($updatedRecord == true)) {
                    return '<span class=\'warranty_month\'>' . $form->field($model, '[' . $index . ']warranty_month')->textInput(['value' => $model->warranty_month, 'class' => 'form-control update_warranty_month', 'data-val' => $model->warranty_month])->label(FALSE) . '</span>';
                } else {
                    return Html::activeHiddenInput($model, '[' . $index . ']warranty_month', ['value' => $model->warranty_month]) . $model->warranty_month;
                }
            }],
        ['attribute' => 'warranty_till_date',
            'format' => 'raw',
            'contentOptions' => ['style' => 'width:150px'],
            'enableSorting' => false,
            'label' => 'Warranty End Date',
            'value' => function($model, $key, $index) use ($form, $updatedRecord) {
                $model->warranty_till_date = !empty($model->warranty_till_date) ? date('d-m-Y', strtotime($model->warranty_till_date)) : $model->warranty_till_date;
                if ($model->allowEditSrNo() || ($updatedRecord == true)) {
                    return '<span class=\'warranty_till_date\'>' . $form->field($model, '[' . $index . ']warranty_till_date')->textInput(['value' => $model->warranty_till_date, 'class' => 'form-control update_warranty_month', 'readOnly' => true])->label(FALSE) . '</span>';
                } else {
                    return Html::activeHiddenInput($model, '[' . $index . ']warranty_till_date', ['value' => $model->warranty_till_date]) . $model->warranty_till_date;
                }
            }],
            //counting Warranty Remains in Days
//        ['label' => 'Warranty Remain', 'enableSorting' => false, 'value' => function($model) {
//                if (!empty($model->warranty_till_date)) {
//                    $Date = date_create(date('Y-m-d'));
//                    if ($tillDate = date_create(date('Y-m-d', strtotime($model->warranty_till_date))) < $Date) {
//                        return '0 Days';
//                    } else {
//                        $tillDate = date_create(date('Y-m-d', strtotime($model->warranty_till_date)));
//                        $diff = date_diff($tillDate, $Date);
//                        $difference = $diff->format("%a");
//                        return $difference . ' ' . Yii::t('app', 'Days');
//                    }
//                } else {
//                    return 'N/A';
//                }
//            }],
            //counting end warranty enddate
//        ['label' => 'Warranty End Date', 'enableSorting' => false, 'value' => function($model) {
//                $date = Yii::$app->general->getforeignkey($model->detailCode, 'dispatch_datetime');
//                $warrtyDays = (int) $model->warranty_period;
//                $warrtyDate = !empty($date) ? $date : '0';
//                if ($warrtyDays !== 0) {
//                    $end_date = date('d-m-Y', strtotime(" +" . $warrtyDays . "days", strtotime($warrtyDate))) . PHP_EOL;
//                    return $end_date;
//                }
//                return 'N/A';
//            }],
    ];
    $grid_option = [
        'id' => 'dispatch-detail',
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
<?php
$script = "
     $(document).on('change','span.warranty_month input', function() { 
        var tr_key = $(this).closest('tr').attr('data-key');
        var tr_val = $(this).attr('data-val');
          getWarratyTill(tr_key,tr_val);
    });
    
    function getWarratyTill(tr_key,tr_val){
        $('#tbldispatchdetail-'+tr_key+'-warranty_till_date').val('');
        var Warnty = $('#tbldispatchdetail-'+tr_key+'-warranty_month').val(); 
        var CurrentDates =  '" . date('d-m-Y', strtotime($mainModel->dispatch_datetime)) . "';
        var CurrentDate  = '';
       
        if(Warnty < tr_val){
            $('#tbldispatchdetail-'+tr_key+'-warranty_month').val(tr_val); 
            $('#tbldispatchdetail-'+tr_key+'-warranty_month').trigger('focus');
            bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Not Allow to reduce Warranty.</div></div>');
        }
        if(Warnty !='' && CurrentDates != '') {
            CurrentDates = CurrentDates.split('-');
            CurrentDates = CurrentDates[2]+'-'+CurrentDates[1]+'-'+CurrentDates[0];
            CurrentDate =  new Date(CurrentDates);
            currentDt = CurrentDate.getDate(); 
            CurrentDate.setMonth( CurrentDate.getMonth() + parseFloat(Warnty));
            var dt=CurrentDate;
            if (dt.getDate() != currentDt) {
                dt.setDate(0);
            }
            var date =dt.getDate();
            if(date < 10){
                date='0'+date;
            }
            var month=dt.getMonth()+1;
            if(month<10){
                month='0'+month;
            }
            var year=dt.getFullYear();
            $('#tbldispatchdetail-'+tr_key+'-warranty_till_date').val(date+'-'+month+'-'+year);
//            $('#tbldispatchdetail-'+tr_key+'-warranty_till_date').trigger('focus');
        }
    }
    ";
$this->registerJs($script, View::POS_END, 'update-sales');
