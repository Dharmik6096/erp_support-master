<?php

use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\forms\PasswordRecoveryForm $model
 */
$this->title = UserManagementModule::t('front', 'Password recovery');
$this->params['breadcrumbs'][] = $this->title;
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


        <!--<div class="password-recovery">-->
        <div class="animation-fadeInQuickInv">
            <div class="form-group"><h4 class='push-top-bottom'>Don't worry! Just fill in your email and we'll help you reset your password.</h4></div>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert-alert-warning text-center">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?><?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert-alert-warning text-center">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>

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
                        $form->field($model, 'email')
                        ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                ?>


                <?=
                Html::submitButton(
                        UserManagementModule::t('front', 'Sign In'), ['class' => 'btn btn-effect-ripple btn-green col-xs-12']
                )
                ?>

                <?php ActiveForm::end(); ?>

            </div>
        </div>
        <!--</div>-->
    </div>
<?php } ?>
