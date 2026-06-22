<?php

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
    <!--<div class="block-title"><h2>Installation List</h2></div>-->

    <?php
    $attribute = [
            ['attribute' => 'trip_code', 'enableSorting' => false],
            ['attribute' => 'trip_no', 'enableSorting' => false],
            ['attribute' => 'from_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->from_date);
            }],
            ['attribute' => 'to_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->to_date);
            }],
            ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
            ['attribute' => 'purpose', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->masterCode, 'field_value');
//                return Yii::$app->general->getGeneralMasterName($model->purpose);
            }],
            ['attribute' => 'region_code', 'enableSorting' => false, 'value' => function($model) {
                $regionName = Yii::$app->general->getforeignkey($model->regionMasterCode, 'field_value');
//                $regionName = Yii::$app->general->getGeneralMasterName($model->region_code);

                return !empty($regionName) ? $regionName : Yii::$app->general->getforeignkey($model->regionCode, 'region_name');
            }],
            ['attribute' => 'travelling_mode', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getGeneralMasterName($model->travelling_mode);
                return Yii::$app->general->getforeignkey($model->travellingMode, 'field_value');
            }],
            ['attribute' => 'status', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getGeneralMasterName($model->status);
                return Yii::$app->general->getforeignkey($model->statusMasterCode, 'field_value');
            }],
            ['attribute' => 'remarks', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'trip-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $class = 'btn margin0_10 pd0';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'View'), 'class' => 'trip-request-modal ' . $class, 'data-trip_code' => $model->trip_code, 'data-view_type' => 'approve'];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/trip/tbl-trip-request/trip-view', 'trip_code' => $model->trip_code], $options);
            },
            'detail_view_list' => function ($url, $model) {
                $class = 'btn margin0_10 pd0';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Detail View'), 'class' => 'trip-request-modal ' . $class, 'data-trip_code' => $model->trip_code, 'data-view_type' => 'approve'];
                return GhostHtml::a('<i class="fa fa-eye"></i>', ['/trip/tbl-trip-request/detail-trip-view', 'trip_code' => $model->trip_code], $options);
            },
            'edit' => function ($url, $model) {
                $class = 'btn margin0_10 pd0';
                $SubOrdinates = $model->getSubOrdinatesUser();
                $SubOrdinates[] = $model->user_code;
//                $status = Yii::$app->general->getGeneralMasterName($model->status);
                $status = Yii::$app->general->getforeignkey($model->statusMasterCode, 'field_value');
                $status = strtolower($status);
                $class .= !in_array($status, ['closed', 'rejected']) && Yii::$app->session->get('UserCode') == $model->user_code ? "" : " disabled ";
//                $class .= Yii::$app->general->getGeneralMasterName($model->status) == 'Closed' || Yii::$app->general->getGeneralMasterName($model->status) == 'Rejected' || !in_array(Yii::$app->session->get('UserCode'), $SubOrdinates) ? ' disabled ' : '';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Edit'), 'class' => 'trip-request-modal-a ' . $class, 'data-trip_code' => $model->trip_code, 'data-view_type' => 'view'];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/trip/tbl-trip-request/update', 'trip_code' => $model->trip_code], $options);
            },
            'expence' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $ref_type = 'TRIP';
                $satus = Yii::$app->general->getforeignkey($model->statusMasterCode, 'field_value');
                $id = $model->getExpenseMasterCode();
                $expStatus = $model->getExpenseStatus($id);
                $org_master_code = Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode'], 'org_master_code');
                $org_master_code = ($org_master_code == 'N/A') ? '' : $org_master_code;
                $from_date = Yii::$app->controls->view_date($model->from_date);
                $to_date = Yii::$app->controls->view_date($model->to_date);
                $url = ['/expense/tbl-expense-master/create', 'id' => $id, 'ref_type' => 'TRIP', 'ref_code' => $model->trip_code];
//                $url = !empty($id) && Yii::$app->general->getGeneralMasterName($model->status) == 'Closed' ? ['/expense/tbl-expense-master/update-expense-detail', 'org_master_code' => $org_master_code, 'user_code' => $model->user_code, 'from_date' => $from_date, 'to_date' => $to_date, 'status' => $expStatus, 'exp_type' => 1] : $url;
                $url = !empty($id) && $satus == 'Closed' ? ['/expense/tbl-expense-master/update-expense-detail', 'org_master_code' => $org_master_code, 'user_code' => $model->user_code, 'from_date' => $from_date, 'to_date' => $to_date, 'status' => $expStatus, 'exp_type' => 1] : $url;
//                $class .= !empty($id) && Yii::$app->general->getGeneralMasterName($model->status) == 'Closed' ? '' : (Yii::$app->general->getGeneralMasterName($model->status) == 'Approved' ? ' ' : ' disabled');
                $class .= !empty($id) && $satus == 'Closed' ? '' : ($satus == 'Approved' ? ' ' : ' disabled');
                $loginUser = Yii::$app->session->get('UserCode');
                $class .= $model->user_code == $loginUser ? '' : ' disabled ';
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Expence'), 'class' => 'close-trip-modal ' . $class, 'data-trip_code' => $model->trip_code];
                !empty($id) && $satus == 'Closed' ? $options['target'] = '_blank' : '';
                return GhostHtml::a('<i class="fa fa-money"></i>', $url, $options);
            },
            'print_challan' => function ($url, $model) {
                $class = ' btn margin0_10 pd0 ';
                $id = $model->getExpenseMasterCode();
                $class .= !empty($id) ? '' : 'disabled';
                $options = ['target' => '_blank', 'title' => Yii::t('app', 'Print'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Print', 'class' => $class];
                return GhostHtml::a('<i class="fa fa-print"></i>', ['/trip/tbl-trip-request/print-expense', 'id' => $id], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
