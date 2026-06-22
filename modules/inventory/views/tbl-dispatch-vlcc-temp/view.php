<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\installation\models\TblInstallation */

$this->title = Yii::t('app', 'View Registration');
$this->params['backUrl'] = Url::to(['/installation/tbl-installation/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1>View Registration</h1>        
        </div>
        <?php
            Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') != 'N/A' ? $display = 'none'  : $display = '';
            Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') != 'N/A' ? $display_org_detail = ''  : $display_org_detail = 'none';
        ?>
        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
//               
                [
                    'columns' => [
                        ['attribute' => 'dispatch_vlcc_code_temp',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_vlcc_code_temp') . '"><i class="fa fa-check-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_vlcc_code_temp') . '</span><br/>' . $model->dispatch_vlcc_code_temp . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'vlcc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_code') . '"><i class=" fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_code') . '</span><br/>' . $model->vlcc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'vlcc_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_name') . '"><i class=" fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_name') . '</span><br/>' . $model->vlcc_name . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class="gi gi-package fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'contact_person',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_person') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person') . '</span><br/>' . $model->contact_person . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'contact_person_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_person_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person_no') . '</span><br/>' . $model->contact_person_no . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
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
                        ['attribute' => 'location_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'dispatch_datetime',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_datetime') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_datetime') . '</span><br/>' . Yii::$app->controls->view_date($model->dispatch_datetime) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'bmc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('bmc_code') . '"><i class="fa fa-building fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('bmc_code') . '</span><br/>' . $model->bmc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'status',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . ($model->status == 1 ? 'Approved' : ($model->status == 2 ? 'Rejected' : 'Created')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('Company') . '"><i class="gi gi-building fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('Company') . '</span><br/>' . $model->org_master_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%;display:'.$display], 'labelColOptions' => ['style' => 'width:1%; display:'.$display]
                        ],
                    ]
                ],
                [
                    'columns' => [
                        [
                            'attribute' => 'org_details',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="gi gi-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . Yii::$app->general->getOrgDetail($model) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%; display:'.$display_org_detail], 'labelColOptions' => ['style' => 'width:1%; display:'.$display_org_detail]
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
    'model' => $model,
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>

