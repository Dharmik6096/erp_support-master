<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
?>
<div class="modal modal-default fade" id="ComplaintCloseModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Complaint Closed / Re-Open') ?></h4>
            </div>

            <div class='row pad-10'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'complaint-status-form',
                                ],
                                'action' => Url::to(['/complaint/tbl-complaint/complaint-close'])
                    ]);
                    ?>
                    <?=
                    $form->field($model, 'final_status_remarks', ['options' => ['class' => 'col-md-7'],
                    ])->textInput(['placeholder' => $model->getAttributeLabel('final_status_remarks'), 'class' => 'form-control floating-label required'])->label(false);
                    ?>
                    <?= Html::activeHiddenInput($model, 'complaint_code'); ?>

                    <div class="col-sm-12">
                        <div class="col-md-12 top-bottom-15 padding-50">
                            <?= Html::submitButton('Close', ['class' => 'btn btn-primary', 'name' => 'action', 'value' => 'close']) ?>
                            <?= Html::submitButton('Re-Open', ['class' => 'btn btn-primary', 'name' => 'action', 'value' => 'reopen']) ?>
                            <?= Yii::$app->controls->cancel($model, Url::previous()); ?>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
</div>

