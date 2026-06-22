<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;

//use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Product Transaction');
$this->params['backUrl'] = Url::to(['/inventory/tbl-material-stock/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">        

        <div class="block-title">
            <h1> <?= $model->getAttributeLabel('material_stock_code') ?> : <?= Html::encode($model->material_stock_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'product_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('product_code') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('product_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->productCode, 'field_value'),
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="fa fa-group fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name'),
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'user_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name'),
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'sr_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('sr_no') . '"><i class="fa fa-sort-numeric-asc fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('sr_no') . '</span><br/>' . $model->sr_no,
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'qty',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('qty') . '"><i class="fa fa-database fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('qty') . '</span><br/>' . $model->qty,
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('type') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('type') . '</span><br/>' . Yii::$app->dropdown->getRecords('type')['data'][$model->type],
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'grep_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('grep_no') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('grep_no') . '</span><br/>' . $model->grep_no,
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'password',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('password') . '"><i class="fa fa-eye-slash fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('password') . '</span><br/>' . $model->password,
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'dispatch_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_date') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('dispatch_date') . '</span><br/>' . Yii::$app->controls->view_date($model->dispatch_date),
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'invoice_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('invoice_no') . '"><i class="fa fa-file-text fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('invoice_no') . '</span><br/>' . $model->invoice_no,
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                         ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks,
                            'valueColOptions' => ['style' => 'width:63%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>

<?=
$this->render('material_transaction', [
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>