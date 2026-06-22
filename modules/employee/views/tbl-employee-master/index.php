<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\TblEmployeeMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', ' Employee List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<div class="tbl-employee-master-index">
    <?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

    <?php
//    $this->render('_form', [
//        'model' => $model, 'type' => 'create'
//    ]);
    ?>

    <!--    <a data-toggle="collapse" data-target="#collapseOne" title='Add Employee'
           href="javascript:void(0)" class="btn btn-fab btn-raised btn-danger add myButton">-->
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Employee', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/employee/tbl-employee-master/create'], $options); ?>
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
   