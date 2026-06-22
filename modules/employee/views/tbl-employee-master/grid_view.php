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
    <!--<div class="block-title"><h2>Complaint List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'employee_code', 'enableSorting' => false],
        ['attribute' => 'full_name', 'enableSorting' => false, 'value' => function($model) {
                return $model->first_name . ' ' . $model->middle_name . ' ' . $model->last_name;
            }],
        ['attribute' => 'user_type', 'enableSorting' => false],
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->branchCode, 'organisation_name');
            }],
        ['attribute' => 'contact_no_one', 'enableSorting' => false],
        ['attribute' => 'ref_code_hr', 'enableSorting' => false],
//        ['attribute' => 'branch_code', 'enableSorting' => false],
        ['attribute' => 'joining_date', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->joining_date) ? date('d-m-Y', strtotime($model->joining_date)) : $model->joining_date;
            }],
        ['attribute' => 'leaving_date', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->leaving_date) ? date('d-m-Y', strtotime($model->leaving_date)) : $model->leaving_date;
            }],
    ];
    $grid_option = [
        'id' => 'employee-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/employee/tbl-employee-master/view', 'id' => $model->employee_code], $options);
            },
                    'edit' => function ($url, $model) {
                $class = $model->is_active != 1 ? 'disabled' : '';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/employee/tbl-employee-master/update', 'id' => $model->employee_code], $options);
            },
                    'Organization' => function ($url, $model) {
                $userCode = Yii::$app->general->getforeignkey($model->empUserCode, 'id');
                $class = $userCode != '' && $userCode != 'N/A' ? '' : 'disabled';
                $is_active_class = $model->is_active != 1 ? 'disabled' : '';
                $options = ['target' => '_blank', 'title' => Yii::t('app', 'Organization'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Organization', 'class' => 'btn margin0_10 pd0 ' . $class . $is_active_class];
                return GhostHtml::a('<i class="fa fa-link"></i>', ['/usermanagement/user/organization-map', 'id' => $userCode, 'backUrl' => '/employee/tbl-employee-master/index'], $options);
            },
                    'branch_map' => function ($url, $model) {
                $class = $model->is_active != 1 ? 'disabled' : '';
                $options = ['title' => Yii::t('app', 'Branch Map'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Branch Map', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-users"></i>', ['/employee/tbl-user-branch-mapping/create', 'id' => $model->employee_code], $options);
            },
                ]
            ];

            Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
            ?>

</div>
