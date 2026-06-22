<?php
use yii\widgets\ListView;

$this->title = Yii::t('app', 'Permission');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php
//echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]);
Yii::$app->controls->add('permission');
?>

<?=

ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'summary' => '',
]);
?>