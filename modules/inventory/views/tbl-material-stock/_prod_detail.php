<?php

use yii\widgets\ListView;

$this->title = Yii::t('app', 'Product Detail List');
$list_type = Yii::$app->general->getListType();
?>

<?php

if ($list_type == 'grid_view') {
    echo $this->render('product_grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
} else {
    echoListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_product_view',
        'summary' => '',
    ]);
}
?>






