<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use webvimark\modules\UserManagement\components\GhostMenu;
use yii\web\View;
use yii\helpers\Url;

AppAsset::register($this);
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
        <!--<link  type="text/javascript" href="<?php //echo Yii::$app->request->getActualBaseUrl() . 'web/js/jquery.min.js'                 ?>" />-->
        <?php ?>
        <?php
        $this->head();
        $script = "var delay=350;";
        Yii::$app->view->registerJs($script, View::POS_END, 'time-loader');
        ?>
    </head>
    <?php
    if (Yii::$app->session->hasFlash('success')) {
        // var_dump(Yii::$app->session->hasFlash('success'));exit;
        $msg = Yii::$app->session->getFlash('success');
        if (isset($msg['type'])) {
            $type = isset($msg['type']) ? $msg['type'] : 'success';
            $field = isset($msg['field']) ? $msg['field'] : '';
            $hiddenfield = isset($msg['hidden_field']) ? $msg['hidden_field'] : '';
            $alertType = $type == 'success' ? 'successbar' : 'errorbar';
            Yii::$app->display->show($msg['message'], $alertType, $type, $field, $hiddenfield);
        }
    }
    ?>
    <body>
        <?php $this->beginBody() ?>
        <div id="pageloader">
            <div id="loadercontent"></div>
        </div>
        <div class="" id="page-wrapper">
            <!-- Preloader -->
            <!-- Preloader functionality (initialized in js/app.js) - pageLoading() -->
            <!-- Used only if page preloader enabled from inc/config (PHP version) or the class 'page-loading' is added in #page-wrapper element (HTML version) -->
            <div class="preloader">
                <div class="inner">
                    <!-- Animation spinner for all modern browsers -->
                    <div class="preloader-spinner themed-background hidden-lt-ie10"></div>

                    <!-- Text for IE9 -->
                    <h3 class="text-primary visible-lt-ie10"><strong>Loading..</strong></h3>
                </div>
            </div>
            <!-- END Preloader -->
            <div class="header-fixed-top sidebar-visible-lg-full" id="page-container">
                <!-- Alternative Sidebar -->
                <div aria-hidden="true" tabindex="-1" id="sidebar-alt">
                    <!-- Toggle Alternative Sidebar Button (visible only in static layout) -->
                    <a onclick="App.sidebar('toggle-sidebar-alt');" id="sidebar-alt-close" href="javascript:void(0)"><i class="fa fa-times"></i></a>

                    <!-- Wrapper for scrolling functionality -->
                    <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 369px;"><div id="sidebar-scroll-alt" style="overflow: hidden; width: auto; height: 369px;">
                            <!-- Sidebar Content -->
                            <div class="sidebar-content">
                                <!-- Profile -->
                                <div class="sidebar-section">
                                    <h2 class="text-light">Free Slot <small>(Today)</small></h2>


                                </div>
                                <!-- END Profile -->


                            </div>
                            <!-- END Sidebar Content -->
                        </div><div class="slimScrollBar" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; right: 1px; height: 623px;"></div><div class="slimScrollRail" style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 1; z-index: 90; right: 1px;"></div></div>
                    <!-- END Wrapper for scrolling functionality -->
                </div>
                <!-- END Alternative Sidebar -->                
                <!-- Main Sidebar -->
                <div id="sidebar">
                    <!-- Sidebar Brand -->
                    <div class="themed-background" id="sidebar-brand">
                        <?php $image_path = Yii::$app->request->baseUrl . '/themes/eipl/assets/img/'; ?>
                        <a class="sidebar-title" href="<?= Url::to(['/site/index']); ?>">
                            <div class=" clearfix "><img src="<?= $image_path ?>everest_logo.png" class="main_logo"><img src="<?= $image_path ?>everest_logo_mini.png" class="main_logo_mini"></div><span class="sidebar-nav-mini-hide"></span>
                        </a>

                        <div class="padding-5-10 text-light"><?php if (!empty(Yii::$app->user->identity->username)) { ?>
                                <i class="gi gi-user sidebar-nav-icon pr10 pl5" title='<?= Yii::$app->user->identity->username; ?>'></i><span class="sidebar-nav-mini-hide"><?= Yii::$app->user->identity->username; ?></span>
                            <?php }
                            ?></div>
                    </div>


                    <!-- END Sidebar Brand -->

                    <!-- Wrapper for scrolling functionality -->
                    <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 253px;"><div id="sidebar-scroll" style="overflow: hidden; width: auto; height: 253px;">
                            <!-- Sidebar Content -->
                            <div class="sidebar-content">

                                <?php require_once('templates/navigation.php'); ?>

                            </div>
                            <!-- END Sidebar Content -->
                        </div><div class="slimScrollBar" style="background: rgb(102, 102, 102) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; right: 1px; height: 104.933px;"></div><div class="slimScrollRail" style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 1; z-index: 90; right: 1px;"></div></div>
                    <!-- END Wrapper for scrolling functionality -->

                    <!-- Sidebar Extra Info -->
                    <div class="sidebar-content sidebar-nav-mini-hide" id="sidebar-extra-info">
                        <div class="text-center">
 <!--    <small>Developed <i class="fa fa-heart text-danger"></i> by <a href="#" target="_blank">Auratechmind</a></small><br>-->
                            <small><span>2018</span> &copy; <a target="_blank">Everest Instruments</a></small>
                        </div>

                    </div>
                    <!-- END Sidebar Extra Info -->
                </div>
                <!-- END Main Sidebar -->

                <!-- Main Container -->
                <div class="scrollDivFull" id="main-container">
                    <?php
                    $script = "$(document).on('click', '#arrow', function(event) {
        $('#actions').slideToggle('slow');
    });

    $(document).on('click','.myButton',function(e){
         $('#arrow').toggleClass('mdi-content-clear mdi-content-add');
    });

    $(document).ready(function() {
        $.material.init(); // initialize material inputs
        $('.collapse-card').paperCollapse({
//closeHandler:'i'        
});
        

    });";
                    $this->registerJs($script, View::POS_END, 'slide-toggle');
                    ?>               

                    <div id="page-content" style="min-height: 419px;">
                        <div style="color: green">

                        </div>

                        <aside class="right-side strech">
                            <style>
                                .popup_section
                                {
                                    width: 1024px;
                                }


                            </style>


                            <header class="navbar navbar-inverse navbar-fixed-top themed-background">

                                <ul class="nav navbar-nav-custom">

                                    <li>
                                        <a onclick="App.sidebar('toggle-sidebar');" href="javascript:void(0)" class="white-ft toggle_menu">
                                            <i id="sidebar-toggle-mini" class="fa fa-ellipsis-v fa-fw animation-fadeInRight"></i>
                                            <i id="sidebar-toggle-full" class="fa fa-bars fa-fw animation-fadeInRight"></i>
                                        </a>
                                    </li>
                                    <?php if (isset($this->params['backUrl'])) { ?>
                                        <li> 

                                            <a href="javascript:void(0)" id="jquery_back_btn">
                                                <i class="gi gi-circle_arrow_left white-ft"></i>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <li class="animation-fadeInQuick title">

                                        <a href="" class="white-ft"><strong> <h4><?= Html::encode($this->title) ?></h4>
                                            </strong></a>

                                    </li>

                                </ul>

                                <?php if (isset($this->params['searchFilter'])) { ?>
                                    <ul class="nav navbar-nav-custom pull-right search">
                                        <li class="search-modal"><a href="javascript:void(0)" class="search-toggle"><strong><i class="gi gi-search"></i></strong></a></li>

                                        <li>


                                        </li>
                                    </ul>
                                <?php } ?>
                                <?php
                                if (isset($this->params['otherUrl'])) {
                                    $nav_class = !empty($this->params['otherUrl'][0]['nav_class']) ? $this->params['otherUrl'][0]['nav_class'] : 'nav navbar-nav-custom pull-right search';
                                    ?>
                                    <ul class="<?= $nav_class ?>">
                                        <?php
                                        foreach ($this->params['otherUrl'] as $otherUrl) {
                                            $class = isset($otherUrl['class']) ? $otherUrl['class'] : 'search-toggle';
                                            $iconClass = isset($otherUrl['iconClass']) ? $otherUrl['iconClass'] : 'gi gi-search';
                                            $title = isset($otherUrl['title']) ? $otherUrl['title'] : '';
                                            ?>
                                            <li class=""><a href="<?= $otherUrl['url'] ?>" class="<?= $class ?>" title="<?= $title ?>"><strong><i class="<?= $iconClass ?>"></i></strong></a></li>
                                        <?php } ?>
                                        <li>


                                        </li>
                                    </ul>
                                <?php } ?>


                            </header>
                            <!--<script src="/assets/js/f_clone_Notify.js"></script>-->

                            <!--<a class="btn btn-fab btn-raised btn-danger add myButton bottom-right" href="javascript:void(0)" data-target="#collapseOne" data-toggle="collapse">
                                <i class="mdi-content-add" id="arrow"></i>
                            </a>-->

                            <?= $content ?>


<!--<script type='text/javascript' src="http://maps.googleapis.com/maps/api/js?sensor=false&extension=.js&output=embed"></script>-->
<!--<script src="https://maps.googleapis.com/maps/api/js?v=3" language="javascript"></script>-->
                        </aside>
                    </div>

                </div>
                <!-- END Main Container -->
            </div>
            <!-- END Page Container -->
        </div>
        <?php $this->endBody(); ?>

    </body>
</html>

<div class="loader" id="loader">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="display: none" id="closeLoader">×</button>
    <svg class="circular">
    <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10"/>
    </svg>

</div>

<?php $this->endPage(); ?>

<script type="text/javascript">
    var SearchArray = {};
    var SearchParam = {};
    SearchArray = '<?php echo json_encode(Yii::$app->request->queryParams); ?>';
    $.each(JSON.parse(SearchArray), function (index, value) {
        if (typeof value !== 'object' && index !== 'q') {
            SearchParam[index] = value;
        }
    });
</script>