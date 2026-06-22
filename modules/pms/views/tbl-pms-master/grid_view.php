<?php

use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">

    <?php
    $attribute = [
            ['attribute' => 'pms_master_code', 'enableSorting' => false],
            ['attribute' => 'pms_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->pms_datetime);
            }],
            ['attribute' => 'pms_performance', 'enableSorting' => false,],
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
            ['attribute' => 'created_by', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
//        ['label' => Yii::t('app', 'Branch'), 'enableSorting' => false, 'value' => function($model) {
//                return $model->getBranchName();
//            }],
//        ['attribute' => 'approval_status', 'enableSorting' => false, 'value' => function($model) {
//                return Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
//            }],
//        ['attribute' => 'update_status', 'enableSorting' => false, 'value' => function($model) {
//                return !empty($model->update_status) ? Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status] : 'N/A';
//            }],
        ['attribute' => 'entry_type', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'pms-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/pms/tbl-pms-master/view', 'id' => $model->pms_master_code], $options);
            },
            'view_report' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'Report'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-file"></i>', ['/pms/tbl-pms-master/print-pms', 'id' => $model->pms_master_code], $options);
            },
            'edit' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/pms/tbl-pms-master/update', 'id' => $model->pms_master_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
