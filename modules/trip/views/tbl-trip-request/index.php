<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\ActiveForm;
use webvimark\modules\UserManagement\models\User;
use app\modules\organisation\models\TblProject;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Trip Request List');
$change_list_type = $list_type == 'card_view' ? 'grid_view' : 'card_view';
$icon_class = $list_type == 'card_view' ? 'fa-list-ul' : 'fa-th';
$title = $list_type == 'card_view' ? 'Grid View' : 'Card View';
$action = ['index'];
$requestParams = Yii::$app->request->queryParams;
if (!empty($requestParams)) {
    $action = array_merge($action, $requestParams);
}
$list_type = Yii::$app->general->getListType();
$action['list_type'] = $change_list_type;
//$this->params['otherUrl'] = [
//    [
//        'url' => Url::to($action),
//        'class' => '',
//        'iconClass' => 'fa font_16 ' . $icon_class,
//        'title' => $title,
//        'nav_class' => 'nav navbar-nav-custom pull-right pr0'
//    ]
//];
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>


<?php
$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Trip Request', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
$userId = Yii::$app->session->get('UserCode');
$sp_name = 'sp_app_erpsupport_v1_allow_trip';
$output = \Yii::$app->general->getSpData($sp_name, [$userId]);
if (!empty($output[0]['allow']) && strtolower($output[0]['allow']) == 'yes') {
    echo GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/trip/tbl-trip-request/create'], $options);
}
?>
<!--<div id="accordion" class="panel-group">
    <div class="panel">
        <div class="panel-body">
            <div class="col-sm-12">
                <b>Total Trip(Company) :</b> <?php // $model->getTotalTripCount(); ?>
            </div>
        </div>
    </div>
</div>-->
<?php
if ($list_type == 'grid_view') {
    echo $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
} else {
    echo ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_item',
        'summary' => '',
    ]);
}
?>

<div id="TripRequestView"></div>
<?php
$script = "
    $(document).ready(function(){
        $(document).on('click','.trip-request-modal',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var trip_code= $(this).attr('data-trip_code');
            var view_type= $(this).attr('data-view_type');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/trip/tbl-trip-request/trip-view']) . "',
                data:{'trip_code':trip_code, 'view_type' : view_type},
                success: function(data) {     
                    $('#TripRequestView').html(data);
                    $('#TripRequestViewModal').modal('toggle'); 
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
    });";
//$this->registerJs($script, View::POS_END, 'trip-request-view-apporove-script');
?>