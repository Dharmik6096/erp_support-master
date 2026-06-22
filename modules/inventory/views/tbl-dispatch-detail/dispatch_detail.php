<?php

use yii\helpers\Html;

//use yii\grid\GridView;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Sales Record Detail</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'dispatch_detail_code', 'enableSorting' => false],
        ['attribute' => 'product_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            }],
        ['attribute' => 'sr_no', 'enableSorting' => false],
        ['attribute' => 'password', 'enableSorting' => false],
        ['attribute' => 'warranty_period', 'enableSorting' => false, 'value' => function($model) {
                $dispDate = Yii::$app->general->getforeignkey($model->detailCode, 'dispatch_datetime');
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

</div>