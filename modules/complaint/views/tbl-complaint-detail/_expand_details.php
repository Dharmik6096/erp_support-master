<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Complaint Log');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/view', 'id' => $complaint_code]);
?>
<p></p>
<div id="jobBox assign-complaint" class="job-div widget shadow-z-1 hide_search_filter">
    <div class="row block-title">
        <div class="col-sm-6">
            <h2 class="col-sm-12"><b>Complaint Code:</b> <?= $complaint_code ?> </h2>
        </div>
        <div class="col-sm-6">
            <h2 class="col-md-12"><b>Complaint Detail Code:</b> <?= $complaint_detail_code ?> </h2>
        </div>
    </div>
</div>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Service Detail</h2></div>
    <?php
    $attribute = [
        ['attribute' => 'user_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            },
        ],
        ['attribute' => 'product_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->productName, 'field_value');
            },
        ],
        ['attribute' => 'old_sr_no', 'enableSorting' => false],
        ['attribute' => 'old_pass', 'enableSorting' => false,
            'value' => function ($model) {
                return empty($model->old_pass) ? Yii::$app->general->getforeignkey($model->compDetailCode, 'old_pass') : $model->old_pass;
                // return Yii::$app->general->getforeignkey($model->compDetailCode, 'old_pass');
            },
        ],
        ['attribute' => 'old_grep_no', 'enableSorting' => false],
        ['attribute' => 'new_sr_no', 'enableSorting' => false],
        ['attribute' => 'new_pass', 'enableSorting' => false,
            'value' => function ($model) {
                return empty($model->new_pass) ? Yii::$app->general->getforeignkey($model->compDetailCode, 'new_pass') : $model->new_pass;
                //return Yii::$app->general->getforeignkey($model->compDetailCode, 'new_pass');
            },
        ],
        ['attribute' => 'new_grep_no', 'enableSorting' => false],
        ['attribute' => 'narration', 'enableSorting' => false],
        ['attribute' => 'remarks', 'enableSorting' => false],
        ['attribute' => 'cost_detail', 'enableSorting' => false],
    ];

    $grid_option = [
        'id' => 'service-type',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($transactionDataProvider, $transactionSearchModel, $grid_option);
    ?>

</div>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Complaint Attachment</h2></div>
    <div class="row">
        <?php
        $attachment = Yii::$app->general->getAttachment('tbl_complaint_detail', $complaint_detail_code, TRUE, TRUE);
        foreach ($attachment as $data) {
            ?>
            <div class="col-sm-1">
                <div class="col-sm-12">
                    <?php
                    echo Html::a(Html::img($data->thumbnail, ['class' => 'thumbnail_image_large', 'alt' => '']), $data->attachment, [
                        'class' => 'image-popup-no-margins',
                        'download' => $data->attachment_type,
                    ]);
                    ?>
                </div>
                <div class="col-sm-12">
                    <?= $data->remarks ?>
                </div>
            </div>
        <?php }
        ?>
    </div>
</div>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Complaint Activity</h2></div>
    <?php
    $attribute = [
        ['attribute' => 'user_code', 'enableSorting' => false,
            'value' => function ($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            },
        ],
        ['attribute' => 'activity_type', 'enableSorting' => false],
        ['attribute' => 'remarks', 'enableSorting' => false],
        ['attribute' => 'narration', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'complaint-activity',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($activityDataProvider, $activitySearchModel, $grid_option);
    ?>

</div>