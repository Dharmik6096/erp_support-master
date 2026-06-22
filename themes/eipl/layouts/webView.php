
<?php
use yii\helpers\Html;
use app\assets\LoginAsset;
LoginAsset::register($this);
?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<!--[if IE 9]>         <html class="no-js lt-ie10"> <![endif]-->
<!--[if gt IE 9]><!--> 
<html class="no-js"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <title>Everest</title>

        <meta name="description" content="AppUI is a Web App Bootstrap Admin Template created by pixelcave and published on Themeforest. This is the demo of AppUI! You need to purchase a license for legal use!">
        <meta name="author" content="pixelcave">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">

        <link rel="shortcut icon" href="img/favicon.png">
        <link rel="apple-touch-icon" href="img/icon57.png" sizes="57x57">
        <link rel="apple-touch-icon" href="img/icon72.png" sizes="72x72">
        <link rel="apple-touch-icon" href="img/icon76.png" sizes="76x76">
        <link rel="apple-touch-icon" href="img/icon114.png" sizes="114x114">
        <link rel="apple-touch-icon" href="img/icon120.png" sizes="120x120">
        <link rel="apple-touch-icon" href="img/icon144.png" sizes="144x144">
        <link rel="apple-touch-icon" href="img/icon152.png" sizes="152x152">
        <link rel="apple-touch-icon" href="img/icon180.png" sizes="180x180">
        <?= Html::csrfMetaTags() ?>
<?php $this->head() ?>
   </head>
    
   <body class="bg_fff">
        <?php $this->beginBody() ?>

        <div id="" class="row web_view">
            <?php echo $content; ?>
            <!-- <footer class="text-muted text-center animation-pullUp">
                      <small><span id="year-copy">2014</span> © <a href="http://goo.gl/RcsdAh" target="_blank">TradieCom</a></small>
             </footer>-->
        </div>
  
                 
                <!--<script src="js/pages/readyLogin.js"></script>-->
<!--                <script>$(function(){ ReadyLogin.init(); });</script>-->
      <?php $this->endBody(); ?>
      
    </body>
</html>
  <?php $this->endPage(); ?>

