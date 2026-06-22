<?php

namespace app\components;

use yii;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use yii\base\Widget;
use yii\widgets\ListView;

class Item extends Widget {

    private $id;
    private $url;
    public $template = '{update}{delete}';

    public function run() {
        Url::remember();
        return $this->render('grid', ['id' => $this->id, 'url' => $this->url]);
    }

    public function bind($dataProvider, $searchModel, $cardOptions, $buttons = []) {
        echo ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => function ($model, $key, $index, $widget) use ($cardOptions, $buttons) {
                return $this->render('@app/components/views/_item', ['model' => $model, 'cardOptions' => $cardOptions, 'buttons' => $buttons]);
            },
//                    'itemOptions' => $cardOptions,
                    'summary' => '',
                ]);
//        $grid_option = (Object) $grid_option;
//        $this->id = $grid_option->id;
//        var_dump($grid_option);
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
        