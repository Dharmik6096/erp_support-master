<?php

use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use webvimark\modules\UserManagement\models\User;
?>
<div class="modal modal-default fade" id="AssignComplaint" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Assign Complaint') ?></h4>
            </div>
            <div class='row pad-10'>
                <?php
                $form = ActiveForm::begin(['options' => [
                                'class' => 'form-group popup-form',
                                'id' => 'complaint-activity-form',
                            ],
                            'action' => Url::to(['/complaint/tbl-complaint-assignment/assign-complaint'])
                ]);
                ?>
                <?= Html::activeHiddenInput($activity_model, 'complaint_code'); ?>
                <?= Html::activeHiddenInput($activity_model, 'machine_code'); ?>
                <?php
                $model = new User();
                $users = $model->getUsers();
                ?>
                <div class="col-sm-12">
                    <?= $form->field($activity_model, 'user_code')->dropDownList($users, ['prompt' => Yii::t('app', 'Select User')]) ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($activity_model, 'complaint_remarks')->textInput() ?>
                </div>
                <div class="col-sm-12">
                    <div class="col-md-12 top-bottom-15 padding-50">
                        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary']) ?>

                        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$script = "
    $(document).on('click','.applicability-modal',function(e){  
        var complaint_code = $(this).data('complaint_code');
        var machine_code = $(this).data('machine_code');
        $('#AssignComplaint').modal('toggle');
        $('#tblcomplaintactivity-complaint_code').val(complaint_code); 
        $('#tblcomplaintactivity-machine_code').val(machine_code); 
    });                
";
Yii::$app->view->registerJs($script, View::POS_END, 'complaint-assignment');
?>