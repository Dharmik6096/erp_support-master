<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Material Stock List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<div class="tbl-employee-master-index">
    <?php
    $options = [ 'data-target' => '#collapseOne', 'data-toggle' => 'collapse', 'class' => 'btn btn-fab btn-raised btn-danger add', 'id' => 'arrow'];
    echo GhostHtml::a_alert('<i class="mdi-navigation-more-vert" ></i>', ['#'], $options)
    ?> 
    <div class="actions text-right" id="actions">
        <!--'class'=>"shadow-z-1 action-lable",'class'=>'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary fa fa-pencil'   'class'=>"fa fa-pencil",-->

        <?php
        $options = ['title' => Yii::t('app', 'Accept Material'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary'];
        echo GhostHtml::a('<i class="fa fa-area-chart"></i>', ['/inventory/tbl-material-intransit/accept-material'], $options)
        ?>  
        <?php
        $options = ['title' => Yii::t('app', 'Transfer Stock'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Add', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary'];
        echo GhostHtml::a('<i class="fa fa-truck"></i>', ['/inventory/tbl-material-stock/transffer-stock'], $options)
        ?>  
    </div>
</div>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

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