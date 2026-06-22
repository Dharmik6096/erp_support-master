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
<div class="block shadow-z-1 paddingview hide_search_filter">
    <!--<div class="block-title"><h2>Installation List</h2></div>-->

    <?php
    $attribute = [
        ['attribute' => 'installation_code', 'enableSorting' => false],
        ['attribute' => 'installation_datetime', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->installation_datetime);
            }],
        ['attribute' => 'installation_type', 'enableSorting' => false, 'value' => function($model) {
                return html::encode(($model->installation_type == '2') ? 'Re-installation' : 'Installation');
            }],
        ['attribute' => 'project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->projectCode, 'project_name');
            }],
        ['attribute' => 'location_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->locationCode, 'location_name');
            }],
        ['attribute' => 'org_master_code1', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', html::encode(Yii::$app->general->getmultiforeignkey($model->organisationMasterCode, ['orgMasterType'], 'field_value')));
            }],
        ['attribute' => 'org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->organisationMasterCode, 'organisation_name');
            }],
        ['label' => Yii::t('app', 'Branch'), 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getmultiforeignkey($model->userCode, ['employeeCode', 'branchCode'], 'organisation_name');
                ;
            }],
        ['attribute' => 'user_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userCode, 'name');
            }],
        ['attribute' => 'vlcc_code', 'enableSorting' => false],
        ['attribute' => 'vlcc_detail', 'enableSorting' => false],
        ['attribute' => 'contact_person', 'enableSorting' => false],
        ['attribute' => 'update_status', 'enableSorting' => false, 'value' => function($model) {
                return !empty($model->update_status) ? Yii::$app->dropdown->getRecords('update_status')['data'][$model->update_status] : 'N/A';
            }],
        ['attribute' => 'approval_status', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value');
            }],
        ['attribute' => 'updated_at', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->updated_at);
            }],
        ['attribute' => 'updated_by', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->general->getforeignkey($model->userUpdate, 'name');
            }],
        ['attribute' => 'entry_type', 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'installation-detail',
        'attributes' => $attribute,
        'active_column' => false,
        'actions' => [
            'view_list' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-search"></i>', ['/installation/tbl-installation/view', 'id' => $model->installation_code], $options);
            },
            'edit' => function ($url, $model) {
                $class = Yii::$app->general->getforeignkey($model->approvalStatus, 'field_value') == 'Approved' ? '' : ' disabled ';
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn margin0_10 pd0 ' . $class];
                return GhostHtml::a('<i class="fa fa-pencil"></i>', ['/installation/tbl-installation/update', 'id' => $model->installation_code], $options);
            },
            'print_installation' => function ($url, $model) {
                $options = ['target' => '_blank', 'title' => Yii::t('app', 'Print'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Print', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-print"></i>', ['/installation/tbl-installation/print-installation', 'id' => $model->installation_code], $options);
            },
            'installation_status' => function ($url, $model) {
                $disable_assign =  $model->status == '1' ? false : true;
                if($disable_assign == false){
                    $disable_assign = $model->approval_status != Yii::$app->general->getGeneralMasterCode('trip_status', 'Rejected') ? false : true ;
                }
                $assign_icon_class = $disable_assign ? 'none-pointer-event' : '';
                $class = 'btn margin0_10 pd0 ' . $assign_icon_class;
                $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Allow Re-installation', 'class' => 'assign-status ' . $class, 'data-val' => $model->installation_code, 'data-machine_code' => '', 'disabled' => $disable_assign];
                return GhostHtml::a_alert('<i class="fa fa-repeat"></i>', ['/installation/tbl-installation/update-status', 'id' => $model->installation_code], $options);
            },
            'update_all' => function ($url, $model) {
                $options = ['title' => Yii::t('app', 'Update All'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update All', 'class' => 'btn margin0_10 pd0 '];
                return GhostHtml::a('<i class="fa fa-edit"></i>', ['/installation/tbl-installation/update-all', 'id' => $model->installation_code], $options);
            },
        ]
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>

</div>
<?php
$script = "
            $(document).ready(function(){
                    $(document).on('click','.assign-status',function(e){
                    var id= $(this).attr('data-val');
                    bootbox.confirm({
                        message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>Are you sure you want to update status?</div></div>',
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
                                        url: '" . Url::to(['/installation/tbl-installation/update-status']) . "',
                                        data: {'id' : id},
                                        success: function(data) {

                                            var obj1 = $.parseJSON(data);
                                            if (obj1.status == 'success')
                                            {
                                                location.reload(true);
                                            }
                                            else if (obj1.status == 'error'){
                                                bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-times-circle\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+obj1.msg+'</div></div>');
                                            }
                                            $('#loadercontent').hide();
                                            $('#pageloader').hide();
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
                });";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>
