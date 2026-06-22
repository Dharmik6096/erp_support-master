<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'Bulk Notification');
$this->params['backUrl'] = Url::to(['/sms/tbl-bulk-notification/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1><?= $model->getAttributeLabel('bulk_notification_id') ?> : <?= Html::encode($model->bulk_notification_id) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'app_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('app_type') . '"><i class="glyphicon glyphicon-phone fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('app_type') . '</span><br/>' . Yii::$app->general->getforeignkey($model->apiMaster, 'api_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'user_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_type') . '"><i class="fa fa-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_type') . '</span><br/>' . (!empty($model->user_type) ? $model->user_type : 'N/A') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'user_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class="fa fa-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'department_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('department_code') . '"><i class="gi  gi-building fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('department_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->departmentCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'branch_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('branch_code') . '"><i class="gi  gi-building fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . Yii::t('app', 'Branch') . '</span><br/>' . ($model->user_type != 'OTHER' && $model->app_type == 1 ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name') : 'N/A') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class="gi gi-package fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->projectCode, 'project_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'wef_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('wef_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('wef_date') . '</span><br/>' . Yii::$app->controls->view_date($model->wef_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'campaign_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('campaign_name') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('campaign_name') . '</span><br/>' . $model->campaign_name . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'title',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('title') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('title') . '</span><br/>' . $model->title . '</div>',
                            'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'message',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('message') . '"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('message') . '</span><br/>' . $model->message . '</div>',
                            'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        [
                            'attribute' => 'org_details',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_details') . '"><i class="gi gi-building fa-1halfx  text-muted"></i> </span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_details') . '</span><br/>' . Yii::$app->general->getOrgDetail($model) . '</div>',
                            'valueColOptions' => ['style' => 'width:80%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>
