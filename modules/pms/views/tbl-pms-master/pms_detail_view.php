<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;
?>
<div class="modal modal-default fade" id="PmsActivityModal" role="dialog">
    <div class="modal-dialog view_modal_popup">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Machine Detail') ?></h4>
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
                                    ['attribute' => 'machine_name',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('machine_name') . '"><i class="gi gi-cogwheel fa-1halfx  text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('machine_name') . '</span><br/>' . $model->machine_name . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                    ['attribute' => 'machine_sr_no',
                                        'format' => 'raw',
                                        'label' => '<span title="' . $model->getAttributeLabel('machine_sr_no') . '"><i class="gi gi-cogwheel fa-1halfx  text-muted"></i> </span>',
                                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('machine_sr_no') . '</span><br/>' . $model->machine_sr_no . '</div>',
                                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                                    ],
                                ]
                            ],
                        ]
                    ])
                    ?>
                </div>
                <div class="pad-10 no-left-padding no-right-padding trip_transaction_records hide_search_filter hide_kv-panel-before">
                    <div class="block-title m0 mb10"><h2>Pms Activity</h2></div>             
                    <?php
                    $attribute = [
                        ['attribute' => 'pms_question', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'pms_remarks', 'enableSorting' => false, 'filter' => false],
                    ];
                    $array = [];
                    $array['id'] = 'pms-activity-grid';
                    $array['attributes'] = $attribute;
                    $array['active_column'] = false;
                    $grid_option = $array;
                    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
                    ?>
                </div>

            </div>
        </div>
    </div>
</div>