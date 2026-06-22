<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;
?>
<div class="modal modal-default fade" id="TripRequestDetailTransactionViewModal" role="dialog">
    <div class="modal-dialog view_modal_popup">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Trip Request Detail') ?></h4>
            </div>
            <div class="modal-body">
                <div class="paddingview">
                    <?=
                    DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-vcenter user-view'],
                        'attributes' => [
                                [
                                'columns' => [
                                        ['attribute' => 'org_master_code',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="fa fa-group fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                        ['attribute' => 'from_date',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('from_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_date') . '</span><br/>' . Yii::$app->controls->view_date($model->from_date) . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                        ['attribute' => 'to_date',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('to_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_date') . '</span><br/>' . Yii::$app->controls->view_date($model->to_date) . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                ]
                            ],
                                [
                                'columns' => [
                                        ['attribute' => 'purpose',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('purpose') . '"><i class="glyphicon glyphicon-question-sign fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('purpose') . '</span><br/>' . $model->purpose . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                        ['attribute' => 'region_code',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('region_code') . '"><i class="fa fa-sort-amount-asc fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('region_code') . '</span><br/>' . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                        ['attribute' => 'travelling_mode',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('travelling_mode') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('travelling_mode') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                ]
                            ],
                                [
                                'columns' => [
                                        ['attribute' => 'priority',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('priority') . '"><i class="fa fa-sort-amount-asc fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('priority') . '</span><br/>' . Yii::$app->general->getforeignkey($model->priorityType, 'field_value') . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                        ['attribute' => 'substitute',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('substitute') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('substitute') . '</span><br/>' . Yii::$app->general->getforeignkey($model->user, 'name') . '</div>',
                                        'valueColOptions' => ['style' => 'width:62%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                ]
                            ],
                        ]
                    ])
                    ?>
                </div>
                <div class="pad-10 no-left-padding no-right-padding trip_transaction_records hide_search_filter hide_kv-panel-before">
                    <div class="block-title m0 mb10"><h2>Trip Transaction</h2></div>             
                    <?=
                    $this->renderAjax('trip_transaction_grid', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'actions' => false
                    ]);
                    ?>
                </div>

            </div>
        </div>
    </div>
</div>