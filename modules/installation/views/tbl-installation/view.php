<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\installation\models\TblInstallation */

$this->title = Yii::t('app', 'Installation');
$this->params['backUrl'] = Url::to(['/installation/tbl-installation/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <?php
        $status = Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
        $status_value = ['Rejected'];
        $approval_section_flag = true;
        if($status == 'Created' && $model->status == 2){
            $approval_section_flag = false; 
        }
        // var_dump($approval_section_flag);die;
        if (!in_array($status, $status_value) && $approval_section_flag) {
        ?>
        <?php
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Installation Status', 'data-installation_code' => $model->installation_code, 'class' => 'installation-status ap btn btn-fab btn-raised btn-danger add myButton'];
        ?>
        <?= GhostHtml::a_alert('<i class="glyphicon glyphicon-check"></i>', ['/installation/tbl-installation/installation-status', 'id' => $model->installation_code], $options); ?>
        <?php }; ?>
        <div class="block-title">
            <h1>Installation</h1>        
        </div>
        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
//               
                [
                    'columns' => [
                        ['attribute' => 'installation_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('installation_code') . '"><i class="fa fa-check-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('installation_code') . '</span><br/>' . $model->installation_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'installation_datetime',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('installation_datetime') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('installation_datetime') . '</span><br/>' . Yii::$app->controls->view_date_time($model->installation_datetime) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class=" gi gi-package fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'vlcc_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_code') . '"><i class=" fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_code') . '</span><br/>' . $model->vlcc_code . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'vlcc_detail',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('vlcc_detail') . '"><i class=" fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('vlcc_detail') . '</span><br/>' . $model->vlcc_detail . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'other1',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('other1') . '"><i class=" gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('other1') . '</span><br/>' . $model->other1 . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'org_master_code1',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code1') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code1') . '</span><br/>' . Yii::t('app', Yii::$app->general->getmultiforeignkey($model->organisationMasterCode, ['orgMasterType'], 'field_value')) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="fa fa-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->organisationMasterCode, 'organisation_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'state_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'mobile_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('mobile_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('mobile_no') . '</span><br/>' . $model->mobile_no . '</div>',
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
                        ['attribute' => 'email',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('email') . '"><i class="gi gi-envelope fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('email') . '</span><br/>' . $model->email . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
//                        ['attribute' => 'received',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('received') . '"><i class="fa fa-hdd-o fa-1halfx  text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('received') . '</span><br/>' . ($model->received == 1 ? 'Yes' : 'No') . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                        ['attribute' => 'user_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'other2',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('other2') . '"><i class=" gi gi-globe_af fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('other2') . '</span><br/>' . $model->other2 . '</div>',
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
                        ['attribute' => 'approval_remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('approval_remarks') . '"><i class=" gi gi-file fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('approval_remarks') . '</span><br/>' . $model->approval_remarks . '</div>',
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
                        ['attribute' => 'updated_at',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('updated_at') . '"><i class="gi gi-calendar fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('updated_at') . '</span><br/>' . Yii::$app->controls->view_date_time($model->updated_at) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'updated_by',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('updated_by') . '"><i class="  gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('updated_by') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userUpdate, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'location_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->locationCode, 'location_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
//                        ['attribute' => 'amount',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('amount') . '"><i class="fa fa-money fa-1halfx  text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('amount') . '</span><br/>' . $model->amount . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                        ['attribute' => 'remarks',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                            'valueColOptions' => ['style' => 'width:65%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'entry_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('entry_type') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('entry_type') . '</span><br/>' . $model->entry_type . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
//                        ['attribute' => 'device_id',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('device_id') . '"><i class="fa fa-hdd-o fa-1halfx  text-muted"></i> </span>',
//                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('device_id') . '</span><br/>' . $model->device_id . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                    ]
                ],
                [
                    'columns' => [
                        [
                            'attribute' => 'org_details',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="gi gi-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . $model->getOrganisations() . '</div>',
                            'valueColOptions' => ['style' => 'width:65%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
//                        ['attribute' => 'location_detail',
//                            'format' => 'raw',
//                            'label' => '<span title="' . $model->getAttributeLabel('location_detail') . '"><i class="gi gi-google_maps fa-1halfx  text-muted"></i> </span>',
//                            'value' => '<div class="detail-value height146"><span class="view-label">' . $model->getAttributeLabel('location_detail') . '</span><br/>' . $model->location_detail . '</div>',
//                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
//                        ],
                        [
                            'attribute' => 'attachment',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('attachment') . '"><i class="fa fa-picture-o fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value imageh112 height146"><span class="view-label">' . 'Signature' . '</span><br/>' . Yii::$app->general->getAttachment($model->tableSchema->name, $model->installation_code, FALSE, FALSE, 'signature') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>



<?=
$this->render('@app/modules/installation/views/tbl-installation-detail/installation_detail', [
    'model' => $model,
    'ddataProvider' => $ddataProvider,
    'dsearchModel' => $dsearchModel,
])
?>


<?=
$this->render('@app/modules/installation/views/tbl-installation-misc/installation_misc', [
    'model' => $model,
    'mdataProvider' => $mdataProvider,
    'msearchModel' => $msearchModel,
])
?>
<div id="InstallationStatus"></div>
<?php
$script = " $(document).ready(function(){
        $(document).on('click','.installation-status',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var installation_code= $(this).attr('data-installation_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/installation/tbl-installation/installation-status']) . "',
                data:{'installation_code':installation_code},
                success: function(data) {     
                    $('#InstallationStatus').html(data);
                    $('#InstallationStatusModal').modal('toggle');    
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
$this->registerJs($script, View::POS_END, 'installation-status');
?> 