<?php

use webvimark\modules\UserManagement\UserManagementModule;

/**
 * @var yii\web\View $this
 */

$this->title = UserManagementModule::t('back', 'Change own password');
$this->params['breadcrumbs'][] = $this->title;
$controler = Yii::$app->controller->action->id;
?>
<div id="login-container">
<?php if(Yii::$app->session->hasFlash('recoveryErrorMessage')){ ?>
<div class="login-msg push-top-bottom h2 text-center animation-slideDown"><i class="gi gi-circle_exclamation_mark text-danger"></i></div>
<h4 class='push-top-bottom text-center'>
<?php echo Yii::$app->session->getFlash('recoveryErrorMessage'); ?>
</h4>
<?php } 
else if(Yii::$app->session->hasFlash('recoveryMessage')) { ?> 
<div class="login-msg push-top-bottom h2 text-center animation-slideDown"><i class="gi gi-check text-success"></i></div>
    <h4 class='push-top-bottom text-center'>
<?php echo Yii::$app->session->getFlash('recoveryMessage'); ?>
</h4>

<?php } ?>
</div>
<?php if ($controler == 'change-own-password'){  echo \app\components\FormHeaderWidget::widget(['pageTitle' => 'Change Password', 'searchFlag' => 0]); }else{ echo app\components\LoginLayoutHeaderWidget::widget(['backlink'=>$backlink,'backlinktext'=>$backlinktext]); } ?>
<!--<div class="change-own-password-success">-->

	<div class="alert alert-success text-center">
		<?= UserManagementModule::t('back', 'Password has been changed') ?>
	</div>

<!--</div>-->
