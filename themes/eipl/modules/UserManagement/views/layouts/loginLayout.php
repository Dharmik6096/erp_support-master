<?php
use app\assets\AppAsset;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\bootstrap\BootstrapAsset;
use yii\helpers\Html;
use app\assets\LoginAsset;
LoginAsset::register($this);
/* @var $this \yii\web\View */
/* @var $content string */

$this->title = UserManagementModule::t('front', 'Property Management');
BootstrapAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
	<meta charset="<?= Yii::$app->charset ?>"/>
	<meta name="robots" content="noindex, nofollow">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?= Html::csrfMetaTags() ?>
	<title><?= Html::encode($this->title) ?></title>
	<?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<!--<header class="navbar navbar-inverse navbar-fixed-top">
            <ul class="nav navbar-nav-custom">
                 Header Link 
                
                    <li class="animation-fadeInQuick push-left">
                      <?php if(isset($backlink) && !empty($backlink)){ ?>
                    <li class="animation-fadeInQuick push-left">
                       <a href="<?php echo '/'.$backlink ?>"><strong><?php echo $backlinktext; ?>                                        WELCOME TO DEMO COMPANY
                           </strong><div class="ripple-wrapper"></div></a>
                    </li>
                     END Header Link 
                <?php } ?>
                    </li>
                     END Header Link 
            </ul>
        </header>-->
<?= $content ?>

<?php $this->endBody() ?>
<script>
     $(document).ready(function() {
           // $( ".csscheckbox #loginform-rememberme" ).after( "<span></span>" );
               // $.material.init(); 
               if($("form .error").length !== 0){
                  $("form input.error:first").focus();
                  $("form input.error:first").parent('.form-group').addClass('is-active is-completed');  
                }
                else
                {
                   $(":input:first").focus();
                }
                
                $('.form-control').each(function() {
                   if($(this).val()!="") {
                       $(this).parent().addClass("is-active is-completed");
                   }      
                });

                $(".form-control").on('focus',function(){
                 $(this).parent().addClass("is-active is-completed");
                });

                $(".form-control").focusout(function(){
                  if($(this).val() === "")
                    $(this).parent().removeClass("is-completed");
                  $(this).parent().removeClass("is-active");
                }); 
                });
</script>
</body>
</html>
<?php $this->endPage() ?>
