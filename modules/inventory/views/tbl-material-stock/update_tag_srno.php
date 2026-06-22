<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\web\View;
use yii\helpers\Html;
use kartik\grid\GridView;

$action = Url::to(['update-old-spare-srno']);
$this->title = Yii::t('app', 'Update Old Spare SR.NO.');
echo $this->render('_tag_srno_search', ['model' => $searchModel]);
?>
<div class="panel panel-default panel-grid panel-main">
    <div class="panel-body">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'update-old-spare-srno',
                    'action' => $action,
        ]);
        ?>

        <?= Html::activeHiddenInput($searchModel, 'org_master_code'); ?>
        <?= Html::activeHiddenInput($searchModel, 'user_code'); ?>
        <?= Html::activeHiddenInput($searchModel, 'f_from_date'); ?>
        <?= Html::activeHiddenInput($searchModel, 'f_to_date'); ?>
        <?= Html::activeHiddenInput($searchModel, 'product_code'); ?>

        <?php
        $attribute = [
            ['attribute' => 'user_code', 'value' => function($model) {
                    return Yii::$app->general->getforeignkey($model->userCode, 'name');
                }, 'filter' => false],
            ['attribute' => 'dispatch_date',
                'label' => Yii::t('app', 'Date'),
                'value' => function($model) {
                    return !empty($model->lastTransactionDate) ? Yii::$app->controls->view_date($model->lastTransactionDate->transaction_date) : '';
                }, 'filter' => false],
            ['attribute' => 'spare_tag_no', 'value' => function($model) {
                    return !empty($model->spare_tag_no) ? $model->spare_tag_no : $model->sr_no;
                }, 'filter' => false],
            ['attribute' => 'sr_no',
                'format' => 'raw',
                'value' => function ($model, $key, $index) use ($form) {
                    $spare_tag_no = !empty($model->spare_tag_no) ? $model->spare_tag_no : $model->sr_no;
                    $model->sr_no = !empty($model->spare_tag_no) ? $model->sr_no : '';
                    return Html::activeHiddenInput($model, '[' . $index . ']material_stock_code', ['value' => $model->material_stock_code]) .
                            Html::activeHiddenInput($model, '[' . $index . ']spare_tag_no', ['value' => $spare_tag_no]) .
                            $form->field($model, '[' . $index . ']sr_no')->textInput(['class' => 'form-control', 'data-val' => $model->sr_no, 'value' => $model->sr_no])->label(FALSE);
                }, 'filter' => false
                    ],
                    ['attribute' => 'grep_no',
                        'format' => 'raw',
                        'value' => function ($model, $key, $index) use ($form) {
                            return $form->field($model, '[' . $index . ']grep_no')->textInput(['class' => 'form-control', 'data-val' => $model->grep_no, 'value' => $model->grep_no])->label(FALSE);
                        },
                                'filter' => false],
                            ['attribute' => 'password', 'filter' => false],
                            ['attribute' => 'remarks', 'filter' => false],
                        ];

                        $grid_option = [
                            'id' => 'old-spare-srno',
                            'attributes' => $attribute,
                            'active_column' => false,
                            'showPageSummary' => false,
                        ];

                        Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option, ['#'], false);
                        ?>

                        <div class="panel-footer" >
                            <?php
                            if (!empty($dataProvider->getModels())) {
                                echo Html::submitButton(Yii::t('app', 'UPDATE'), ['class' => 'btn btn-primary']);
                            }
                            ?>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>

                <?php
                $script = '
        $(".kv-panel-before").hide();
        $(".kv-panel-after").hide();
        $(".filters").hide();
        ';
                $this->registerJs($script, View::POS_END, '  material-stock-update');

                