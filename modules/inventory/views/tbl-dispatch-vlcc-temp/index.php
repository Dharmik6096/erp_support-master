<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Registrations');
$list_type = Yii::$app->general->getListType();
?>

<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<?php

if ($list_type == 'grid_view') {
    echo $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
}
?>






