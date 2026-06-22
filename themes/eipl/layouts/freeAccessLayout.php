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
            <div class="header-fixed-top " id="page-container">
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