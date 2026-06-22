<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
/* @var $form yii\widgets\ActiveForm */

$data = $dataProvider->getModels();
?>
<div class="modal modal-default fade" id="StatusUpdateModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Leave Status') ?></h4>
            </div>
            <div class="popup-header col-sm-12">
                <div class="popup-info">
                    <?php
                    $employee_name = Yii::$app->general->getmultiforeignkey($data[0]->userCode, ['employeeCode'], 'first_name');
                    $employee_name .= (Yii::$app->general->getmultiforeignkey($data[0]->userCode, ['employeeCode'], 'middle_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($data[0]->userCode, ['employeeCode'], 'middle_name') : '';
                    $employee_name .= (Yii::$app->general->getmultiforeignkey($data[0]->userCode, ['employeeCode'], 'last_name') != 'N/A') ? ' ' . Yii::$app->general->getmultiforeignkey($data[0]->userCode, ['employeeCode'], 'last_name') : '';
                    ?>
                    <div class="col-md-5"><b> <?= $data[0]->getAttributeLabel('leave_detail_code') ?>: </b><?= $data[0]->leave_detail_code ?></div>
                    <div class="col-md-7"><b> <?= $data[0]->getAttributeLabel('employee_code') ?>: </b><?= html::encode($employee_name) ?></div>
                    <div class="col-md-4"><b> <?= $data[0]->getAttributeLabel('leave_date') ?>: </b><?= html::encode(Yii::$app->controls->view_date($data[0]->leave_date)) ?></div>
                    <div class="col-md-4"><b> <?= $data[0]->getAttributeLabel('leave_from') ?>: </b><?= html::encode(Yii::$app->controls->view_date($data[0]->leave_from)) ?></div>
                    <div class="col-md-4"><b> <?= $data[0]->getAttributeLabel('leave_to') ?>: </b><?= html::encode(Yii::$app->controls->view_date($data[0]->leave_to)) ?></div>
                    <div class="col-sm-4"><b> <?= $data[0]->getAttributeLabel('leave_type') ?>: </b><?= html::encode(Yii::$app->general->getforeignkey($data[0]->leaveType, 'field_value')) ?></div>
                    <?php $day_type = (!empty($data[0]->day_type) || $data[0]->day_type == '0') ? Yii::$app->dropdown->getRecords('day_type')['data'][$data[0]->day_type] : $data[0]->day_type; ?>
                    <div class="col-sm-4"><b> <?= $data[0]->getAttributeLabel('day_type') ?>: </b><?= html::encode($day_type) ?></div>
                    <div class="col-sm-4"><b> <?= $data[0]->getAttributeLabel('day_count') ?>: </b><?= $data[0]->day_count ?></div>

                </div>
            </div>
            <div class="clearfix"></div>
            <div class='row pad-10'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'complaint-activity-form',
                                ],
                                'action' => Url::to(['/employee/tbl-employee-leave-detail/update-leave-status'])
                    ]);
                    ?>
                    <div class="col-sm-5 height30-select">
                        <?= Yii::$app->dropdown->generalMaster('leave_status', $model, $form, 'leave_status', '', '', false, '', 'master_code', ['Pending', 'Reviewed', 'Half Approved']); ?>
                    </div>

                    <div class="col-md-7" id='reject_reason'>
                        <?=
                        $form->field($model, 'reject_reason', ['options' => ['class' => 'col-md-12'],
                        ])->textInput(['placeholder' => $model->getAttributeLabel('reject_reason'), 'class' => 'form-control floating-label required'])->label(false);
                        ?>

                    </div>

                    <?= Html::activeHiddenInput($model, 'leave_detail_code'); ?>
                    <div class="col-sm-12">
                        <div class="col-md-12 top-bottom-15 padding-50">
                            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary', 'id' => 'status-submit']) ?>

                            <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$script = "
        $('#status-submit').on('click',function(e){
            var regx = /^[A-Za-z0-9 ]+$/;
            if($('#tblemployeeleavedetail-reject_reason').val() != '' && !regx.test($('#tblemployeeleavedetail-reject_reason').val())){
                $('.field-tblemployeeleavedetail-reject_reason').removeClass('has-success');
                $('.field-tblemployeeleavedetail-reject_reason').addClass('has-error');
                $('.field-tblemployeeleavedetail-reject_reason .help-block').text('Reason Not Allow Special Character');
                return false;
            } else {
               $('.field-tblemployeeleavedetail-reject_reason').removeClass('has-error');
                $('.field-tblemployeeleavedetail-reject_reason').addClass('has-success');
            }
        });
";

$this->registerJs($script, View::POS_END, 'update-status');
?>