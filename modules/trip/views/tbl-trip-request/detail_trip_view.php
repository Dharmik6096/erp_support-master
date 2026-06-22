<?php

use kartik\detail\DetailView;
use yii\helpers\Url;
use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;

$this->title = Yii::t('app', 'Trip Request');
$this->params['backUrl'] = Url::to(['/trip/tbl-trip-request/index']);
?>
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
                            ['attribute' => 'advance_amount',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('advance_amount') . '"><i class="fa fa-inr fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('advance_amount') . '</span><br/>' . $model->advance_amount . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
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
                            ['attribute' => 'status',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class="glyphicon glyphicon-info-sign fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . Yii::$app->general->getGeneralMasterName($model->status) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                    [
                    'columns' => [
                            ['attribute' => 'approval_authority',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('approval_authority') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_authority') . '</span><br/>' . Yii::$app->general->getforeignkey($model->approvalAuthorityCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                            ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:62%'], 'labelColOptions' => ['style' => 'width:1%']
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

<div class="block shadow-z-1 paddingview hide_search_filter hide_kv-panel-before kartik-grid-view-form-fields">
    <div class="block-title"><h2>Trip Detail</h2></div> 
    <table class="table table-bordered table-striped kv-grid-table allowAllData  table-hover kv-table-wrap">

        <tbody>
            <?php
            if (!empty($detailModelData)) {
                $i = 1;
                foreach ($detailModelData as $detailModels) {
                    ?>

                    <tr>
                        <th class="kv-align-center kv-align-top"><?= '#' ?></th>
                        <th><?= $detailModel->getAttributeLabel('org_master_code') ?></th>
                        <th><?= $detailModel->getAttributeLabel('from_date') ?></th>
                        <th><?= $detailModel->getAttributeLabel('to_date') ?></th>
                        <th><?= $detailModel->getAttributeLabel('purpose') ?></th>
                        <th><?= $detailModel->getAttributeLabel('region_code') ?></th>
                        <th><?= $detailModel->getAttributeLabel('travelling_mode') ?></th>
                        <th><?= $detailModel->getAttributeLabel('priority') ?></th>
                        <th><?= $detailModel->getAttributeLabel('substitute') ?></th>
                        <th><?= $detailModel->getAttributeLabel('is_visited') ?></th>
                        <th><?= $detailModel->getAttributeLabel('remarks') ?></th>
                        <th><?= $detailModel->getAttributeLabel('status_remarks') ?></th>
                        <th><?= $detailModel->getAttributeLabel('status') ?></th>
                    </tr>
                    <tr>
                        <td class="kv-align-center kv-align-top"><?= $i ?></td>
                        <td><?= $detailModels->getPartyName() ?></td>
                        <td><?= Yii::$app->controls->view_date($detailModels->from_date) ?></td>
                        <td><?= Yii::$app->controls->view_date($detailModels->to_date) ?></td>
                        <td><?= $detailModels->purpose ?></td>
                        <td>
                            <?php
                            $regionName = Yii::$app->general->getGeneralMasterName($detailModels->region_code);
                            $regionName = !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($detailModels->regionCode, 'region_name');
                            echo $regionName;
                            ?>
                        </td>
                        <td><?= Yii::$app->general->getGeneralMasterName($detailModels->travelling_mode) ?></td>
                        <td><?= Yii::$app->general->getforeignkey($detailModels->priorityType, 'field_value') ?></td>
                        <td><?= Yii::$app->general->getforeignkey($detailModels->user, 'name') ?></td>
                        <td><?= $detailModels->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No') ?></td>
                        <td><?= $detailModels->remarks ?></td>
                        <td><?= $detailModels->status_remarks ?></td>
                        <td><?= Yii::$app->general->getGeneralMasterName($detailModels->status) ?></td>
                    </tr>
                    <?php $i++; ?>
                    <tr>
                        <td></td>
                        <td colspan="12">
                            <table  class="table table-bordered table-striped kv-grid-table allowAllData  table-hover kv-table-wrap">
                                <tbody>
                                    <?php
                                    if (!empty($detailModels->tripTransaction)) {
                                        $tripTxnData = $detailModels->tripTransaction;
                                        $j = 1;
                                        foreach ($tripTxnData as $tripTxn) {
                                            ?>
                                            <tr>
                                                <th><?= $tripTxnModel->getAttributeLabel('meeting_date') ?></th>
                                                <th><?= $tripTxnModel->getAttributeLabel('time') ?></th>
                                                <th><?= $tripTxnModel->getAttributeLabel('to_time') ?></th>
                                                <th><?= $tripTxnModel->getAttributeLabel('location_detail') ?></th>
                                                <th><?= $tripTxnModel->getAttributeLabel('purpose') ?></th>
                                                <th><?= $tripTxnModel->getAttributeLabel('attachment') ?></th>
                                            </tr>
                                            <tr>
                                                <td><?= Yii::$app->controls->view_date($tripTxn->meeting_date) ?></td>
                                                <td><?= Yii::$app->controls->view_date($tripTxn->meeting_date, 'php:H:i') ?></td>
                                                <td><?= Yii::$app->controls->view_date($tripTxn->meeting_to_date, 'php:H:i') ?></td>
                                                <td><?= $tripTxn->location_detail ?></td>
                                                <td><?= $tripTxn->purpose ?></td>
                                                <td><?= Yii::$app->general->getAttachment($tripTxn->tableSchema->name, $tripTxn->trip_transaction_code, TRUE, false, NULL, TRUE) ?></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td colspan="4">
                                                    <table  class="table table-bordered table-striped kv-grid-table allowAllData  table-hover kv-table-wrap">
                                                        <thead>
                                                            <tr>
                                                                <th><?= $tripParticipantModel->getAttributeLabel('contact_person') ?></th>
                                                                <th><?= $tripParticipantModel->getAttributeLabel('designation') ?></th>
                                                                <th><?= $tripParticipantModel->getAttributeLabel('mobile_no') ?></th>
                                                                <th><?= $tripParticipantModel->getAttributeLabel('email') ?></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            if (!empty($tripTxn->tripParticipantCode)) {
                                                                $tripParticipants = $tripTxn->tripParticipantCode;
                                                                foreach ($tripParticipants as $tripParticipant) {
                                                                    ?>
                                                                    <tr>
                                                                        <td><?= $tripParticipant->contact_person ?></td>
                                                                        <td><?= $tripParticipant->designation ?></td>
                                                                        <td><?= $tripParticipant->mobile_no ?></td>
                                                                        <td><?= $tripParticipant->email ?></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                            } else {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="4"><div class="empty">No results found.</div></td>
                                                                </tr>
                                                            <?php }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td></td>
                                                <td colspan="4">
                                                    <table  class="table table-bordered table-striped kv-grid-table allowAllData  table-hover kv-table-wrap">
                                                        <thead>
                                                            <tr>
                                                                <th><?= $tripMomModel->getAttributeLabel('mom') ?></th>
                                                                <th><?= $tripMomModel->getAttributeLabel('responsibility') ?></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            if (!empty($tripTxn->tripTxnDetailCode)) {
                                                                $tripMoms = $tripTxn->tripTxnDetailCode;
                                                                foreach ($tripMoms as $tripMom) {
                                                                    ?>
                                                                    <tr>
                                                                        <td><?= $tripMom->mom ?></td>
                                                                        <td><?= $tripMom->responsibility ?></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                            } else {
                                                                ?>
                                                                <tr>
                                                                    <td><div class="empty">No results found.</div></td>
                                                                </tr>
                                                            <?php }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="5" height="15" class="table_separator"></td>
                                            </tr>
                                            <?php
                                            $j++;
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <th><?= $tripTxnModel->getAttributeLabel('meeting_date') ?></th>
                                            <th><?= $tripTxnModel->getAttributeLabel('time') ?></th>
                                            <th><?= $tripTxnModel->getAttributeLabel('to_time') ?></th>
                                            <th><?= $tripTxnModel->getAttributeLabel('location_detail') ?></th>
                                            <th><?= $tripTxnModel->getAttributeLabel('purpose') ?></th>
                                            <th><?= $tripTxnModel->getAttributeLabel('attachment') ?></th>
                                        </tr>
                                        <tr>
                                            <td colspan="5"><div class="empty">No results found.</div></td>
                                        </tr>
                                    <?php }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>

                <tr>
                    <th class="kv-align-center kv-align-top"><?= '#' ?></th>
                    <th><?= $detailModel->getAttributeLabel('org_master_code') ?></th>
                    <th><?= $detailModel->getAttributeLabel('from_date') ?></th>
                    <th><?= $detailModel->getAttributeLabel('to_date') ?></th>
                    <th><?= $detailModel->getAttributeLabel('purpose') ?></th>
                    <th><?= $detailModel->getAttributeLabel('priority') ?></th>
                    <th><?= $detailModel->getAttributeLabel('substitute') ?></th>
                    <th><?= $detailModel->getAttributeLabel('is_visited') ?></th>
                    <th><?= $detailModel->getAttributeLabel('remarks') ?></th>
                </tr>
                <tr>
                    <td colspan="9"><div class="empty">No results found.</div></td>
                </tr>
            <?php }
            ?>
        </tbody>
    </table>
</div>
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