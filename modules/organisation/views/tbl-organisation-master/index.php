<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Organization List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>

<?php
echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]);
$id = 'org-master-list';
echo $this->render('@app/components/views/item', ['id' => $id, 'url' => '/organisation/tbl-organisation-master/delete']);
?>
<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Organidation', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/organisation/tbl-organisation-master/create'], $options); ?>

</div>
<?php Pjax::begin(['id' => $id]) ?>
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
<?php Pjax::end() ?>
<?php
//$attribute = [
//    ['key' => 'org_master_code', 'divClass' => 'col-md-6'],
//    ['key' => 'org_master_type', 'ref_key' => 'orgMasterType', 'ref_value' => 'field_value', 'divClass' => 'col-md-6'],
//    ['key' => 'organisation_name', 'divClass' => 'col-md-6']
//];
//$cardOptions = [
//    'id' => 'organisation-grid',
//    'attributes' => $attribute
//];
//
//$buttons = [
//    ['url' => '/organisation/tbl-organisation-master/view', 'key' => 'id', 'ref_code' => 'org_master_code', 'title' => Yii::t('app', 'View'), 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center', 'iconClass' => 'fa fa-search']
//];
//Yii::$app->item->bind($dataProvider, $searchModel, $cardOptions, $buttons);
?>
