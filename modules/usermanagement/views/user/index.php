<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'User List');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<?php

$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add User', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/usermanagement/user/create'], $options); ?>

<?=

ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'summary' => '',
]);
?>
   