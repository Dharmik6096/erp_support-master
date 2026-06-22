<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;
use yii\widgets\ListView;
use kartik\detail\DetailView;
use yii\web\View;
$this->title = Yii::t('app', 'Allow Without Serial No.');

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Party Permission', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/organisation/tbl-organisation-master/create-party-permission'], $options); ?>

</div>

<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Installation List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'party_code','value' => function($model) {
            return Yii::t('app', Yii::$app->general->getforeignkey($model->partyCode, 'organisation_name'));
        }, 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'organization-detail',
        'url' => 'delete',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
                'delete-party' => function ($url, $model) {
                    $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Delete', 'class' => 'delete-party btn margin0_10 pd0 delete-record', 'data-val' => $model->party_permission_code, 'data-name' => $model->party_permission_code];
                    return GhostHtml::a_alert('<i class="fa fa-trash"></i>', ['/organisation/tbl-organisation-master/delete-party-permission', 'id' => $model->party_permission_code], $options);
                },
            ]
        ];
        Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
</div>
<?php
$script = "
$(document).ready(function(){
    $(document).on('click','.delete-party',function(e){
        var id= $(this).attr('data-val');
        bootbox.confirm({
            message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Are you sure you want to delete this product?</div></div>',
            buttons: {
                'cancel': {
                                label: 'Cancel',
                                className: 'btn btn-primary'
                  },
                'confirm': {
                                label: 'Ok',
                                className: 'btn btn-danger'
                 }
            },
            callback: function(result) {
                if (result) {
                    $('#pageloader').show();
                    $('#loadercontent').show();
                     $.ajax({
                            type: 'get',
                            url: '" . Url::to(['/organisation/tbl-organisation-master/delete-party-permission']) . "',
                            data: {'id' : id},
                            success: function(data) {

                                var obj1 = $.parseJSON(data);
                                if (obj1.status == 'success') {
                                    location.reload(true);
                                } else if (obj1.status == 'error') {
                                    bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj1.msg+'</div></div>');
                                    $('#loadercontent').hide();
                                    $('#pageloader').hide();
                                } else {
                                    $('#loadercontent').hide();
                                    $('#pageloader').hide();
                                }
                            },
                            error:function(data){
                                $('#loadercontent').hide();
                                $('#pageloader').hide();
                                        //alert('Your data has not been submitted..Please try again');
                                    }
                });
                }
            }
        });
    });
});
";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>