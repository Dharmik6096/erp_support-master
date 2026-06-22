<?php

use app\modules\inventory\models\TblBranchStockReport;
use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Complaint List</h2></div>-->

    <?php
    $attribute = [
            ['attribute' => 'complaint_code', 'enableSorting' => false],
            ['attribute' => 'complaint_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->complaint_datetime);
            }],
            ['attribute' => 'project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
            }],
            ['attribute' => 'location_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
            }],
            ['attribute' => 'org_master_code1', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value'));
            }],
            ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
            }],
            ['attribute' => 'complaint_status', 'enableSorting' => false, 'value' => function($model) {
                return $model->getCurrentCompaintStatus();
            }],
            ['label' => Yii::t('app', 'Branch'), 'enableSorting' => false, 'value' => function($model) {
                return $model->getBranchName();
            }],
            ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return $model->getComplaintUsers();
            }],
            ['attribute' => 'complaint_at', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->complaintAt, 'field_value');
            }],
            ['attribute' => 'approval_status', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
            }],
            ['attribute' => 'update_status', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->update_status) ? Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status] : 'N/A';
            }],
            ['attribute' => 'updated_at', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->updated_at);
            }],
            ['attribute' => 'created_by', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCreate, 'name') != 'N/A' || '' ? Yii::$app->general->getforeignkey($model->userCreate, 'name') : $model->created_by;
            }],
            ['attribute' => 'updated_by', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userUpdate, 'name');
            }],
            ['attribute' => 'entry_type', 'enableSorting' => false],
            ['attribute' => 'final_status',
            'value' => function($model) {
                return isset(Yii::$app->dropdown->getRecords('final_status')['data'][$model->final_status]) ? Yii::$app->dropdown->getRecords('final_status')['data'][$model->final_status] : '';
            }, 'enableSorting' => false],
            ['attribute' => 'final_status_from', 'enableSorting' => false],
            ['attribute' => 'final_status_by', 'enableSorting' => false, 'value' => function($model) {
                if ($model->final_status_from == 'PORTAL') {
                    return $model->userStatusBy ? $model->userStatusBy->name : 'N/A';
                } else if ($model->final_status_from == 'CUSTOMER') {
                    return $model->appStatusBy ? $model->appStatusBy->name : 'N/A';
                } else {
                    return 'N/A';
                }
            }],
            ['attribute' => 'final_status_at', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date_time($model->final_status_at);
            }],
            ['attribute' => 'final_status_remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'dispatch-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/complaint/tbl-complaint/view', 'id' => $model->complaint_code], $options);
            },
            'edit' => function ($url, $model) {
                $tbl_branch_stock_report = new TblBranchStockReport();
                $disable_class = $tbl_branch_stock_report->check_cut_off($model->complaint_code, $model->complaint_datetime) ? 'disabled' : '';
                $class = strtoupper($model->getCurrentCompaintStatus()) != strtoupper('Created') && Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') == 'Approved' && $model->final_status != 1 ? '' : ' disabled ';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class . ' ' . $disable_class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/complaint/tbl-complaint/update', 'id' => $model->complaint_code], $options);
            },
            'print_challan' => function ($url, $model) {
                $options = ['target' => '_blank', 'title' => Yii::t('app', 'Print'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Print', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-print"></i>', ['/complaint/tbl-complaint/print-complaint', 'id' => $model->complaint_code], $options);
            },
            'complaint_assignment' => function ($url, $model) {
                $disable_assign = !empty($model->complaintDetails) ? false : true;
                $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
                $class = strtoupper($model->getCurrentCompaintStatus()) == strtoupper('Resolved') ? 'disabled' : '';
//                        $class = ($model->complaint_status == '176') ? '' : ($model->complaint_status == '177' ? 'green_icon' : '');
                $class = $class . ' btn margin0_10 pd0 ' . $assign_icon_class;
                $title = Yii::t('app', 'Assign'); //$model->getCurrentCompaintStatus(); //Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => 'applicability-modal ' . $class, 'data-complaint_code' => $model->complaint_code, 'data-machine_code' => '', 'disabled' => $disable_assign];
                return GhostHtml::a_alert('<i class="fa fa-user"></i>', ['/complaint/tbl-complaint-assignment/assign-complaint', 'complaint_code' => $model->complaint_code], $options);
            },
            'past_update' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'Past Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Past Update', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-clock-o"></i>', ['/complaint/tbl-complaint/past-update', 'id' => $model->complaint_code], $options);
            },
            'update_all' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'Update All'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update All', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-edit"></i>', ['/complaint/tbl-complaint/update-all', 'id' => $model->complaint_code], $options);
            },
            'close_complaint' => function ($url, $model) {
                $class = (strtoupper($model->getCurrentCompaintStatus()) == strtoupper('Resolved') && $model->final_status != 1) ? '' : ' disabled';
                $options = ['class' => 'btn margin0_10 pd0' . $class . ' close-complaint-btn', 'title' => 'Close Complaint', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Close Complaint'];
                return GhostHtml::a('<i class="fa fa-times-circle"></i>', ['/complaint/tbl-complaint/view-close-complaint', 'id' => $model->complaint_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>