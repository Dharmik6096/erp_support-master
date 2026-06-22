<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'Dispatch VLCC Master');
$this->params['backUrl'] = Url::to(['/inventory/tbl-dispatch-vlcc/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1><?= $model->getAttributeLabel('dispatch_vlcc_code') ?> : <?= Html::encode($model->dispatch_vlcc_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'dispatch_vlcc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_vlcc_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_vlcc_code') . '</span><br/>' . $model->dispatch_vlcc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        [
                            'attribute' => 'dispatch_datetime',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_datetime') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_datetime') . '</span><br/>' . Yii::$app->controls->view_date($model->dispatch_datetime) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class="gi gi-package fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'vlcc_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_name') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_name') . '</span><br/>' . $model->vlcc_name . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'vlcc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_code') . '</span><br/>' . $model->vlcc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'bmc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('bmc_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('bmc_code') . '</span><br/>' . $model->bmc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'contact_person',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_person') . '"><i class="gi gi-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person') . '</span><br/>' . $model->contact_person . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'contact_person_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_person_no') . '"><i class="gi gi-earphone fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person_no') . '</span><br/>' . $model->contact_person_no . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'state_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'location_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'dispatch_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_type') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_type') . '</span><br/>' .Yii::$app->general->getforeignkey($model->dispatchType, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
//                        ['attribute' => 'installation_datetime',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('installation_datetime') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('installation_datetime') . '</span><br/>' . $model->installation_datetime . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                        
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'installed_by',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('installed_by') . '"><i class="gi gi-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('installed_by') . '</span><br/>' . $model->installed_by . '</div>',
                            'valueColOptions' => ['style' => 'width:100%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns'=>[
                        [
                            'attribute' => 'org_details',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="gi gi-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . Yii::$app->general->getOrgDetail($model) . '</div>',
                            'valueColOptions' => ['style' => 'width:100%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>

<?=
$this->render('dispatch_detail', [
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>