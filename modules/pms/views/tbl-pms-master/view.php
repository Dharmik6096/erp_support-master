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

$this->title = Yii::t('app', 'PMS Master');
$this->params['backUrl'] = Url::to(['/pms/tbl-pms-master/index']);
?>

<div class="block shadow-z-1 paddingview">

    <div class="block-title">
        <h1>PMS Master</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
                [
                'columns' => [
                        ['attribute' => 'pms_master_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('pms_master_code') . '"><i class="fa fa-check-square-o fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pms_master_code') . '</span><br/>' . $model->pms_master_code . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'pms_datetime',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('pms_datetime') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pms_datetime') . '</span><br/>' . Yii::$app->controls->view_date_time($model->pms_datetime) . '</div>',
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
                        ['attribute' => 'vlcc_name',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('vlcc_name') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_name') . '</span><br/>' . $model->vlcc_name . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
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
                        ['attribute' => 'contact_person',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('contact_person') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person') . '</span><br/>' . $model->contact_person . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
                [
                'columns' => [
                        ['attribute' => 'contact_person_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('contact_person_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person_no') . '</span><br/>' . $model->contact_person_no . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'location_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'pms_remarks',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('pms_remarks') . '"><i class="gi gi-file fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pms_remarks') . '</span><br/>' . $model->pms_remarks . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
//                    ['attribute' => 'state_code',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                    ['attribute' => 'district_code',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
                ]
            ],
//            [
//                'columns' => [
//                    ['attribute' => 'pms_status',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('pms_status') . '"><i class="gi gi-cogwheel fa-1halfx  text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pms_status') . '</span><br/>' . html::encode($model->getCurrentPmsStatus()) . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                ]
//            ],
//            [
//                'columns' => [
//                    ['attribute' => 'update_status',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('update_status') . '"><i class="fa fa-exclamation-circle fa-1halfx text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('update_status') . '</span><br/>' . (!empty($model->update_status) && isset(Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status]) ? Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status] : 'N/A') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                    ['attribute' => 'approval_status',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('approval_status') . '"><i class="fa fa-exclamation-circle fa-1halfx text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_status') . '</span><br/>' . Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                    ['attribute' => 'approval_remarks',
//                        'format' => 'raw',
//                        'label' => '<span title="' . $model->getAttributeLabel('approval_remarks') . '"><i class="gi gi-file fa-1halfx  text-muted"></i> </span>',
//                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_remarks') . '</span><br/>' . $model->approval_remarks . '</div>',
//                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                    ],
//                ]
//            ],
            [
                'columns' => [
                        ['attribute' => 'pms_performance',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('pms_performance') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pms_performance') . '</span><br/>' . $model->pms_performance . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'lat_long',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('lat_long') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('lat_long') . '</span><br/>' . $model->lat_long . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                        ['attribute' => 'entry_type',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('entry_type') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('entry_type') . '</span><br/>' . $model->entry_type . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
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
    <div class="block-title"><h2>PMS Signature</h2></div>
    <div class="row">
        <?php
        $attachment = Yii::$app->general->getAttachment('tbl_pms_master', $model->pms_master_code, TRUE, TRUE);
        foreach ($attachment as $i => $data) {
            if ($i <= 2) {
                ?>
                <div class="col-sm-1">
                    <div class="col-sm-12">
                        <?php
                        echo Html::a(Html::img($data->thumbnail, ['class' => 'thumbnail_image_large', 'alt' => '']), $data->attachment, [
                            'class' => 'image-popup-no-margins',
                            'download' => $data->attachment_type,
                        ]);
                        ?>
                    </div>
                    <div class="col-sm-12 text-center">
                        <?= ($i == 0 ? Yii::t('app', 'EIPL') : Yii::t('app', 'Supervisor')) ?>
                    </div>
                </div>
            <?php
            }
        }
        ?>
    </div>
</div>

<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>PMS Details</h2></div>

    <?php
    $attribute = [
            ['attribute' => 'pms_detail_code'],
//        ['attribute' => 'machine_code'],
        ['attribute' => 'machine_name'],
            ['attribute' => 'machine_sr_no'],
    ];

    $grid_option = [
        'id' => 'pms-detail-grid',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 view_pms_activity', 'data-pms_detail_code' => $model->pms_detail_code];
                return GhostHtml::a_alert('<i class="fa fa-search"></i>', ['/pms/tbl-pms-master/activity-view', 'pms_detail_code' => $model->pms_detail_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($fdataProvider, $fsearchModel, $grid_option);
    ?>
</div>


<div id="PmsActivity"></div>
<?php
$script = "
        $('.view_pms_activity').on('click',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var pms_detail_code= $(this).attr('data-pms_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/pms/tbl-pms-master/activity-view']) . "',
                data:{'pms_detail_code':pms_detail_code},
                success: function(data) {     
                    $('#PmsActivity').html(data);
                    $('#PmsActivityModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });";
$this->registerJs($script, View::POS_END, 'assign-complaint');
?>