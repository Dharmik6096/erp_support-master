<?php

/**
 * @var $this yii\web\View
 * @var $model webvimark\modules\UserManagement\models\forms\LoginForm
 */
use app\modules\usermanagement\components\GhostHtml;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
?>
<?php
echo app\components\LoginLayoutHeaderWidget::widget();
?>
<div id="login-container">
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


            <?php //echo $form->error(); ?>
            <?=
                    $form->field($model, 'username'/* ,[
                              'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{endWrapper}'
                              ] */)
                    ->textInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>

            <?=
                    $form->field($model, 'password', [
                        'template' => '<div class = "text-center"></div>{beginWrapper}{label}{input}{endWrapper}'
                    ])
                    ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>

            <!--            <div id="hidden_div" style="display: none;">
            <?=
                    $form->field($model, 'password')
                    ->passwordInput(['placeholder' => '', 'autocomplete' => 'off'])->label(null, ['class' => 'floating-label'])
            ?>
                        </div>
            -->
            <?= Html::hiddenInput('timezone', '', ['id' => 'timezone']) ?>

            <?=
            $form->field($model, 'rememberMe', [
                'template' => "{beginWrapper}\n{beginLabel}\n{input}\n<span></span>{endLabel}\tRemember Me?\n{error}\n{endWrapper}"
            ])->checkbox(['value' => true], false)->label('Remember Me', ['class' => 'csscheckbox csscheckbox-primary'])
            ?>

            <?=
            Html::submitButton(
                    UserManagementModule::t('front', 'Sign In'), ['class' => 'btn btn-effect-ripple btn-sm btn-green shadow-z-1 col-xs-12', 'disabled' => true]
            )
            ?>

            <div class="push-bit-top col-xs-12">

                <?php echo Html::a('Forgot Password?', ['/user-management/auth/password-recovery'], ['title' => 'Click to reset your password']); ?>
  <!--<a href="<?php echo Yii::$app->basePath; ?>/user-management/auth/password-recovery" class="" title="Click to reset your password"> Forgot Password?</a>-->
            </div>
            <div class="row registration-block">
                <div class="col-sm-6">
                    <?=
                    GhostHtml::a(
                            UserManagementModule::t('front', "Registration"), ['/user-management/auth/registration']
                    )
                    ?>
                </div>
                <div class="col-sm-6 text-right">
                    <?=
                    GhostHtml::a(
                            UserManagementModule::t('front', "Forgot password ?"), ['/user-management/auth/password-recovery']
                    )
                    ?>
                </div>
            </div>

            <?php ActiveForm::end() ?>

        </div>
    </div>
</div>
<!--<script src="web/js/jquery-1.12.3.min.js"></script>-->

<?php
$script = "$(window).load(function(){
                    var timezone = jstz.determine();
                    //alert(timezone.name());
                    $('#timezone').val(timezone.name());
                    $('button').prop('disabled', false);
                    //var tz =$('#timezone').val();
                    //alert(tz);
                });";

$this->registerJs($script, View::POS_END, 'login-js');
?>

<script>
//$(window).load(function(){
//                    var timezone = jstz.determine();
//                    //alert(timezone.name());
//                    $('#timezone').val(timezone.name());
//                    $('button').prop('disabled', false);
//                    //var tz =$('#timezone').val();
//                    //alert(tz);
//                });
</script>

<!--<script>
    function getData() {
        var pwd = document.getElementById("loginform-password").value = "";
        //   alert(pwd);
        var username = document.getElementById("loginform-username").value = "";
        //|| (pwd != '' && username == '')
        if ((pwd == '' && username != '') ) {
            document.getElementById('hidden_div').style.display = "block";
        }
        else{
            alert('cd');
           document.getElementById('hidden_div').style.display = "none";
        }
//        else{
//            alert('hi');
//        }
    }
</script>-->
