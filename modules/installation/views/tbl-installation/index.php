
<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\helpers\Url;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', '  Installation List');
$list_type = Yii::$app->general->getListType();
?>

<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<?php

$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Installation', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/installation/tbl-installation/create'], $options); ?>

<?php

if ($list_type == 'grid_view') {
    echo $this->render('grid_view', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]);
} else {
    echo ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_list',
        'summary' => '',
    ]);
}
?>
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
