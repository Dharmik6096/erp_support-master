<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\dynagrid\DynaGrid;
use yii\base\Widget;
use kartik\export\ExportMenu;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use ReflectionClass;
use yii\web\View;
use app\models\ChildModel;
use app\modules\usermanagement\models\User;

class HtmlTableGrid extends Widget {

    private $id;
    private $url;
    public $template = '{update}{delete}';

    public function bind($displayData, $model, $actions = [], $exportExcelName = 'exportData', $serialColumn = True) {
        return $this->render('html_grid', ['displayData' => $displayData,
                    'actions' => $actions,
                    'model' => $model, 'exportExcelName' => $exportExcelName,
                    'serialColumn' => $serialColumn]);
    }

    private function activeColumn($searchModel) {
        return ['attribute' => 'is_active',
            'class' => 'kartik\grid\BooleanColumn',
            'header' => Yii::t('app', 'Status'), 'width' => '100px', //                    
            'trueLabel' => Yii::t('app', 'Active'),
            'falseLabel' => Yii::t('app', 'In Active'),
            'trueIcon' => '<span>Active</span>',
            'falseIcon' => '<span>In Active</span>',
            'hAlign' => 'left'
        ];
    }

}
