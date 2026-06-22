<?php

use app\modules\complaint\models\TblComplaintTransaction;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="modal modal-default fade" id="ComplaintStatusModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Complaint Approval') ?></h4>
            </div>

            <div class='row pad-10'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'complaint-status-form',
                                ],
                                'action' => Url::to(['/complaint/tbl-complaint/complaint-status'])
                    ]);
                    ?>
                    <?php
                        $tbl_complaint_transaction = new TblComplaintTransaction();
                        $data = $tbl_complaint_transaction->getTransactions($model->complaint_code);
                    ?>
                    <div class="col-sm-5 height30-select">
                        <?= Yii::$app->dropdown->generalMaster('trip_status', $model, $form, 'approval_status', '', '', false, '', 'master_code', ['Created', 'Closed'],false,[],[],'',false,'',false,'','',true,false,'',$data); ?>
                    </div>
                    <?=
                    $form->field($model, 'approval_remarks', ['options' => ['class' => 'col-md-7'],
                    ])->textInput(['placeholder' => $model->getAttributeLabel('approval_remarks'), 'class' => 'form-control floating-label required'])->label(false);
                    ?>
                    <?= Html::activeHiddenInput($model, 'complaint_code'); ?>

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

