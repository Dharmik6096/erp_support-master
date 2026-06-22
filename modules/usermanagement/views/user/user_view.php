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

$this->title = Yii::t('app', 'User Detail');
$this->params['backUrl'] = Url::to(['/usermanagement/user/index']);
?>

<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>User Detail</h1>
    </div>
    <?=
    DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-vcenter user-view'],
        'attributes' => [
            [
                'columns' => [
                    ['attribute' => 'name',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('name') . '"><i class="gi gi-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('name') . '</span><br/>' . $model->name . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'username',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('username') . '"><i class="fa fa-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('username') . '</span><br/>' . $model->username . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    ['attribute' => 'user_code',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class="fa fa-user fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . $model->user_code . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                    ['attribute' => 'mobile_no',
                        'format' => 'raw',
                        'label' => '<span title="' . $model->getAttributeLabel('mobile_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i> </span>',
                        'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('mobile_no') . '</span><br/>' . $model->mobile_no . '</div>',
                        'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    [ 'format' => 'raw',
                        'label' => '<span title="projects"><i class="gi gi-package fa-1halfx  text-muted"></i> </span>',
//                        'value' => function ($model) use ($projects) {
//                            return $projects;
//                        },
                        'value' => '<div class="detail-value fix-width"><span class="view-label">' . $model->getAttributeLabel('projects') . '</span><br/>' . $projects . '</div>',
                        'valueColOptions' => ['style' => 'width:60%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
            [
                'columns' => [
                    [ 'format' => 'raw',
                        'label' => '<span title="Locations"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
//                        'value' => function ($model) use ($locations) {
//                            return $locations;
//                        },
                        'value' => '<div class="detail-value fix-width"><span class="view-label">' . $model->getAttributeLabel('Locations') . '</span><br/>' . $locations . '</div>',
                        'valueColOptions' => ['style' => 'width:60%'], 'labelColOptions' => ['style' => 'width:1%']
                    ],
                ]
            ],
        ],
    ])
    ?>
</div>


<!--<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Project Details</h2></div>

<?php
//    $attribute = [
//        ['attribute' => 'project_code', 'enableSorting' => false,],
//        ['attribute' => 'project', 'enableSorting' => false,
//            'value' => function ($model) {
//                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
//            },],
//    ];
//
//    $grid_option = [
//        'id' => 'user-project-grid',
//        'attributes' => $attribute,
//        'active_column' => false,
//    ];
//    Yii::$app->grid->bind($fdataProvider, $fsearchModel, $grid_option);
?>
</div>

<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Location Details</h2></div>

<?php
//    $attribute = [
//        ['attribute' => 'region_code', 'enableSorting' => false, 'value' => function ($model) {
//                return Yii::$app->general->getforeignkey($model->locationCode->regionCode, 'region_name');
//            },],
//        ['attribute' => 'location_code', 'enableSorting' => false,],
//        ['attribute' => 'location', 'enableSorting' => false,
//            'value' => function ($model) {
//                return Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
//            },
//        ],
//    ];
//
//    $grid_option = [
//        'id' => 'user-location-grid',
//        'attributes' => $attribute,
//        'active_column' => false,
//    ];
//    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
?>
</div>-->


