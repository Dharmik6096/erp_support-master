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

$this->title = Yii::t('app', 'Complaint Detail');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/index']);
?>

<div class="block shadow-z-1 paddingview">
    <?php
    $status = Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
    $status_value = ['Rejected'];
    $complaintStatus = $model->getCurrentCompaintStatus();
    if ($callingAction == 'view') {
        if ($complaintStatus == 'Resolved') {
            if (!in_array($status, $status_value)) {
                ?>
                <?php
                $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Complaint Status', 'data-complaint_code' => $model->complaint_code, 'class' => 'complaint-status ap btn btn-fab btn-raised btn-danger add myButton'];
                ?>
                <?= GhostHtml::a_alert('<i class="glyphicon glyphicon-check"></i>', ['/complaint/tbl-complaint/complaint-status', 'id' => $model->complaint_code], $options); ?>
                <?php
            };
        }
    } elseif (($callingAction == 'close') && (!in_array($model->final_status, [1, 2]))) {
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Close Complaint', 'data-complaint_code' => $model->complaint_code, 'class' => 'complaint-close ap btn btn-fab btn-raised btn-danger add myButton'];
        echo GhostHtml::a_alert('<i class="glyphicon glyphicon-remove"></i>', ['/complaint/tbl-complaint/complaint-close', 'id' => $model->complaint_code], $options);
    }
    ?>

    <div class="block-title">
        <h1>Complaint</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
                [
                'columns' => [
                        ['attribute' => 'complaint_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_code') . '"><i class="fa fa-check-square-o fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_code') . '</span><br/>' . $model->complaint_code . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'complaint_datetime',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_datetime') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_datetime') . '</span><br/>' . Yii::$app->controls->view_date_time($model->complaint_datetime) . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'project_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'location_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'other1',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('other1') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('other1') . '</span><br/>' . $model->other1 . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'vlcc_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('vlcc_code') . '"><i class=" fa fa-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_code') . '</span><br/>' . $model->vlcc_code . '</div>',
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
                        ['attribute' => 'org_master_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('org_master_code1') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code1') . '</span><br/>' . Yii::t('app', html::encode(Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value'))) . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'org_master_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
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
                        ['attribute' => 'complaint_status',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_status') . '"><i class="gi gi-cogwheel fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_status') . '</span><br/>' . html::encode($model->getCurrentCompaintStatus()) . '</div>',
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
                        [
                        'attribute' => 'email',
                        'format' => 'raw',
                        'label' => '<span title="' . Yii::t('app', 'Email') . '"><i class="gi gi-envelope fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . Yii::t('app', 'Email') . '</span><br/>' . $model->email . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'approval_status',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('approval_status') . '"><i class="fa fa-exclamation-circle fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_status') . '</span><br/>' . Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'complaint_remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_remarks') . '"><i class="gi gi-file fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_remarks') . '</span><br/>' . $model->complaint_remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'other2',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('other2') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('other2') . '</span><br/>' . $model->other2 . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        [
                        'attribute' => 'updated_at',
                        'format' => 'raw',
                        'label' => '<span title="' . Yii::t('app', 'updated_at') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . Yii::t('app', 'updated_at') . '</span><br/>' . Yii::$app->controls->view_date_time($model->updated_at) . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'updated_by',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('updated_by') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('updated_by') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userUpdate, 'name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'update_status',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('update_status') . '"><i class="fa fa-exclamation-circle fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('update_status') . '</span><br/>' . (!empty($model->update_status) && isset(Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status]) ? Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status] : 'N/A') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'complaint_at',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('complaint_at') . '"><i class="fa fa-building fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_at') . '</span><br/>' . Yii::$app->general->getforeignkey($model->complaintAt, 'field_value') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'approval_remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('approval_remarks') . '"><i class=" gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_remarks') . '</span><br/>' . $model->approval_remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'entry_type',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('entry_type') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('entry_type') . '</span><br/>' . $model->entry_type . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
//                    ['attribute' => 'complaint_type',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('complaint_type') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_type') . '</span><br/>' . Yii::$app->general->getforeignkey($model->complaintType, 'field_value') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                    ['attribute' => 'complaint_sub_type',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('complaint_sub_type') . '"><i class="fa fa-cog fa-1halfx text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('complaint_sub_type') . '</span><br/>' . Yii::$app->general->getforeignkey($model->complaintSubType, 'field_value') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
                ]
            ],
                [
                'columns' => [
                        [
                        'attribute' => 'org_details',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="gi gi-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . $model->getOrganisations() . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>

</div>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Complaint Details</h2></div>

    <?php
    $attribute = [
            ['attribute' => 'complaint_detail_code'],
            ['attribute' => 'old_user_code',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->oldUserCode, 'name');
            },
        ],
            ['attribute' => 'user_code',
            'label' => Yii::t('app', 'Branch'),
            'value' => function ($model) {
                return Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode', 'branchCode'], 'organisation_name');
            },
        ],
            ['attribute' => 'user_code',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            },
        ],
            ['attribute' => 'machine_code',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->machineType, 'field_value');
            },
        ],
            ['attribute' => 'complaint_type',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->complaintType, 'field_value');
            },
        ],
            ['attribute' => 'complaint_sub_type',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->complaintSubType, 'field_value');
            },
        ],
            ['attribute' => 'machine_sr_no', 'value' => function ($model) {
                return strtoupper($model->machine_sr_no);
            }],
            ['label' => 'Warranty Period',
            'value' => function ($model) {
                return $model->getWarrantyPeriod();
            },
        ],
            ['label' => 'Warranty Remain', 'enableSorting' => false, 'value' => function($model) {
                return $model->getWarrantyRemain();
            }],
            ['attribute' => 'complaint_status',
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
            },
        ],
            ['attribute' => 'status_datetime ', 'value' => function($model) {
                return Yii::$app->controls->view_date_time($model->status_datetime);
            }],
            ['attribute' => 'physical_damage',
            'value' => function ($model) {
                return $model->physical_damage == 1 ? 'Yes' : 'No';
            },
        ],
            ['attribute' => 'email'],
            ['attribute' => 'amount'],
            ['attribute' => 'received', 'value' => function ($model) {
                return $model->received == 1 ? 'Yes' : 'No';
            },],
            ['attribute' => 'spare_require', 'value' => function ($model) {
                return $model->spare_require == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No');
            },],
            ['attribute' => 'remarks'],
            ['attribute' => 'qc_remarks'],
    ];

    $grid_option = [
        'id' => 'complaint-detail-grid',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center'];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint-detail/expand-complaint-detail', 'complaint_code' => $model->complaint_code, 'complaint_detail_code' => $model->complaint_detail_code], $options);
            },
