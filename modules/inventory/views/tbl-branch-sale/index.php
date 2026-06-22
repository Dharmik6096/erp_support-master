<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Branch Sale List');
$list_type = Yii::$app->general->getListType();
?>
<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Branch Sale', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/inventory/tbl-branch-sale/create'], $options); ?>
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






