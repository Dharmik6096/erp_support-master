<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;

//use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Organization Details');
$this->params['backUrl'] = Url::to(['/organisation/tbl-organisation-master/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1> <?= $model->getAttributeLabel('org_master_code') ?> : <?= Html::encode($model->org_master_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'org_master_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_type') . '"><i class="fa fa-building fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_type') . '</span><br/>' . Yii::t('app', Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value')) . '</div>',
                            'valueColOptions' => ['style' => 'width:45%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'organisation_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('organisation_name') . '"><i class="fa fa-building fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('organisation_name') . '</span><br/>' . $model->organisation_name . '</div>',
                            'valueColOptions' => ['style' => 'width:45%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'contact_person',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_person') . '"><i class="gi gi-user fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_person') . '</span><br/>' . $model->contact_person . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'mobile_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('mobile_no') . '"><i class="gi gi-earphone fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('mobile_no') . '</span><br/>' . $model->mobile_no . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'email',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('email') . '"><i class="gi gi-envelope fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('email') . '</span><br/>' . $model->email . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ], ['attribute' => 'email',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('region_code') . '"><i class="gi gi-globe_af fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('region_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->regionCode, 'region_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'bank_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('bank_code') . '"><i class="gi mdi-action-account-balance fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('bank_code') . '</span><br/>' . $model->bank_code . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'branch_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('branch_code') . '"><i class="gi mdi-action-account-balance fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('branch_code') . '</span><br/>' . $model->branch_code . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'account_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('account_no') . '"><i class="gi mdi-action-account-circle fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('account_no') . '</span><br/>' . $model->account_no . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'nearest_branch',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('nearest_branch') . '"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('nearest_branch') . '</span><br/>' . Yii::$app->general->getforeignkey($model->nearestBranchCode, 'organisation_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'state_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'sub_district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('sub_district_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('sub_district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->subDistrictCode, 'sub_district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
//                             Yii::$app->general->getforeignkey($model->subDistrcitCode, 'sub_district_name')
                        ],
                        ['attribute' => 'village_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('village_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('village_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->villageCode, 'village_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'org_details',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="fa fa-building fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . $model->getOrganisations() . '</div>',
                            'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>

<?php
$data = $dataProvider->getModels();
if (!empty($data)) {
    $type = Yii::$app->general->getforeignkey($data[0]->orgMasterType, 'field_value')
    ?>
    <div class="block shadow-z-1 paddingview hide_search_filter">
        <div class="block-title"><h2><?= $type ?> Details</h2></div>


        <?php
        $attribute = [
            ['attribute' => 'org_master_code', 'enableSorting' => false],
            ['attribute' => 'org_master_type', 'enableSorting' => false,
                'value' => function ($model) {
                    return Yii::$app->general->getforeignkey($model->orgMasterType, 'field_value');
                },
            ],
            ['attribute' => 'organisation_name', 'enableSorting' => false],
            ['attribute' => 'contact_person', 'enableSorting' => false],
            ['attribute' => 'mobile_no', 'enableSorting' => false],
        ];

        $grid_option = [
            'id' => 'party-detail',
            'attributes' => $attribute,
            'active_column' => false,
            'actions' => [
                'view_list' => function ($url, $model) {
                    $options = ['title' => Yii::t('app', 'View'), 'data-id' => $model->org_master_code, 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center '];
                    return GhostHtml::a('<i class="fa fa-search"></i>', ['/organisation/tbl-organisation-master/view', 'id' => $model->org_master_code], $options);
                },
                    ]
                ];
                Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
                ?>

            </div>
        <?php } ?>