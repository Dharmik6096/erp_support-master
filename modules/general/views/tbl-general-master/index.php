<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\general\models\TblGeneralMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'General Master List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>
<?php
$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add General Master', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/general/tbl-general-master/create'], $options); ?>


<div class="tbl-employee-master-index">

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
   