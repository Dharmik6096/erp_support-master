<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="modal modal-default fade" id="ExpenseApproveModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Expense Detail') ?></h4>
            </div>

            <div class='row pad-10'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'expense-approve-form',
                                ],
                                'action' => Url::to(['/expense/tbl-expense-master/expense-approve'])
                    ]);
                    ?>
                    <div class="col-sm-5">
                        <b><?= Yii::t('app', 'Expense Amount') ?> : </b> <?php echo!empty($expense_detail) ? $expense_detail[0]->amount : 0 ?>
                    </div>
                    <div class="col-sm-7">
                        <b><?= Yii::t('app', 'Approved Amount') ?> : </b> <?php echo!empty($expense_detail) ? $expense_detail[0]->approved_amount : 0 ?>

                    </div>
                    <div class="col-sm-5 height30-select">
                        <?= Yii::$app->dropdown->generalMaster('leave_status', $model, $form, 'status', '', '', false, '', 'master_code', ['Pending', 'Half Approved'])->label('My superb label'); ?>
                    </div>

                    <div class="col-md-7">
                        <?=
                        $form->field($model, 'remarks', ['options' => ['class' => 'col-md-12'],
                        ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])->label(false);
                        ?>

                    </div>
                    <?= Html::activeHiddenInput($model, 'expense_master_code'); ?>

                    <div class="col-sm-12">
                        <div class="col-md-12 top-bottom-15 padding-50">
                            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary']) ?>

                            <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
</div>

