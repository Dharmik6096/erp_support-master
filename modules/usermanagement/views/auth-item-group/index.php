
<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Permission Group');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php

//echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]);
Yii::$app->controls->add('permission group');
?>

<?=

ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'summary' => '',
]);
?>