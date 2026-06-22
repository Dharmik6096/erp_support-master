<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Complaint Detail');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/index']);
?>

<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Complaint</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
            [
                'columns' => [
                    ['attribute' => 'complaint_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_code') . '</span><br/>' . $model->complaint_code . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'complaint_status',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_status') . '"><i class="gi gi-cogwheel fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_status') . '</span><br/>' . Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'vlcc_name',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('vlcc_name') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_name') . '</span><br/>' . $model->vlcc_name . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    ['attribute' => 'project_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'state_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'district_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    ['attribute' => 'complaint_remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_remarks') . '"><i class="gi gi-file fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_remarks') . '</span><br/>' . $model->complaint_remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>

</div>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Complaint Details</h2></div>
    <?=
    GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary' => '',
        'columns' => [
            ['attribute' => 'complaint_detail_code'],
            ['attribute' => 'user_code',
                'value' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->userCode, 'name');
                },
            ],
            ['attribute' => 'machine_code',
                'value' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->machineType, 'field_value');
                },
            ],
            ['attribute' => 'machine_sr_no'],
            ['attribute' => 'complaint_status',
                'value' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
                },
            ],
            ['attribute' => 'remarks'],
            ['class' => 'yii\grid\ActionColumn',
                'buttons' => [
                    'view' => function ($url, $model) {
                        $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center'];
                        return GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint-detail/expand-complaint-detail', 'complaint_code' => $model->complaint_code, 'complaint_detail_code' => $model->complaint_detail_code], $options);
                    },
                            'delete' => function($model) {
                        return '';
                    },
                            'update' => function($model) {
                        return '';
                    },
                        ]],
                ],
            ]);
            ?>
</div>