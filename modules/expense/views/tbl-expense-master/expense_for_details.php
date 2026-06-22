<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<div class="hide_search_filter">
    <div class="block-title"><h2><?= Yii::t('app', 'Work Details'); ?></h2></div>

    <?php
    if (!empty($result) && !is_array($result)) {
        echo "<b><p class='text-center mt22'>" . $result . "</p></b>";
    } else if (!empty($result)) {
        foreach ($result[0] as $att => $value) {
            $attr_arr = [];
            $attr_arr['attribute'] = $att;
            $attr_arr['format'] = 'raw';
            if (in_array($att, ['travelled_km'])) {
                $attr_arr['pageSummary'] = true;
            }
            $attr[] = $attr_arr;
        }
        $grid_option = [
            'id' => 'expense-for-detail',
            'attributes' => $attr,
            'active_column' => false,
            'showPageSummary' => true,
        ];
        Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    }
    ?>

</div>
