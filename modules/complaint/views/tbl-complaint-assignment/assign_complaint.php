<?php

use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use webvimark\modules\UserManagement\models\User;
use kartik\date\DatePicker;

$data = $dataProvider->getModels();
$class = !empty($data[0]->getCurrentCompaintStatus()) && strtolower($data[0]->getCurrentCompaintStatus()) == 'resolved' ? 'disabled_div' : '';
?>
<div class="modal modal-default fade" id="AssignComplaintModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Assign Complaint') ?></h4>
            </div>
            <div class="popup-header col-sm-12">
                <div class="popup-info">
                    <div class="col-md-12"><b> <?= $data[0]->getAttributeLabel('complaint_code') ?>: </b><?= $data[0]->complaint_code ?></div>
                    <div class="col-md-12"><b> <?= $data[0]->getAttributeLabel('project_code') ?>: </b><?= Yii::$app->general->getforeignkey($data[0]->projectCode, 'project_name') ?></div>
                    <div class="col-md-12"><?= $data[0]->getOrganisations() ?></div>
                    <div class="col-md-6"><b> <?= $data[0]->getAttributeLabel('state_code') ?>: </b><?= Yii::$app->general->getforeignkey($data[0]->stateCode, 'state_name') ?></div>
                    <div class="col-md-6"><b> <?= $data[0]->getAttributeLabel('district_code') ?>: </b><?= Yii::$app->general->getforeignkey($data[0]->districtCode, 'district_name') ?></div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class='row pad-10 <?= $class ?>'>
                <div class="col-sm-12">
                    <?php
                    $form = ActiveForm::begin(['options' => [
                                    'class' => 'form-group popup-form',
                                    'id' => 'complaint-activity-form',
                                ],
                                'action' => Url::to(['/complaint/tbl-complaint-assignment/assign-complaint'])
                    ]);
                    ?>
                    <div class="show-error"></div>
                    <table class="table table-hover table-padding table-noborder table-vcenter hide-helpblock form-group-mb0 checkbox-ml10">
                        <thead>
                            <tr>
                                <th><?= Html::checkbox('checkall', false, ['id' => 'checkAll']) ?></th>
                                <th><?= $comp_detail_data[0]->getAttributeLabel('machine_code') ?></th>
                                <th><?= $comp_detail_data[0]->getAttributeLabel('complaint_status') ?></th>
                                <th><?= $comp_detail_data[0]->getAttributeLabel('user_name') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $class = 'odd';
                            foreach ($comp_detail_data as $disp_data) {
                                ?>
                                <tr class="head_<?= $disp_data->complaint_detail_code ?>">
                                    <?php
                                    $checked_class = !empty($disp_data->userCode) ? 'checked' : '';
                                    $disabled = !empty($disp_data->userCode) ? true : false;
                                    $reAssign = (!empty($disp_data->userCode) && Yii::$app->general->getforeignkey($disp_data->complaintStatus, 'field_value') != 'Resolved') ? '' : 'disp_none';
                                    ?>
                                    <td class="<?= $class ?>"><?= $form->field($activity_model, 'complaint_detail_code[' . $i . ']')->checkbox(['value' => $disp_data->complaint_detail_code, 'label' => false, 'class' => 'complaint_detail_codes ' . $checked_class, 'disabled' => $disabled]); ?></td>
                                    <td class="<?= $class ?>"><?= Yii::$app->general->getforeignkey($disp_data->machineType, 'field_value') ?><span class="re-assign <?= $reAssign ?>">Re-assign</span></td>
                                    <td class="<?= $class ?>"><?= Yii::$app->general->getforeignkey($disp_data->complaintStatus, 'field_value') ?></td>
                                    <td class="<?= $class ?>"><?= Yii::$app->general->getforeignkey($disp_data->userCode, 'name'); ?></td>
                                </tr>
                                <?php
                                $class = $class == 'odd' ? 'even' : 'odd';
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>

                    <?= Html::activeHiddenInput($activity_model, 'complaint_code'); ?>
                    <?php // Html::activeTextInput($activity_model, 'machine_code'); ?>
                    <div class="col-md-5">
                        <?= Yii::$app->dropdown->OrganizationUser($activity_model, $form, 'user_code', 'Select User', 'fa fa-user fa-1halfx text-muted', 'col-sm-10', false, false, false, false, $data[0]->org_master_code, true, true); ?>
                    </div>
                    <?php
//                    echo Html::activeHiddenInput($data[0], 'project_code');
//                    Yii::$app->dropdown->projectUser($activity_model, $form, 'tblcomplaint-project_code', 'user_code', false, false, 'col-sm-5', '');
                    ?>
                    <?php
                    $minDate = true;
                    // if(in_array("Change_Complaint_Datetime", Yii::$app->session['__userRoles'])){
                    //     $minDate = false;
                    // }
                    ?>
                    <div class="col-md-5">
                        <?= Yii::$app->controls->date($activity_model, $form, 'status_datetime', 'form-control-wrapper form-group col-md-4', false, $minDate, false, true, false, false, $activity_model->getAttributeLabel('status_datetime'), '', $data[0]->complaint_datetime); ?>
                    </div>


                    <?= Yii::$app->controls->maskInput($activity_model, $form, 'time', 'col-sm-2', '99:99', $activity_model->getAttributeLabel('time'), false); ?>

                    <div class="col-sm-12">
                        <?= $form->field($activity_model, 'remarks')->textInput() ?>
                    </div>

                    <div class="col-sm-12">
                        <div class="col-md-12 top-bottom-15 padding-50">
                            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary', 'id' => 'assign-complaints']) ?>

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
    $('.checked').prop('checked', true);
    $('#checkAll').click(function (event) {
        if($(this).is(':checked')){
            $('.complaint_detail_codes').not('.checked').prop('checked', true);
        }else{
            $('.complaint_detail_codes').not('.checked').prop('checked', false);
        }
    });
    
    $(document).on('click', '.re-assign', function () {
        var tr_class = $(this).parent().parent().attr('class');
        $('.'+tr_class+' input').prop('disabled', false);
//        $(this).addClass('disp_none');
        $(this).html('Cancel');
        $(this).addClass('assign');
        $(this).removeClass('re-assign');
    });
    
    $(document).on('click', '.assign', function () {
        var tr_class = $(this).parent().parent().attr('class');
        $('.'+tr_class+' input').prop('disabled', true);
//        $(this).addClass('disp_none');
        $(this).html('Re-assign');
        $(this).addClass('re-assign');
        $(this).removeClass('assign');
    });
     $('#assign-complaints').click(function(e) {
        e.preventDefault();
        var len = $('input.complaint_detail_codes:checked').not(':disabled').length
          if(len == 0){
           $('.show-error').addClass('help-block');
           $('.show-error.help-block').text('Select Atleast One Machine.');
                return false;
            } else {
            $('.show-error.help-block').text('');
            $('#complaint-activity-form').submit();
            }
        });
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-assignment');
?>