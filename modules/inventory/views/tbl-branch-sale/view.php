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

$this->title = Yii::t('app', 'Branch Sale Detail');
$this->params['backUrl'] = Url::to(['/inventory/tbl-branch-sale/index']);
?>

<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Branch Sale</h1>
    </div>
    <?php
    // var_dump($searchModel);
    // die();
    ?>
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
                    ],
                        ['attribute' => 'payment_mode',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('payment_mode') . '"><i class="fa fa-pencil-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('payment_mode') . '</span><br/>' . $model->payment_mode . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'invoice_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('invoice_no') . '"><i class="fa fa-file-text fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('invoice_no') . '</span><br/>' . $model->invoice_no . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'location_detail',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('location_detail') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_detail') . '</span><br/>' . $model->location_detail . '</div>',
                        'valueColOptions' => ['style' => 'width:32%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'sale_date',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('sale_date') . '"><i class="glyphicon glyphicon-calendar"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('sale_date') . '</span><br/>' . Yii::$app->controls->view_date($model->sale_date) . '</div>',
                        'valueColOptions' => ['style' => 'width:32%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:32%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>

</div>





<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Branch Sale Details</h2></div>

    <?php
    $attribute = [
            ['attribute' => 'product_code',
            'value' => function ($searchModel) {
                return Yii::$app->general->getforeignkey($searchModel->productCode, 'field_value');
            }, 'enableSorting' => false,
        ],
            ['attribute' => 'sr_no', 'enableSorting' => false,],
            ['attribute' => 'grep_no', 'enableSorting' => false,],
            ['attribute' => 'qty', 'enableSorting' => false,],
            ['attribute' => 'rate', 'enableSorting' => false,],
            ['attribute' => 'amount', 'enableSorting' => false,],
    ];

    $grid_option = [
        'id' => 'complaint-detail-grid',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
</div>