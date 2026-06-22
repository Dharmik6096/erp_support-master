<?php

use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\forms\ChangeOwnPasswordForm $model
 */
$this->title = UserManagementModule::t('back', 'Change Password');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="change-own-password">

    <div class="panel panel-default">
        <div class="panel-body">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success text-center">
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>

            <div class="user-form">
                <div class="col-md-12">

                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'user',
                                'layout' => 'horizontal',
                                'validateOnBlur' => false,
                    ]);
                    ?>

                    <?php if ($model->scenario != 'restoreViaEmail'): ?>
                        <?=
                        $form->field($model, 'current_password', ['options' => ['class' => 'col-md-3'],
                            'template' => '<div class="detail-icon "><i class="fa fa-eye-slash fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                        ])->passwordInput(['placeholder' => $model->getAttributeLabel('current_password'), 'class' => 'form-control floating-label required'])
                        ?>
                        <?php // $form->field($model, 'current_password')->passwordInput(['maxlength' => 255, 'autocomplete' => 'off']) ?>

                    <?php endif; ?>

                    <?=
                    $form->field($model, 'password', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="fa fa-eye-slash fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('password'), 'class' => 'form-control floating-label required'])
                    ?>

                    <?=
                    $form->field($model, 'repeat_password', ['options' => ['class' => 'col-md-3'],
                        'template' => '<div class="detail-icon "><i class="fa fa-eye-slash fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('repeat_password'), 'class' => 'form-control floating-label required'])
                    ?>
                    <?php // $form->field($model, 'password')->passwordInput(['maxlength' => 255, 'autocomplete' => 'off']) ?>

                    <?php // $form->field($model, 'repeat_password')->passwordInput(['maxlength' => 255, 'autocomplete' => 'off']) ?>


                    <div class="form-group">
                        <div class="col-md-12 top-bottom-15">
                            <?= Html::submitButton(Yii::t('app', 'update'), ['class' => 'btn btn-primary', 'id' => 'change_pass']) ?>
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
            $('#change_pass').on('click',function(e){
                    var cur_password = $('#changeownpasswordform-current_password').val();
                    var password = $('#changeownpasswordform-password').val();
                    var repeat_password = $('#changeownpasswordform-repeat_password').val();
                 
                    if(cur_password != '' && password != '' && repeat_password != '') { 
                        
                    e.preventDefault();
                    e.stopPropagation();
                    bootbox.confirm({
                        message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-question-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">Are you sure you want to change password? <br/> You will be logged out after suceessfully password change.</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'Cancel',
                                            className: 'btn btn-default btn-raised'
                              },
                            'confirm': {
                                            label: 'Ok',
                                            className: 'btn btn-default btn-raised'
                             }
                        },
                        callback: function(result) {
                            if(result)
                            {
                               $('#user').submit();
                            }
                           
                        }
                    });
                    }
                });";
$this->registerJs($script, View::POS_END, 'change_pass');
?>