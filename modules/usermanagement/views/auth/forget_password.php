<?php

use app\modules\usermanagement\components\GhostHtml;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\web\View;

$readOnly = $sentOtp;
?>

<div id="login-container">
    <h1 class="h2 text-light text-center push-top-bottom animation-slideDown">
        <?php $image_path = Yii::$app->request->baseUrl . '/themes/eipl/assets/img/'; ?>
        <div><img src="<?= $image_path ?>everest_logo.png" class="img-responsive"></div>
    </h1>
    <div class="animation-fadeInQuickInv">
        <div class="form-horizontal">
            <?php
            $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['autocomplete' => 'off'],
                        'validateOnBlur' => true,
                        //'enableAjaxValidation' => TRUE,
                        'fieldConfig' => [
                            'template' => "<div class = 'text-center'><div class='col-xs-12'>{error}</div></div>{beginWrapper}{label}{input}\n{endWrapper}",
                            'wrapperOptions' => ['class' => 'col-xs-12']
                        ],
                    ])
            ?>
            <?php
            if (!$sentOtp) {
                $button = 'User Info';
                ?>
                <div class="col-sm-12 padding-left-0 padding-right-0">
                    <?=
                            $form->field($model, 'username', [
                                'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{endWrapper}'
                            ])
                            ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                    ?>

                    <?=
                            $form->field($model, 'mobile_no', [
                                'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{error}{endWrapper}'
                            ])
                            ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                    ?>
                </div>
            <?php
            } else {
                $button = 'Reset Password';
                ?>
                <?= Html::activeHiddenInput($model, 'username'); ?>
                <?= Html::activeHiddenInput($model, 'mobile_no'); ?>
                <?=
                        $form->field($model, 'otp_code', [
                            'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{error}{endWrapper}'
                        ])
                        ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
                ?>
            <?=
                    $form->field($model, 'password', [
                        'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{error}{endWrapper}'
                    ])
                    ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>
            <?=
                    $form->field($model, 'repeat_password', [
                        'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{error}{endWrapper}'
                    ])
                    ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>
            <?php } ?>


            <?=
            Html::submitButton(
                    Yii::t('app', 'User Info'), ['class' => 'btn btn-effect-ripple btn-sm btn-primary shadow-z-1 col-xs-12', 'disabled' => true]
            )
            ?>
            <div class="push-bit-top col-xs-12">

                <?php echo Html::a('Login', ['login'], ['title' => 'Click to reset your password']); ?>
            </div>

            <div class="push-bit-top col-xs-12">

<?php // echo Html::a('Forgot Password?', '#', ['title' => 'Click to reset your password']);   ?>
            </div>


<?php ActiveForm::end() ?>

        </div>
    </div>
</div>