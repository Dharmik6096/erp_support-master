<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'AMC Record');
$this->params['backUrl'] = Url::to(['/inventory/tbl-amc-type/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1><?= $model->getAttributeLabel('amc_type_code') ?> : <?= Html::encode($model->amc_type_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                    [
                    'columns' => [
                            ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class=" gi gi-package fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="fa fa-building fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') . '</div>',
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
                            ['attribute' => 'amc_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('amc_type') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('amc_type') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->amc_type) . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'amc_datetime',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('amc_datetime') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('amc_datetime') . '</span><br/>' . Yii::$app->controls->view_date($model->amc_datetime) . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'location_detail',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_detail') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_detail') . '</span><br/>' . $model->location_detail . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>

<?=
$this->render('@app/modules/inventory/views/tbl-amc-type-detail/amc_type_detail', [
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>