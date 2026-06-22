<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Item Mapping');
?>
<?php //echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>


<?php
$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Item Mapping', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/usermanagement/tbl-user-item-mapping/create'], $options); ?>


<?=
        $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
?>

<div id="itemMapping"></div>