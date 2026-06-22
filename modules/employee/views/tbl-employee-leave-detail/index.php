<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\helpers\Url;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\installation\models\TblInstallationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Employee Leave Detail List');
$this->params['breadcrumbs'][] = $this->title;
$list_type = Yii::$app->general->getListType();
?>
<div class="tbl-employee-master-index">
    <?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>
</div>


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


<div id="StatusUpdate"></div>

<?php
$script = " $(document).ready(function(){
        $(document).on('click','.status-update',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var leave_detail_code= $(this).attr('data-leave_detail_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/employee/tbl-employee-leave-detail/update-leave-status']) . "',
                data:{'leave_detail_code':leave_detail_code},
                success: function(data) {     
                    $('#StatusUpdate').html(data);
                    $('#StatusUpdateModal').modal('toggle');    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                },    
                error: function(data) {    
                    $('#loadercontent').hide();
                    $('#pageloader').hide();
                }
            });
        });
    });
    
$(document).ready(function(){
        $(document).on('click','.leave-detail',function(e){
            var employee_code= $(this).attr('data-employee_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/employee/tbl-employee-leave-detail/view']) . "',
                data:{'employee_code':employee_code},
                success: function(data) {     
                    $('#StatusUpdate').html(data);
                    $('#LeaveDetailModal').modal('toggle');        
                },                       
            });
        });
    });";

$this->registerJs($script, View::POS_END, 'employee-leave-status-update');
?>