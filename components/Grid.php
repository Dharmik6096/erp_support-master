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

class Grid extends Widget {

    private $id;
    private $url;
    public $template = '{update}{delete}';

    public function run() {
        Url::remember();
        return $this->render('grid', ['id' => $this->id, 'url' => $this->url]);
    }

    public function bind($dataProvider, $searchModel, $grid_option, $refresh_action = ['index'], $serialColumn = true, $filter = true) {

        if (isset($dataProvider->sort) && isset($dataProvider->query) && isset($dataProvider->query->modelClass) && empty($dataProvider->query->groupBy)) {
            $sort_key = 'created_at';
            $model = new $dataProvider->query->modelClass();
            $sort_tabel = $model->tableName();
            if (isset($dataProvider->sort->attributes[$sort_key])) {
                $dataProvider->sort->attributes[$sort_tabel . '.' . $sort_key] = ['asc' => [$sort_tabel . '.' . $sort_key => SORT_ASC],
                    'desc' => [$sort_tabel . '.' . $sort_key => SORT_DESC],
                ];
                $dataProvider->sort->defaultOrder = [$sort_tabel . '.' . $sort_key => SORT_DESC];
            }
        }

        $refresh_action = \Yii::$app->request->url;
        $grid_option = (Object) $grid_option;
        $this->id = $grid_option->id;
        $this->url = isset($grid_option->url) ? $grid_option->url : '';

        Pjax::begin([
            'id' => $grid_option->id,
            'linkSelector' => false,
            'timeout' => false,
            'enablePushState' => true,
            'options' => ['class' => 'grid-content',]]);

        if ($serialColumn) {
            $columns = [
                ['class' => 'kartik\grid\SerialColumn', 'order' => DynaGrid::ORDER_FIX_LEFT, 'mergeHeader' => false, 'vAlign' => 'top'],
            ];
        } else {
            $columns = [[]];
        }

        if (isset($grid_option->actions)) {
            $keys = array_keys($grid_option->actions);

            $awidth = '125px';
            if (count($keys) > 3)
                $awidth = '185px';
            if (count($keys) > 4)
                $awidth = '220px';
            $template = implode(',', $keys);

            $template = '{' . str_replace(',', '}{', $template) . '}';
            $option = '';
            if (isset($grid_option->actions['delete']) && $grid_option->actions['delete'] != false) {
                $option = explode(',', $grid_option->actions['delete']['option']);
                $this->url = $option[2];
            }

            $action_column = ['class' => 'kartik\grid\ActionColumn',
                'width' => $awidth,
                'vAlign' => 'bottom',
                'contentOptions' => ['class' => 'action-icons'],
                'template' => $template,
                'dropdown' => false,
                'mergeHeader' => false,
                'order' => DynaGrid::ORDER_FIX_RIGHT,
                'buttons' => [
                    'view' => function ($url, $model)use ($grid_option) {
                        if (isset($grid_option->actions['view']) && $grid_option->actions['view'] !== FALSE) {
                            return GhostHtml::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, ['title' => Yii::t('app', 'View')]);
                        }
                    },
                            'update' => function ($url, $model)use ($grid_option) {
                        if (isset($grid_option->actions['update']) && $grid_option->actions['update'] !== FALSE) {
                            return GhostHtml::a('<span class="glyphicon glyphicon-pencil"></span>', $url, ['title' => Yii::t('app', 'Edit')]);
                        }
                    },
                            'delete' => function ($url, $model) use ($option, $grid_option) {
                        $baseurl = Yii::$app->request->baseUrl . '/';
                        $checkUrl = str_replace($baseurl, '', $url);
                        $checkUrl = explode('?', $checkUrl)[0];
                        $checkUrl = Yii::$app->general->base64url_decode($checkUrl);
                        if (isset($grid_option->actions['delete']) && $grid_option->actions['delete'] !== FALSE && User::canRoute($checkUrl)) {
                            $class = '';
                            if (isset($option[3])) {

                                $flag = true;
                                if (strpos($option[3], "()"))
                                    $flag = $model->{str_replace('()', '', $option[3])}();
                                else
                                    $flag = $model->{$option[3]};

                                if (!$flag)
                                    $class = 'link-disable';
                            }
                            $relation = explode('.', $option[0]);
                            if (count($relation) == 2) {
                                $option[0] = $model->{$relation[0]}->{$relation[1]};
                            } else {
                                $option[0] = $model->{$option[0]};
                            }

                            $options = ['class' => 'delete-record ' . $class, 'title' => Yii::t('app', 'Delete'), 'data-name' => $option[0], 'data-val' => $model->{$option[1]}];
                            return Html::a('<span class="glyphicon glyphicon-trash"></span>', 'javascript:void(0)', $options);
                        }
                    },
                        ]
                    ];

                    array_push($columns, $action_column);
                    foreach ($grid_option->actions as $key => $a) {
                        if (!($key == 'delete' || $key == 'view' || $key === 'update')) {
                            $columns[1]['buttons'][$key] = $a;
                        }
                    }
                }


