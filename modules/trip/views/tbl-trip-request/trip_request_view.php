<?php

use kartik\detail\DetailView;
use yii\helpers\Url;
use yii\helpers\Html;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;
use yii\helpers\ArrayHelper;

$this->title = Yii::t('app', 'Trip Request');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/index']);
?>
<div class="tbl-employee-master-index">
    <?php
    $status = Yii::$app->general->getGeneralMasterName($model->status);
    $loginUser = Yii::$app->session->get('UserCode');
    $allowEdit = strtolower($status) == 'created' && $loginUser == $model->approval_authority ? true : false;
    $tripDetailData = $dataProvider->getModels();
    $statusRecords = ArrayHelper::map($tripDetailData, 'trip_detail_code', 'status');
    $uniqueStatusRecord = array_values(array_unique($statusRecords));
    if ($allowEdit && count($uniqueStatusRecord) <= 1) {
        $iconClass = 'glyphicon-check';
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => Yii::t('app', 'Trip Status'), 'data-trip_code' => $model->trip_code, 'class' => 'approve-trip ap btn btn-fab btn-raised btn-danger add myButton approve_reject_remove'];
        echo GhostHtml::a_alert('<i class="glyphicon ' . $iconClass . '"></i>', ['/trip/tbl-trip-request/approve-trip', 'id' => $model->trip_code], $options);
    } else if (strtolower($status) == 'approved' && $loginUser == $model->user_code) {
        $iconClass = 'glyphicon-remove-circle';
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => Yii::t('app', 'Trip Status'), 'data-trip_code' => $model->trip_code, 'class' => 'approve-trip ap btn btn-fab btn-raised btn-danger add myButton approve_reject_remove'];
        echo GhostHtml::a_alert('<i class="glyphicon ' . $iconClass . '"></i>', ['/trip/tbl-trip-request/approve-trip', 'id' => $model->trip_code], $options);
    }
    ?>
</div>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1> <?= $this->title ?></h1>
        </div>
        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'trip_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('trip_no') . '"><i class="gi fa fa-tags fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('trip_no') . '</span><br/>' . $model->trip_no . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'trip_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('trip_code') . '"><i class="gi fa fa-tags fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('trip_code') . '</span><br/>' . $model->trip_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'user_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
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
                        ['attribute' => 'budget_amount',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('budget_amount') . '"><i class="fa fa-inr fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('budget_amount') . '</span><br/>' . $model->budget_amount . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'advance_amount',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('advance_amount') . '"><i class="fa fa-inr fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('advance_amount') . '</span><br/>' . $model->advance_amount . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'purpose',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('purpose') . '"><i class="glyphicon glyphicon-question-sign fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('purpose') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->purpose) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'region_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('region_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('region_code') . '</span><br/>' . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'travelling_mode',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('travelling_mode') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('travelling_mode') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'status',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class="glyphicon glyphicon-info-sign fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->status) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'approval_authority',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('approval_authority') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_authority') . '</span><br/>' . Yii::$app->general->getforeignkey($model->approvalAuthorityCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'status_remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status_remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status_remarks') . '</span><br/>' . $model->status_remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['label' => 'status_remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . Yii::t('app', 'Sub Ordinates') . '"><i class="fa fa-user fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . Yii::t('app', 'Sub Ordinates') . '</span><br/>' . $model->getSubOrdinates() . '</div>',
                            'valueColOptions' => ['style' => 'width:90%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ]
        ])
        ?>
    </div>
</div>

<?=
$this->render('trip_detail_view_grid', [
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'actions' => false,
    'allowEdit' => $allowEdit,
    'allowApprove' => $allowEdit,
    'uniqueStatusRecord' => $uniqueStatusRecord
]);
?>
<div id="TripApprove"></div>
<div id="ViewTripTransactionDetails"></div>
<?php
$script = " $(document).ready(function(){
        $(document).on('click','.approve-trip',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_code= $(this).attr('data-trip_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/tbl-trip-request/approve-trip']) . "',
                data:{'trip_code':trip_code},
                success: function(data) {     
                    $('#TripApprove').html(data);
                    $('#TripApproveModal').modal('toggle');    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
        

        $(document).on('click','.view_trip_txn',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_transaction_code= $(this).attr('data-trip_transaction_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['view-trip-transaction-record']) . "',
                data:{'trip_transaction_code':trip_transaction_code},
                success: function(data) {
                    $('#ViewTripTransactionDetails').html(data);
                    $('#ViewTripTransactionDetailsModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
    });";
$this->registerJs($script, View::POS_END, 'trip-approve-popup');
?>