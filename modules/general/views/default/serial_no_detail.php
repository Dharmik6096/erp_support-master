<?php

use yii\helpers\Html;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;

$this->title = Yii::$app->label->title('view', 'Serial No Wise');
?>
<div class="tbl-locations-create">

    <?=
    $this->render('_search_srno', [
        'model' => $dispatchModel
    ])
    ?>

</div>

<div class="panel panel-default panel-grid panel-main">
    <div class="panel-body">
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Sales Records</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'dispatch_detail_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'product_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                        }, 'filter' => FALSE],
                    ['label' => 'Project', 'attribute' => 'project_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['projectCode'], 'project_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Party', 'attribute' => 'org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['orgMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Location', 'attribute' => 'location_detail', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->detailCode, 'location_detail');
                        }, 'filter' => FALSE],
//                    ['attribute' => 'sr_no', 'filter' => FALSE],
                    ['attribute' => 'warranty_period', 'value' => function($model) {
                            return (int) $model->warranty_period . ' Days';
                        }, 'filter' => FALSE],
                    ['label' => 'Dispatch Date', 'attribute' => 'dispatch_datetime', 'value' => function($model) {
                            return Yii::$app->controls->view_date(Yii::$app->general->getforeignkey($model->detailCode, 'dispatch_datetime'));
                        }, 'filter' => FALSE],
                ];
                $grid_option = [
                    'id' => 'sales-record',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($dispatchData, $dispatchModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Vlcc Dispatch</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'dispatch_vlcc_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'machine_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->machineType, 'field_value');
                        }, 'filter' => FALSE],
                    ['label' => 'Project', 'attribute' => 'project_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['projectCode'], 'project_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Org. Name', 'attribute' => 'org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['orgMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Org. Type', 'attribute' => 'org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['orgMasterCode', 'orgMasterType'], 'field_value');
                        }, 'filter' => FALSE],
                    ['attribute' => 'dispatch_type', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['dispatchType'], 'field_value');
                        }, 'filter' => FALSE],
                    ['label' => 'Location', 'attribute' => 'location_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->detailCode, ['locationCode'], 'location_name');
                        }, 'filter' => FALSE],
                    ['label' => 'VLCC', 'attribute' => 'vlcc_detail', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->detailCode, 'vlcc_name');
                        }, 'filter' => FALSE],
                    ['attribute' => 'contact_person', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->detailCode, 'contact_person');
                        }, 'filter' => FALSE],
                    ['attribute' => 'contact_person_no', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->detailCode, 'contact_person_no');
                        }, 'filter' => FALSE],
