<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */


$this->title = Yii::t('app', 'Locations');
$this->params['backUrl'] = Url::to(['/organisation/tbl-locations/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        <a id="arrow" class="btn btn-fab btn-raised btn-danger add " href="javascript:void(0);" data-target="#collapseOne" data-toggle="collapse">
            <i class="mdi-navigation-more-vert" ></i>
        </a>
        <div class="actions text-right" id="actions">
            <!--'class'=>"shadow-z-1 action-lable",'class'=>'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary fa fa-pencil'   'class'=>"fa fa-pencil",-->

            <a class="btn btn-effect-ripple btn-fab btn-fab-xs btn-primary"  style="overflow: hidden; position: relative;"><i class="fa fa-pencil"></i></a>
            <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->location_code], ['class' => "action", 'class' => "shadow-z-1 action-lable"]) ?>
        </div>

        <div class="block-title">
            <h1><?= Html::encode($model->location_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'location_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class=" gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . $model->location_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                
                [
                    'columns' => [
                        ['attribute' => 'location_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('project_code') . '</span><br/>' . $model->location_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'state_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class=" gi gi-globe_af fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' .$model->state_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]//Yii::$app->general->getforeignkey($model->stateCode, 'state_name'),
                ],
                [
                    'columns' => [
                        ['attribute' => 'district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('project_name') . '"><i class=" gi gi-globe_af fa-1halfx text-muted"></i> </span>',
                            'value' => '<span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' .$model->district_code,
                            'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]// Yii::$app->general->getforeignkey($model->districtCode, 'district_name')
                    ]
                ],
            ],
        ])
        ?>

    </div>
</div>