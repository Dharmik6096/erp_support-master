<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="modal modal-default fade" id="TripApproveModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Trip Request') ?></h4>
            </div>

            <div class='row pad-10'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'expense-approve-form',
                                ],
                                'action' => Url::to(['/trip/default/approve-trip', 'trip_code' => $model->trip_code, 'user_code' => $user_code])
                    ]);
                    ?>
                    <!--                    <div class="col-sm-5">
                                            <b>Expense Amount : </b> <?php // echo!empty($expense_detail) ? $expense_detail[0]->amount : 0  ?>
                                        </div>
                                        <div class="col-sm-7">
                                            <b>Approved Amount : </b> <?php // echo!empty($expense_detail) ? $expense_detail[0]->approved_amount : 0  ?>
                    
                                        </div>-->
                    <div class="col-md-4 col-xs-4 col-lg-4 col-sm-4 height30-select">
                        <?php
                        $array = Yii::$app->general->getGeneralMasterName($model->status) == 'Created' ? ['Created', 'Closed'] : ['Created', 'Approved', 'Rejected'];
                        ?>
                        <?= Yii::$app->dropdown->generalMaster('trip_status', $model, $form, 'status', '', '', false, '', 'master_code', $array)->label(); ?>
                    </div>

                    <div class="col-md-8 col-xs-8 col-lg-8 col-sm-8">
                        <?=
                        $form->field($model, 'status_remarks', ['options' => ['class' => 'col-md-12'],
                        ])->textInput(['placeholder' => $model->getAttributeLabel('status_remarks'), 'class' => 'form-control floating-label required'])->label(false);
                        ?>

                    </div>
                    <?= Html::activeHiddenInput($model, 'trip_code'); ?>
                    <div class="clearfix"></div>
                    <div class="col-sm-12">
                        <div class="col-md-12 top-bottom-15 padding-left-0 padding-50">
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

