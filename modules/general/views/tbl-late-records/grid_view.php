<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Installation List</h2></div>-->
    <?php
    $form = ActiveForm::begin([
                'id' => 'late-records-update',
                'method' => 'post']);
    ?>
    <?php
    foreach ($keyArray as $key => $att) {
        $attr_arr = [];
        if (!isset($data['select_only']) || !in_array($att, $data['select_only'])) {
            if ($att == 'record_id') {
                $attr[] = ['class' => 'kartik\grid\CheckboxColumn',
                    'rowSelectedClass' => GridView::TYPE_SUCCESS,
                    'headerOptions' => ['class' => 'skip-export'], 'contentOptions' => ['class' => 'skip-export'],
                    'checkboxOptions' => function($model) {
                return ['value' => $model['record_id']];
            }];
            } else {
                $attr_arr = [];
                $attr_arr['attribute'] = $att;
                $attr[] = $attr_arr;
            }
        }
    }
    $grid_option = [
        'id' => 'late-records-grid',
        'attributes' => $attr,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
    <?php
    if (!empty($dataProvider->getModels())) {
        ?>
            <?= Html::submitButton(Yii::t('app', 'Process'), ['class' => 'btn btn-primary submit_btn', 'name' => 'approve']); ?>
            <?php // Html::submitButton(Yii::t('app', 'Reject'), ['class' => 'btn btn-default milk-coll-submit', 'name' => 'reject']); ?>
        
    <?php } ?>
    <?php ActiveForm::end(); ?>
</div>
