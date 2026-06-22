<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;
use app\modules\inventory\models\TblDispatchDetail;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Complaint Log Detail');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint-log/index']);
?>

<div class="block shadow-z-1 paddingview">
    <?php
    // $status = Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
    // $status_value = ['Rejected'];
    // $complaintStatus = $model->getCurrentCompaintStatus();
    // if ($complaintStatus == 'Resolved') {
    //     if (!in_array($status, $status_value)) {
    //     ?>
         <?php
    //     $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Complaint Status', 'data-id' => $model->id, 'class' => 'complaint-status ap btn btn-fab btn-raised btn-danger add myButton'];
    //     ?>
         <?php //GhostHtml::a_alert('<i class="glyphicon glyphicon-check"></i>', ['/complaint/tbl-complaint/complaint-status', 'id' => $model->id], $options); ?>
         <?php
    // };
    // };
    ?>

    <div class="block-title">
        <h1>Complaint Log</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
            [
                'columns' => [
                    ['attribute' => 'ticket_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('ticket_no') . '"><i class="fa fa-building fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('ticket_no') . '</span><br/>'.$model->ticket_no.'</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'branch_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('branch_code') . '"><i class="fa fa-building fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('branch_code') . '</span><br/>'.Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name').'</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'village_name',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('village_name') . '"><i class="gi gi-google_maps fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('village_name') . '</span><br/>' . $model->village_name . '</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'contact_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('contact_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_no') . '</span><br/>' . $model->contact_no . '</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    ['attribute' => 'product_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('product_code') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('product_code') . '</span><br/>'.Yii::$app->general->getforeignkey($model->productCode, 'field_value').'</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'problem_type',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('problem_type') . '"><i class="fa fa-check-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('problem_type') . '</span><br/>'.Yii::$app->general->getforeignkey($model->complaintSubType, 'field_value').'</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'sr_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('sr_no') . '"><i class="fa fa-check-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('sr_no') . '</span><br/>' . $model->sr_no . '</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'customer_remark',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('customer_remark') . '"><i class="fa fa-pencil-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('customer_remark') . '</span><br/>' . $model->customer_remark . '</div>',
                        'valueColOptions' => ['style' => 'width:25%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    ['attribute' => 'status',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class="fa fa-bell fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . isset(Yii::$app->dropdown->getRecords('complaint_log_status')['data'][$model->status]) ? Yii::$app->dropdown->getRecords('complaint_log_status')['data'][$model->status] : '' . '</div>',
                        'valueColOptions' => ['style' => 'width:23.2%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'remark',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('remark') . '"><i class="fa fa-pencil-square-o fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remark') . '</span><br/>' . $model->remark . '</div>',
                        'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>

</div>

<div id="ComplaintLogView"></div>