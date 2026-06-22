<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use webvimark\modules\UserManagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Process Late Records');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<?php
//if ($list_type == 'grid_view') {
    echo $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
        'keyArray' => $keyArray
    ]);
//} else {
//    echo ListView::widget([
//        'dataProvider' => $dataProvider,
//        'itemView' => '_item',
//        'summary' => '',
//    ]);
//}
?>