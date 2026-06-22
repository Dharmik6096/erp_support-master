<?php

use webvimark\modules\UserManagement\components\GhostHtml;
use webvimark\modules\UserManagement\models\rbacDB\Role;
use webvimark\modules\UserManagement\models\User;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\widgets\Pjax;
use webvimark\extensions\GridBulkActions\GridBulkActions;
use webvimark\extensions\GridPageSize\GridPageSize;
use kartik\grid\GridView;
use kartik\dynagrid\DynaGrid;
use yii\web\View;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var webvimark\modules\UserManagement\models\search\UserSearch $searchModel
 */
$this->title = UserManagementModule::t('back', Yii::t('app', 'Users'));
$this->params['breadcrumbs'][] = $this->title;
?>

<?php

$attribute = [
    'user_code',
    [
        'attribute' => 'username',
        'label' => Yii::t('app', 'Username'),
        'value' => function(User $model) {
            return Html::a(Yii::$app->general->getUserName($model->username), ['view', 'id' => $model->id], ['data-pjax' => 0]);
        },
                'format' => 'raw',
            ],
            'name',
            'email',
            [
                'attribute' => 'mobile_no',
                'value' => 'mobile_no',
                'visible' => false,
            ],
            ['attribute' => 'entry_type',
                'filter' => Yii::$app->dropdown->dropdownfilterStatic('portal_type', $searchModel),
                'value' => function($model) {
                    return Yii::$app->dropdown->getRecords('portal_type')['data'][$model->entry_type];
                }],
        ];

        $grid_option = [
            'id' => 'user-grid',
            'attributes' => $attribute,
            'active_column' => true,
            'actions' => [
                'view' => TRUE,
                'edit' => function ($url, $model) {
                    if ($model->entry_type == 0 && $model->is_active == 1 && $model->id != Yii::$app->session->get('UserCode')) {
                        $options = ['title' => Yii::t('app', 'Edit')];
                        return GhostHtml::a('<i class="glyphicon glyphicon-pencil"></i>', ['/user-management/user/update', 'id' => $model->id], $options);
                    }
                },
                        'role' => function ($url, $model) {
                    if ($model->entry_type == 0 && $model->is_active == 1 && $model->id != Yii::$app->session->get('UserCode')) {
                        $options = ['title' => Yii::t('app', 'Role')];
                        $link = '/user-management/user-permission/set';
                        return GhostHtml::a('<span class="fa fa-key"></span>', [$link, 'id' => $model->id], $options);
                    }
                },
                        'org-map' => function ($url, $model) {
                    if ($model->entry_type == 0 && $model->is_active == 1 && $model->id != Yii::$app->session->get('UserCode')) {
                        $options = ['title' => Yii::t('app', 'Organization')];
                        return GhostHtml::a('<span class="glyphicon glyphicon-link"></span>', ['/user-management/user/organization-map', 'id' => $model->id], $options);
                    }
                },
                        'reset-password' => function ($url, $model) {
                    if ($model->is_active == 1 && $model->id != Yii::$app->session->get('UserCode')) {
                        if ($model->entry_type == 1) {
                            $class = 'reset-pwd-desktop';
                        } else {
                            $class = 'reset-pwd-portal';
                        }
                        $options = [ 'title' => 'Reset password', 'class' => $class, 'data-val' => $model->id, 'data-name' => $model->name];
                        return GhostHtml::a_alert('<span class="glyphicon glyphicon-user"></span>', ['/user-management/user/reset-password'], $options);
                    }
                },
                        'block-user' => function ($url, $model) {
                    if ($model->id != Yii::$app->session->get('UserCode')) {
                        $icon = '<i class="fa fa-ban text-danger"></i>';
                        $title = 'Block User';
                        if ($model->is_active == 0) {
                            $icon = '<i class="fa fa-unlock text-green"></i>';
                            $title = 'UnBlock User';
                        }
                        $options = [ 'title' => $title, 'class' => 'block-user', 'data-val' => $model->id, 'data-name' => $model->name, 'type' => '' . $model->is_active . ''];
                        return GhostHtml::a_alert($icon, ['/user-management/user/block-user'], $options);
                    }
                },
                        'alert-rcp-map' => function ($url, $model) {
                    $options = ['title' => Yii::t('app', 'User Group')];
                    return GhostHtml::a('<span class="glyphicon glyphicon-paperclip"></span>', ['/alertrecipientgroup/tbl-alert-recipient-group/alert-mapping', 'user_id' => $model->id], $options);
                },
                    ]
                ];

                Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
                ?> 

                <?php

                $script = "
  $(document).ready(function(){
    $(document).on('click','.reset-pwd-desktop',function(e){
    var id= $(this).attr('data-val');
    var name = $(this).attr('data-name');
       event.preventDefault();
     bootbox.dialog({
         message:'<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'><span>Are you sure you want to reset password of \"'+name+'\"?</span></div></div>',
              //  message: 'Are you sure to reset password of '+name+'?',         
                buttons: {
                    cancel: {
                           label:  '" . Yii::t('app', 'Cancel') . "' ,
                           className: 'btn btn-default',
                           callback: function(){          
                      }
                      },
                    confirm: {
                           label:'" . Yii::t('app', 'Send SMS') . "',
                           className: 'btn btn-default',
                             callback: function(){  
                              $.ajax({
                        type: 'post',
                        url: '" . Url::to(['reset-password']) . "',
                        data:{'id':id,'type':'SMS'},
                        success: function(data) {                  
                        },                       
            });
                        }
                      },
                       reject: {
                           label: '" . Yii::t('app', 'ONLY SYNC') . "',
                           className: 'btn btn-default',
                             callback: function(){  
                             $.ajax({
                        type: 'post',
                        url: '" . Url::to(['reset-password']) . "',
                        data:{'id':id,'type':'SYNC'},
                        success: function(data) {                  
                        },                       
            });
                      }
                           
                     }
                 }             
             });  
    });
});";
                $this->registerJs($script, View::POS_END, 'user-reset-pwd-desktop');
                ?>

                <?php

                $script = "
  $(document).ready(function(){
    $(document).on('click','.block-user',function(e){
    var id= $(this).attr('data-val');
    var name = $(this).attr('data-name');
    var type = $(this).attr('type');
    var btn='" . Yii::t('app', 'Unblock') . "';
    var message = '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'><span>Are you sure you want to Unblock \"'+name+'\"?</span></div></div>';
    if(type=='1'){
    btn ='" . Yii::t('app', 'Block') . "';
     message = '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'><span>Are you sure you want to block \"'+name+'\"?</span></div></div>';
    }
    bootbox.confirm({
    message:message,    
    buttons: {
            'cancel': {
                            label: '" . Yii::t('app', 'Cancel') . "',
                            className: 'btn btn-default'
              },
            'confirm': {        
                            label: btn,
                            className: 'btn btn-default'
             }
        },
        callback: function(result) {
            if (result) {
                 $.ajax({
                        type: 'post',
                        url: '" . Url::to(['block-user']) . "',
                        data:{'id':id,'type':type},
                        success: function(data) {                  
                        },                       
            });
            }
        }
    });
    });
});";
                $this->registerJs($script, View::POS_END, 'user-block');
                ?>

                <?php

                $script = "
  $(document).ready(function(){
    $(document).on('click','.reset-pwd-portal',function(e){
    var id= $(this).attr('data-val');
    var name = $(this).attr('data-name');
    bootbox.confirm({
    message:'<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-question-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'><span>Are you sure you want to reset password of \"'+name+'\"?</span></div></div>', 
    buttons: {
            'cancel': {
                            label: '" . Yii::t('app', 'Cancel') . "',
                            className: 'btn btn-default'
              },
            'confirm': {
                           label: '" . Yii::t('app', 'Send SMS') . "',
                           className: 'btn btn-default',
             }
        },
        callback: function(result) {
            if (result) {
                 $.ajax({
                        type: 'post',
                        url: '" . Url::to(['reset-password']) . "',
                        data:{'id':id,'type':'SMS'},
                        success: function(data) {                  
                        },                       
            });
            }
        }
    });
    });
});";
                $this->registerJs($script, View::POS_END, 'reset-pwd-portal');
                ?>