//                            ['label' => 'Sr. No.', 'attribute' => 'machine_sr_no', 'filter' => FALSE],
                ];
                $grid_option = [
                    'id' => 'vlcc-dispatch',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($dispVlccData, $dispVlccModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Installation Request</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'installation_request_code', 'filter' => FALSE],
                    ['label' => 'Other Person', 'attribute' => 'other_contact_person_name', 'filter' => FALSE],
                    ['attribute' => 'other_contact_no', 'filter' => FALSE],
                    ['attribute' => 'mobile_no', 'filter' => FALSE],
                    ['attribute' => 'site_ready', 'filter' => FALSE],
                    ['attribute' => 'device_ready', 'filter' => FALSE],
                    ['label' => 'Date', 'attribute' => 'installation_date', 'value' => function($model) {
                            return Yii::$app->controls->view_date($model->installation_date);
                        }, 'filter' => FALSE],
                ];
                $grid_option = [
                    'id' => 'install-req',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($instalreqData, $instalreqModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Installation Detail</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'inst_detail_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'product_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                        }, 'filter' => FALSE],
                    ['label' => 'Project', 'attribute' => 'project_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->installationCode, ['projectCode'], 'project_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Org. Name', 'attribute' => 'org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->installationCode, ['organisationMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Org. Type', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->installationCode, ['organisationMasterCode', 'orgMasterType'], 'field_value');
                        }, 'filter' => FALSE],
                    //                                            ['label' => 'Sr. No.', 'attribute' => 'sr_no', 'filter' => FALSE],
                    ['label' => 'Date', 'attribute' => 'installation_datetime', 'value' => function($model) {
                            return Yii::$app->controls->view_date(Yii::$app->general->getforeignkey($model->installationCode, 'installation_datetime'));
                        }, 'filter' => FALSE],
                    ['attribute' => 'installation_type', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->installationCode, 'installation_type') == '2' ? 'Re-installation' : 'Installation';
                        }, 'filter' => FALSE],
                    ['label' => 'Location', 'attribute' => 'location_detail', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->installationCode, 'location_detail');
                        }, 'filter' => FALSE],
                    ['label' => 'VLCC', 'attribute' => 'vlcc_detail', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->installationCode, 'vlcc_detail');
                        }, 'filter' => FALSE],
                    ['label' => 'Contact Person', 'attribute' => 'contact_person', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->installationCode, 'contact_person');
                        }, 'filter' => FALSE],
                    ['label' => 'Contact No.', 'attribute' => 'contact_person_no', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->installationCode, 'mobile_no');
                        }, 'filter' => FALSE],
                    ['attribute' => 'warranty_period', 'value' => function($model) {
                            return (int) $model->warranty_period . ' Days';
                        }, 'filter' => FALSE],
                ];
                $grid_option = [
                    'id' => 'install-detail',
                    'attributes' => $attribute,
                    'active_column' => false,
                    'actions' => [
                        'delete_product_detail' => function ($url, $model) {
                            $class = ' btn margin0_10 pd0 ';
                            $title = 'Delete';
                            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'delete_product_detail ml15 ', 'data-inst_detail_code' => $model->inst_detail_code, 'disabled' => ''];
                            return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/installation/tbl-installation/delete-find-product-detail', 'inst_detail_code' => $model->inst_detail_code], $options);
                        },
                    ]
                ];
                Yii::$app->grid->bind($instalData, $instalModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Complaint Detail</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'complaint_detail_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'machine_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->machineType, 'field_value');
                        }, 'filter' => FALSE],
