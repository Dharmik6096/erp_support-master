<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;
?>
<div class="block shadow-z-1 paddingview hide_search_filter">
    <div class="block-title"><h2>Expense For</h2></div>

    <?php
    $attribute = [
        ['attribute' => 'expense_for_code', 'enableSorting' => false],
        ['attribute' => 'refference_type', 'enableSorting' => false
//                'value' => function ($model) {
//                    return Yii::$app->general->underScoreToCamelCase($model->refference_type);
//                },
        ],
        ['attribute' => 'refference_code', 'enableSorting' => false],
        ['attribute' => 'remarks', 'enableSorting' => false],
        ['attribute' => 'narration', 'enableSorting' => false],
    ];

    $grid_option = [
        'id' => 'service-type',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [ 'view_list' => function ($url, $model) {
        if((!empty($model->refference_type) && strtolower($model->refference_type) == 'installation' || strtolower($model->refference_type) == 'complain')){
                $url = (!empty($model->refference_type) && strtolower($model->refference_type) == 'installation') ? '/installation/tbl-installation/view' : '/complaint/tbl-complaint/view';
                $class = (!empty($model->refference_type) && strtolower($model->refference_type) == 'installation') ? 'installation_view' : 'complaint_view';
                $options = ['title' => Yii::t('app', 'View'), 'data-id' => $model->refference_code, 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-center ' . $class];
                return GhostHtml::a_alert('<i class="fa fa-search"></i>', [$url, 'id' => $model->refference_code], $options);
        }},],
            ];
            Yii::$app->grid->bind($fdataProvider, $fsearchModel, $grid_option);
            ?>

        </div>

        <div class="modal modal-default fade" id="ExpenseDetailModal" role="dialog">
            <div class="modal-dialog resp_modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                        <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Detail View') ?></h4>
                    </div>
                    <div id="DetailView">
                    </div>
                </div>
            </div>
        </div>

        <?php
        $script = "
    $(document).ready(function(){
        $(document).on('click','.installation_view',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var id= $(this).attr('data-id');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/installation/tbl-installation/view']) . "',
                data:{'id':id, 'ajax':true},
                success: function(data) {     
                    $('#DetailView').html(data);
                    $('#ExpenseDetailModal').modal('toggle');     
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }               
            });
        });
        $(document).on('click','.complaint_view',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var id= $(this).attr('data-id');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/complaint/tbl-complaint/view']) . "',
                data:{'id':id, 'ajax':true},
                success: function(data) {     
                    $('#DetailView').html(data);
                    $('#ExpenseDetailModal').modal('toggle');      
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }                     
            });
        });
    });";
        $this->registerJs($script, View::POS_END, 'expense-for-details');
        ?>
