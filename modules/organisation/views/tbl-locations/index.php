<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Location List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Location', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/organisation/tbl-locations/create'], $options); ?>

</div>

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