<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['backUrl'] = Url::to(['/inventory/tbl-material-dispatch/index']);
$this->title = Yii::t('app', 'Material Dispatch Detail');

if ($flag == 'party') {
    $this->params['backUrl'] = Url::to(['/inventory/tbl-material-dispatch/party-wise-index']);
    $this->title = Yii::t('app', 'Material Dispatch To Party Detail');
}
$visible_party_wise = $flag == 'party' ? true : false;
$visible_column = $flag == 'party' ? false : true;
?>

<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Material Dispatch</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
                [
                'columns' => [
                        ['attribute' => 'from_org_master_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('from_org_master_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->fromOrgMasterCode, 'organisation_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'from_user_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('from_user_code') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->fromUserCode, 'name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'to_org_master_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('to_org_master_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->toOrgMasterCode, 'organisation_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'to_user_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('to_user_code') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->toUserCode, 'name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        , 'visible' => $visible_column],
                        ['attribute' => 'invoice_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('invoice_no') . '"><i class="fa fa-file-text fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('invoice_no') . '</span><br/>' . $model->invoice_no . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'location_detail',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('location_detail') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_detail') . '</span><br/>' . $model->location_detail . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'dispatch_date',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('dispatch_date') . '"><i class="glyphicon glyphicon-calendar"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_date') . '</span><br/>' . Yii::$app->controls->view_date($model->dispatch_date) . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>

</div>





<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Material Dispatch Details</h2></div>

    <?php
    $attribute = [
            ['attribute' => 'product_code',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            },
        ],
            ['attribute' => 'product_type'],
            ['attribute' => 'sr_no'],
            ['attribute' => 'qty'],
            ['attribute' => 'grep_no'],
            ['attribute' => 'password'],
            ['attribute' => 'warranty_period', 'enableSorting' => false, 'value' => function($model) {
                $dispDate = Yii::$app->general->getforeignkey($model->materialDispCode, 'dispatch_date');
                return $model->getWarrantyPeriod($dispDate, 'month') . ' ' . Yii::t('app', 'Month');
            }, 'visible' => $visible_party_wise],
            ['attribute' => 'warranty_till_date', 'enableSorting' => false, 'label' => 'Warranty End Date', 'value' => function($model) {
                return !empty($model->warranty_till_date) ? date('d-m-Y', strtotime($model->warranty_till_date)) : $model->warranty_till_date;
            }, 'visible' => $visible_party_wise],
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
            }, 'visible' => $visible_party_wise],
    ];

    $grid_option = [
        'id' => 'complaint-detail-grid',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
</div>