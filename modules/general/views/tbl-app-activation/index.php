<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\TblEmployeeMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'App Activation List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>

<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<?php

if ($list_type == 'grid_view') {
    echo $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
} else {
   echo ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_item',
        'summary' => '',
    ]);
}
?>
<?php

$script = "
            $('.update-activation').on('click',function(e){
                    var id= $(this).attr('data-val');      
                    var name =  $(this).attr('data-id'); 
                    bootbox.confirm({
                        message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-question-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">Are you sure you want to Deactive  \"'+name+'\"?</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'Cancel',
                                            className: 'btn btn-default btn-raised'
                              },
                            'confirm': {
                                            label: 'Ok',
                                            className: 'btn btn-default btn-raised'
                             }
                        },
                        callback: function(result) {
                        
                            if (result) {
                                $('#pageloader').show();
                                $.ajax({
                                    type: 'post',
                                    url : '" . Url::to(['update-activation']) . "',    
                                    data:{'id':id},
                                    success: function(data) {
                                    var data = $.parseJSON(data);
                                      if(data.status=='success'){										  
                                            bootbox.alert({
                                           message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.msg+'</div></div>',

                                            callback: function () {  location.reload();  }})
                                            }                                                  
                                    },
                                });
                            }
                        }
                    });
                });";
$script .= "
            $('.block-unblock').on('click',function(e){
                    var id= $(this).attr('data-id');      
                    var name =  $(this).attr('data-val'); 
                    bootbox.confirm({
                        message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-question-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">Are you sure you want to '+name+' ?</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'Cancel',
                                            className: 'btn btn-default btn-raised'
                              },
                            'confirm': {
                                            label: 'Ok',
                                            className: 'btn btn-default btn-raised'
                             }
                        },
                        callback: function(result) {
                        
                            if (result) {
                             $('#pageloader').show();
                                 $.ajax({
                                        type: 'post',
                                        url : '" . Url::to(['block-unblock']) . "',    
                                        data:{'id':id},
                                        success: function(data) {
                                        var data = $.parseJSON(data);
                                          if(data.status=='success'){										  
                                                bootbox.alert({
                                               message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.msg+'</div></div>',
   
                                                callback: function () {  location.reload();  }})
                                                }                                                  
                                        },
                                      
                            });
                            }
                        }
                    });
                });";

                $script .= "
                $('.inactive-user').on('click',function(e){
                        var id= $(this).attr('data-id');      
                        var name =  $(this).attr('data-val'); 
                        bootbox.confirm({
                            message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-question-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">Are you sure you want to in active user '+name+' ?</div></div>',
                            buttons: {
                                'cancel': {
                                                label: 'Cancel',
                                                className: 'btn btn-default btn-raised'
                                  },
                                'confirm': {
                                                label: 'Ok',
                                                className: 'btn btn-default btn-raised'
                                 }
                            },
                            callback: function(result) {
                            
                                if (result) {
                                 $('#pageloader').show();
                                     $.ajax({
                                            type: 'post',
                                            url : '" . Url::to(['inactive-user']) . "',    
                                            data:{'id':id},
                                            success: function(data) {
                                            var data = $.parseJSON(data);
                                              if(data.status=='success'){										  
                                                    bootbox.alert({
                                                   message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-info-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">'+data.msg+'</div></div>',
       
                                                    callback: function () {  location.reload();  }})
                                                    }                                                  
                                            },
                                          
                                });
                                }
                            }
                        });
                    });";
$this->registerJs($script, View::POS_END, 'update-activation');
?>