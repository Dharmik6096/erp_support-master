<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'Sales Record');
$this->params['backUrl'] = Url::to(['/inventory/tbl-dispatch/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <!--        <a id="arrow" class="btn btn-fab btn-raised btn-danger add " href="javascript:void(0);" data-target="#collapseOne" data-toggle="collapse">
                    <i class="mdi-navigation-more-vert" ></i>
                </a>-->
        <?php /*
          <div class="actions text-right" id="actions">
          <!--'class'=>"shadow-z-1 action-lable",'class'=>'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary fa fa-pencil'   'class'=>"fa fa-pencil",-->

          <a class="btn btn-effect-ripple btn-fab btn-fab-xs btn-primary"  style="overflow: hidden; position: relative;"><i class="fa fa-pencil"></i></a>
          <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->location_code], ['class' => "action", 'class' => "shadow-z-1 action-lable"]) ?>
          </div>
         */ ?>
        <div class="block-title">
            <h1><?= $model->getAttributeLabel('dispatch_code') ?> : <?= Html::encode($model->dispatch_code) ?></h1>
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
                        ['attribute' => 'dispatch_datetime',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('dispatch_datetime') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('dispatch_datetime') . '</span><br/>' . Yii::$app->controls->view_date($model->dispatch_datetime) . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
//                        ['attribute' => 'vehicle_no',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('vehicle_no') . '"><i class="fa fa-car fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vehicle_no') . '</span><br/>' . $model->vehicle_no . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
//                        ['attribute' => 'location_code',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
//                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                        ['attribute' => 'location_detail',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_detail') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_detail') . '</span><br/>' . $model->location_detail . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:31%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
//                [
//                    'columns' => [
//                        ['attribute' => 'arriving_detail',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('arriving_detail') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('arriving_detail') . '</span><br/>' . $model->arriving_detail . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
//                        ['attribute' => 'driver_detail',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('driver_detail') . '"><i class="gi gi-user  fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('driver_detail') . '</span><br/>' . $model->driver_detail . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
//                        ['attribute' => 'received_detail',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('received_detail') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('received_detail') . '</span><br/>' . $model->received_detail . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ]
//                    ],
//                ],
//                [
//                    'columns' => [
//                        ['attribute' => 'mode_of_transport',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('mode_of_transport') . '"><i class=" gi gi-globe_af fa-1halfx text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('mode_of_transport') . '</span><br/>' . $model->mode_of_transport . '</div>',
//                            'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
//                    ],
//                ],
//            'created_at',
//            'created_by',
//            'updated_at',
//            'updated_by',
            ],
        ])
        ?>

    </div>
</div>

<?=
$this->render('@app/modules/inventory/views/tbl-dispatch-detail/dispatch_detail', [
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>