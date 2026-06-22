<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Dispatch VLCC List');
$list_type = Yii::$app->general->getListType();
?>

<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>
<?php

$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Dispatch VLCC', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/inventory/tbl-dispatch-vlcc/create'], $options); ?>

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






