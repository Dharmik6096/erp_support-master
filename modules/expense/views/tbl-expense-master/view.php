<?php

use kartik\detail\DetailView;
use yii\helpers\Url;
use yii\helpers\Html;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\installation\models\TblInstallation */

$this->title = Yii::t('app', 'Expense');
$this->params['backUrl'] = Url::to(['/expense/tbl-expense-master/index']);
?>
<div class="tbl-employee-master-index">

    <?php if (Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value') == 'Pending') { ?>
        <?php
        $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'expense status', 'data-expense_master_code' => $model->expense_master_code, 'class' => 'expense-approve ap btn btn-fab btn-raised btn-danger add myButton'];
        ?>
        <?= GhostHtml::a_alert('<i class="glyphicon glyphicon-check"></i>', ['/expense/tbl-expense-master/expense_approve', 'id' => $model->expense_master_code], $options); ?>
    <?php };  ?>
    </div>

    <div class="tbl-employee-master-view">

        <div class="block shadow-z-1 paddingview">

            <div class="block-title">
                <h1> <?= $model->getAttributeLabel('expense_master_code') ?> : <?= Html::encode($model->expense_master_code) ?></h1>

            </div>
            <?=
            DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-vcenter user-view'],
                'attributes' => [
                    [
                        'columns' => [
                            ['attribute' => 'user_code',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('user_code') . '"><i class=" gi gi-user fa-1halfx  text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->userCode, 'name') . '</div>',
                                'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                            ['attribute' => 'status',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('status') . '"><i class=" fa fa-info-circle fa-1halfx  text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('status') . '</span><br/>' . Yii::$app->general->getforeignkey($model->leaveStatus, 'field_value') . '</div>',
                                'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                        ]
                    ],
                    [
                        'columns' => [
                            ['attribute' => 'remarks',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('remarks') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('remarks') . '</span><br/>' . $model->remarks . '</div>',
                                'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                            ['attribute' => 'narration',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('narration') . '"><i class="gi gi-file fa-1halfx text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('narration') . '</span><br/>' . $model->narration . '</div>',
                                'valueColOptions' => ['style' => 'width:40%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                        ]
                    ],
                    [
                        'columns' => [
                            ['attribute' => 'from_date',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('from_date') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('from_date') . '</span><br/>' . Yii::$app->controls->view_date($model->from_date) . '</div>',
                                'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                            ['attribute' => 'to_date',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('to_date') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('to_date') . '</span><br/>' . Yii::$app->controls->view_date($model->to_date) . '</div>',
                                'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                            ['attribute' => 'expense_datetime',
                                'format' => 'raw',
                                'label' => '<span title="' . $model->getAttributeLabel('expense_datetime') . '"><i class="gi gi-calendar fa-1halfx text-muted"></i> </span>',
                                'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('expense_datetime') . '</span><br/>' . Yii::$app->controls->view_date($model->expense_datetime) . '</div>',
                                'valueColOptions' => ['style' => 'width:30%'], 'labelColOptions' => ['style' => 'width:1%']
                            ],
                        ]
                    ],
                ],
            ])
            ?>
        </div>
    </div>

    <?=
    $this->render('@app/modules/expense/views/tbl-expense-detail/expense_detail', [
        'ddataProvider' => $ddataProvider,
        'dsearchModel' => $dsearchModel,
    ])
    ?>
    <?=
    $this->render('@app/modules/expense/views/tbl-expense-for/expense_for', [
        'fdataProvider' => $fdataProvider,
        'fsearchModel' => $fsearchModel,
    ])
    ?>
    <div id="ExpenseApprove"></div>
    <?php
    $script = " $(document).ready(function(){
        $(document).on('click','.expense-approve',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var expense_master_code= $(this).attr('data-expense_master_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/expense/tbl-expense-master/expense-approve']) . "',
                data:{'expense_master_code':expense_master_code},
                success: function(data) {     
                    $('#ExpenseApprove').html(data);
                    $('#ExpenseApproveModal').modal('toggle');    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
    });";
    $this->registerJs($script, View::POS_END, 'expense-approve');
    ?>