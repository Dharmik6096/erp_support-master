<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'Project');
$this->params['backUrl'] = Url::to(['/organisation/tbl-project/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <div class="block-title">
            <h1><?= Html::encode($model->project_name) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'project_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_code') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . $model->project_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'project_group_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_group_code') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('project_group_code') . '</span><br/>' . $model->project_group_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'project_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_name') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('project_name') . '</span><br/>' . $model->project_name,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . $model->org_master_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>