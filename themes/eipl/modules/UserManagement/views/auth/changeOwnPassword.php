<?php

use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\forms\ChangeOwnPasswordForm $model
 */
//$this->title = Html::a('<i class="fa fa-chevron-left" >Back to login</i>', ['login']) ;
//$this->params['breadcrumbs'][] = $this->title;
?>
<?php
$controler = Yii::$app->controller->action->id;
//echo $controler;

if ($controler == 'change-own-password') {
    echo \app\components\FormHeaderWidget::widget(['pageTitle' => 'Change Password', 'searchFlag' => 0]);
    ?>

    <div class="change-own-password">
        <div id="accordion" class="panel-group">
            <div class="panel">
                <div class="panel-collapse collapse in" id="collapseOne" style="">
                    <!--<div class="panel panel-default">-->
                    <div class="panel-body">
                        <!--<div class="row">-->  
                        <div class="col-md-12">

                            <?php if (Yii::$app->session->hasFlash('success')): ?>
                                <div class="alert alert-success text-center">
                                    <?= Yii::$app->session->getFlash('success') ?>
                                </div>
                            <?php endif; ?>

                            <div class="user-form form-group col-xs-12">

                                <?php
                                $form = ActiveForm::begin([
                                            'errorCssClass' => 'error',
                                            'fieldConfig' => [
                                                'errorOptions' => ['class' => 'help-block animation-pullUp']
                                            ],
                                            'id' => 'user',
                                            //  'layout' => 'horizontal',
                                            'validateOnBlur' => false,
                                ]);
                                ?>
                                <div class="form clearfix">
                                    <?php if ($model->scenario != 'restoreViaEmail'): ?>
                                        <?=
                                        $form->field($model, 'current_password', [
                                            'template' => '<div class="detail-icon"><i class="gi gi-keys fa-2x text-muted"></i></div>{input}{error}{hint}'
                                        ])->passwordInput(['placeholder' => $model->getAttributeLabel('current_password'), 'maxlength' => 255, 'autocomplete' => 'off'])
                                        ?>

                                    <?php endif; ?>

                                    <?=
                                    $form->field($model, 'password', [
                                        'template' => '<div class="detail-icon"><i class="gi gi-keys fa-2x text-muted"></i></div>{input}{error}{hint}'
                                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('password'), 'maxlength' => 255, 'autocomplete' => 'off'])
                                    ?>
                                    <small class="padding-50">
                                        <em>
                                            Password must contain at least one lower case letter, one upper case letter and one digit.It should contain at-least 8 characters..
                                        </em>
                                    </small>

                                    <?=
                                    $form->field($model, 'repeat_password', [
                                        'template' => '<div class="detail-icon"><i class="gi gi-keys fa-2x text-muted"></i></div>{input}{error}{hint}'
                                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('repeat_password'), 'maxlength' => 255, 'autocomplete' => 'off'])
                                    ?>


                                    <div class="form-group">
                                        <div class="col-md-12 top-bottom-15 padding-50">
                                            <?= Html::a('<span class="btn btn-effect-ripple btn-raised btn-danger" >Cancel</span>', Url::to(['/property-manager/user-profile/']), ['index'], ['class' => 'btn btn-primary']) ?>

                                            <?=
                                            Html::submitButton(
                                                    UserManagementModule::t('back', 'Save'), ['class' => 'btn btn-primary']
                                            )
                                            ?>

                                        </div>
                                    </div>

                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                        </div>
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
}
else {
    echo app\components\LoginLayoutHeaderWidget::widget(['backlink' => $backlink, 'backlinktext' => $backlinktext]);
    ?>
    <div id="login-container">
        <?php if (Yii::$app->session->hasFlash('recoveryErrorMessage')) { ?>
            <div class="login-msg push-top-bottom h2 text-center animation-slideDown"><i class="gi gi-circle_exclamation_mark text-danger"></i></div>
            <h4 class='push-top-bottom text-center'>
                <?php echo Yii::$app->session->getFlash('recoveryErrorMessage'); ?>
            </h4>
        <?php } else if (Yii::$app->session->hasFlash('recoveryMessage')) {
            ?> 
            <div class="login-msg push-top-bottom h2 text-center animation-slideDown"><i class="gi gi-check text-success"></i></div>
            <h4 class='push-top-bottom text-center'>
                <?php echo Yii::$app->session->getFlash('recoveryMessage'); ?>
            </h4>

        <?php } else { ?>

            <div class="animation-fadeInQuickInv">
                <h4 class='push-top-bottom'>Don't worry! Just fill in your current password and we'll help you change your Password.</h4>

                <div class="form-horizontal">


                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'login-form',
                                'options' => ['autocomplete' => 'off'],
                                'validateOnBlur' => false,
                                'fieldConfig' => [
                                    'template' => "{beginWrapper}{label}{input}\n{endWrapper}<div class='col-xs-12'>{error}</div>",
                                    'wrapperOptions' => ['class' => 'col-xs-12']
                                ],
                            ])
                    ?>
                  
                    <?=
                            $form->field($model, 'password')
                            ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                    ?>
<small>
                            <em>
                              Password must contain at least one lower case letter, one upper case letter and one digit. It should contain at-least 8 characters.
                            </em>
                    </small>

                    

                    <?=
                            $form->field($model, 'repeat_password')
                            ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                    ?>




                    <?=
                    Html::submitButton(
                            UserManagementModule::t('front', 'Save'), ['class' => 'btn btn-effect-ripple btn-sm btn-green shadow-z-1 col-xs-12']
                    )
                    ?>


        <?php ActiveForm::end() ?>

                </div>
            </div>
    <?php } ?>
    </div>
<?php }
?>