//            'assign' => function ($url, $model) {
//                $disable_assign = $model->is_approved == '0' ? false : true;
//                $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
//                $class = ' btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-right' . $assign_icon_class;
//                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Approve', 'class' => 'is-approved' . $class, 'data-val' => $model->complaint_detail_code, 'disabled' => $disable_assign];
//                echo GhostHtml::a_alert('<i class="fa fa-external-link"></i>', ['/complaint/tbl-complaint-detail/approved', 'id' => $model->complaint_detail_code], $options);
//            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
</div>
<?=
$this->render('@app/modules/general/views/tbl-feedback/view', [
    'fdataProvider' => $fdataProvider,
    'fsearchModel' => $fsearchModel,
])
?>

<?php
$script = "
            $(document).ready(function(){
                    $(document).on('click','.is-approved',function(e){
                    var id= $(this).attr('data-val');
                    bootbox.confirm({
                        message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Are you sure you want to Approve Complaint?</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'Cancel',
                                            className: 'btn btn-primary'
                              },
                            'confirm': {
                                            label: 'Ok',
                                            className: 'btn btn-danger'
                             }
                        },
                        callback: function(result) {
                            if (result) {
                                $('#pageloader').show();
                                $('#loadercontent').show();
                                 $.ajax({
                                        type: 'get',
                                        url: '" . Url::to(['/complaint/tbl-complaint-detail/approve-status']) . "',
                                        data: {'id' : id},
                                        success: function(data) {

                                            var obj1 = $.parseJSON(data);
                                            if (obj1.status == 'success')
                                            {
                                                location.reload(true);
                                            }
                                            else if (obj1.is_approved == 'error'){
                                                bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj1.msg+'</div></div>');
                                            }
                                            $('#loadercontent').hide();
                                            $('#pageloader').hide();
                                        },
                                        error:function(data){
                                            $('#loadercontent').hide();
                                            $('#pageloader').hide();
                                                    //alert('Your data has not been submitted..Please try again');
                                                }
                            });
                            }
                        }
                    });
                    });
                });";
$this->registerJs($script, View::POS_END, 'approved-status');
?>
<div id="ComplaintStatus"></div>
<div id="ComplaintClose"></div>
<?php
$script = " $(document).ready(function(){
        $(document).on('click','.complaint-status',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var complaint_code= $(this).attr('data-complaint_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/complaint/tbl-complaint/complaint-status']) . "',
                data:{'complaint_code':complaint_code},
                success: function(data) {     
                    $('#ComplaintStatus').html(data);
                    $('#ComplaintStatusModal').modal('toggle');    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
          $(document).on('click','.complaint-close',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var complaint_code= $(this).attr('data-complaint_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/complaint/tbl-complaint/complaint-close']) . "',
                data:{'complaint_code':complaint_code},
                success: function(data) {     
                    $('#ComplaintClose').html(data);
                    $('#ComplaintCloseModal').modal('toggle');    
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
$this->registerJs($script, View::POS_END, 'complaint-status');
?>