//                                                    ['label' => 'Sr. No.', 'attribute' => 'machine_sr_no', 'filter' => FALSE],
                    ['label' => 'Project', 'attribute' => 'project_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->complaintCode, ['projectCode'], 'project_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Party', 'attribute' => 'party_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->complaintCode, ['orgMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Org. Type', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->complaintCode, ['orgMasterCode', 'orgMasterType'], 'field_value');
                        }, 'filter' => FALSE],
                    ['label' => 'Location', 'attribute' => 'location_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->complaintCode, ['locationCode'], 'location_name');
                        }, 'filter' => FALSE],
                    ['label' => 'Date', 'attribute' => 'complaint_datetime', 'value' => function($model) {
                            return Yii::$app->controls->view_date(Yii::$app->general->getforeignkey($model->complaintCode, 'complaint_datetime'));
                        }, 'filter' => FALSE],
                    ['label' => 'Contact Person', 'attribute' => 'contact_person', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->complaintCode, 'contact_person');
                        }, 'filter' => FALSE],
                    ['label' => 'Contact No.', 'attribute' => 'contact_person_no', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->complaintCode, 'contact_person_no');
                        }, 'filter' => FALSE],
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
                    ['attribute' => 'complaint_status', 'filter' => FALSE, 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
                        },],
                    ['attribute' => 'user_code', 'filter' => FALSE, 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->userCode, 'name');
                        },],
                ];
                $grid_option = [
                    'id' => 'complaint-detail',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($complaintData, $complaintModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Material Dispatch</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'dispatch_transaction_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'product_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                        }, 'filter' => FALSE],
                    ['attribute' => 'product_type', 'filter' => FALSE],
                    ['attribute' => 'qty', 'filter' => FALSE],
                    ['label' => 'Date', 'attribute' => 'dispatch_date', 'value' => function($model) {
                            return Yii::$app->controls->view_date(Yii::$app->general->getforeignkey($model->materialDispCode, 'dispatch_date'));
                        }, 'filter' => FALSE],
                    ['label' => 'From Org.', 'attribute' => 'from_org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->materialDispCode, ['fromOrgMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'To Org.', 'attribute' => 'to_org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->materialDispCode, ['toOrgMasterCode'], 'organisation_name');
                        }, 'filter' => FALSE],
                    ['label' => 'From User', 'attribute' => 'from_user_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->materialDispCode, ['fromUserCode'], 'name');
                        }, 'filter' => FALSE],
                    ['label' => 'To User', 'attribute' => 'to_user_code', 'value' => function($model) {
                            return Yii::$app->general->getmultiforeignkey($model->materialDispCode, ['toUserCode'], 'name');
                        }, 'filter' => FALSE],
                    ['label' => 'Invoice No.', 'attribute' => 'invoice_no', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->materialDispCode, 'invoice_no');
                        }, 'filter' => FALSE],
                    ['attribute' => 'sr_no', 'filter' => FALSE],
                ];
                $grid_option = [
                    'id' => 'material-disp-record',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($materialDispData, $materialDispModel, $grid_option);
                ?>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="col-sm-12 view-subtitle"><h4 class="panel-subtitle">Transfer Stock</h4></div>
            <div class="form-grid">
                <?php
                $attribute = [
                    ['attribute' => 'stock_transaction_code', 'filter' => FALSE],
                    ['label' => 'Product', 'attribute' => 'product_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
                        }, 'filter' => FALSE],
                    ['attribute' => 'old_qty', 'filter' => false],
                    ['attribute' => 'new_qty', 'filter' => false],
                    ['attribute' => 'qty', 'filter' => false],
                    ['attribute' => 'type', 'value' => function($model) {
                            return Yii::$app->dropdown->getRecords('type')['data'][$model->type];
                        }, 'filter' => false],
                    ['attribute' => 'from_user_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->userCode, 'name');
                        }, 'filter' => false],
                    ['attribute' => 'to_user_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->toUserCode, 'name');
                        }, 'filter' => false],
                    ['attribute' => 'from_org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
                        }, 'filter' => false],
                    ['attribute' => 'to_org_master_code', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->toOrgMasterCode, 'organisation_name');
                        }, 'filter' => false],
                    ['attribute' => 'transaction_type', 'filter' => false],
                    ['attribute' => 'transaction_date', 'filter' => false, 'value' => function($model) {
                            return !empty($model->transaction_date) ? date('d-m-Y', strtotime($model->transaction_date)) : $model->transaction_date;
                        }],
                ];
                $grid_option = [
                    'id' => 'material-stock-record',
                    'attributes' => $attribute,
                    'active_column' => false,
                ];
                Yii::$app->grid->bind($stockData, $stockModel, $grid_option);
                ?>
            </div>
        </div>

        <?php
        $script = "$('.kv-grid-toolbar').hide();
        $(document).on('click','.delete_product_detail',function(e){
            var id= $(this).attr('data-inst_detail_code');
            var bln = true;
            bootbox.confirm({
                message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Are you sure you want to delete this product?</div></div>',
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
                                url: '" . Url::to(['/installation/tbl-installation/delete-find-product-detail']) . "',
                                data: {'id' : id},
                                success: function(data) {

                                    var obj1 = $.parseJSON(data);
                                    if (obj1.status == 'success') {
                                        location.reload(true);
                                    } else if (obj1.status == 'error') {
                                        bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj1.msg+'</div></div>');
                                        $('#loadercontent').hide();
                                        $('#pageloader').hide();
                                    } else {
                                        $('#loadercontent').hide();
                                        $('#pageloader').hide();
                                    }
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
        
            ";
        $this->registerJs($script, View::POS_END, 'create-detail');
        ?>


