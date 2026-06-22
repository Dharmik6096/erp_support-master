<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\Pjax;

$this->title = Yii::t('app', 'Transferred Party List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>

<?php
echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]);
$id = 'master-transfer-list';
?>
<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Transfer Party', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/organisation/tbl-master-transfer/create'], $options); ?>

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

