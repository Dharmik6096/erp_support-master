<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\TblEmployeeMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', ' Feedback List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<div class="tbl-employee-master-index">

</div>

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
