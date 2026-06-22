<?php

use app\modules\usermanagement\components\GhostHtml;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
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
                        'validateOnBlur' => false,
                        //'enableAjaxValidation' => TRUE,
                        'fieldConfig' => [
                            'template' => "<div class = 'text-center'><div class='col-xs-12'>{error}</div></div>{beginWrapper}{label}{input}\n{endWrapper}",
                            'wrapperOptions' => ['class' => 'col-xs-12']
                        ],
                    ])
            ?>


            <?=
                    $form->field($model, 'username', [
                        'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{endWrapper}'
                    ])
                    ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>

            <?=
                    $form->field($model, 'password', [
                        'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{endWrapper}'
                    ])
                    ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>

            <?= Html::hiddenInput('timezone', '', ['id' => 'timezone']) ?>

            <?=
            $form->field($model, 'rememberMe', [
                'template' => "{beginWrapper}\n{beginLabel}\n{input}\n<span></span>{endLabel}\tRemember Me?\n{error}\n{endWrapper}"
            ])->checkbox(['value' => true], false)->label('Remember Me', ['class' => 'csscheckbox csscheckbox-primary'])
            ?>

            <?=
            Html::button(
                    Yii::t('app', 'Sign In'), ['class' => 'btn btn-effect-ripple btn-sm btn-primary shadow-z-1 col-xs-12 login', 'disabled' => true]
            )
            ?>

            <div class="push-bit-top col-xs-12">

                <?php echo Html::a('Forgot Password?', ['forget-password'], ['title' => 'Click to reset your password']); ?>
            </div>


            <?php ActiveForm::end() ?>

        </div>
    </div>
</div>
<?php
$script = "$(window).load(function(){
                    var timezone = jstz.determine();
                    //alert(timezone.name());
                    $('#timezone').val(timezone.name());
                    $('button').prop('disabled', false);
                    //var tz =$('#timezone').val();
                    //alert(tz);
                });";
$script .= "$('.login').on('click',function(){     
       var username=$('#loginform-username').val();
       var password=$('#loginform-password').val(); 
        if(username!='' && password!=''){
           username = Base64UrlEncodeLogin(window.btoa(username));
           password = Base64UrlEncodeLogin(window.btoa(password));
           $('#loginform-username').val(username);
           $('#loginform-password').val(password);
        } 
        $('#login-form').submit();        
    });
    function Base64UrlEncodeLogin(s)
        {
            s = s.split('=')[0]; // Remove any trailing '='s
            s = s.replace('+', '-'); // 62nd char of encoding
            s = s.replace('/', '_'); // 63rd char of encoding
            return s;
        } 
";

$this->registerJs($script, View::POS_END, 'login-js');
?>