                foreach ($grid_option->attributes as $g) {
                    array_push($columns, $g);
                }
                // $export_column=$grid_option->attributes;
                foreach ($grid_option->attributes as $col) {
                    if (is_array($col))
                        if (array_key_exists('visible', $col)) {
                            $col['visible'] = true;
                        }
                    $export_column[] = $col;
                }
                if ($grid_option->active_column) {
                    $active_column = $this->activeColumn($searchModel);
                    array_push($columns, $active_column);
                    $export_column[] = $active_column;
                }

                $fullExportMenu = ExportMenu::widget([
                            'dataProvider' => $dataProvider,
                            // 'template'=>'{menu}',
                            'columns' => $export_column,
                            'target' => ExportMenu::TARGET_BLANK,
                            'filename' => empty($this->view->title) ? 'grid-export' : str_replace(' ', '-', $this->view->title),
                            'clearBuffers' => TRUE,
                            'fontAwesome' => true,
                            'showColumnSelector' => false,
                            'asDropdown' => true, // this is important for this case so we just need to get a HTML list
                            'dropdownOptions' => [
                                'label' => '<i class="glyphicon"></i>'
                            ],
                            'exportConfig' => [
                                ExportMenu::FORMAT_HTML => FALSE,
                                ExportMenu::FORMAT_TEXT => FALSE,
                                ExportMenu::FORMAT_PDF => FALSE,
                                ExportMenu::FORMAT_EXCEL => FALSE,
                                ExportMenu::FORMAT_CSV => FALSE,
                                ExportMenu::FORMAT_EXCEL_X => [
                                    'label' => 'Excel'
                                ]
                            ],
                            'batchSize' => 2000
                ]);

                $rowOptions = [];
                if (isset($grid_option->rowOptions)) {
                    $rowOptions = $grid_option->rowOptions;
                }

                DynaGrid::begin([
                    'columns' => $columns,
                    'options' => ['id' => $grid_option->id],
                    'theme' => 'simple-default',
                    'showPersonalize' => true,
                    'storage' => 'cookie',
                    'showSort' => true,
                    'gridOptions' => [
                        'rowOptions' => $rowOptions,
                        'dataProvider' => $dataProvider,
                        'tableOptions' => array('class' => 'table table-bordered table-striped'),
                        'filterModel' => $filter ? $searchModel : false,
                        'showPageSummary' => !empty($grid_option->showPageSummary) ? $grid_option->showPageSummary : false,
//                        'floatHeader' => true,
//                        'floatOverflowContainer' => true,
                        'pjax' => false,
                        'panel' => [ 'heading' => false, 'before' => '',
                            'after' => '<div class="text-right padding-right-5">{pager}</div>',
                            'footer' => false],
                        'toolbar' => [
                            ['content' => ''
                            //  Html::a('<i class="glyphicon glyphicon-repeat"></i>', $refresh_action, ['data-pjax' => 0, 'class' => 'btn btn-default', 'title' => Yii::t('app', 'Refresh Grid')])
                            ],
//                            ['content' => '{dynagrid}'],
//                          '{export}',
                            $fullExportMenu
                        ],
                    ]
                ]);
                DynaGrid::end();
                Pjax::end();
                $this->run();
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
        