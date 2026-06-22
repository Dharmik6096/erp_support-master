<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\ActiveForm;
use webvimark\modules\UserManagement\models\User;
use app\modules\organisation\models\TblProject;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Complaint List');
$list_type = Yii::$app->general->getListType();
?>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>


<?php
$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Complaint', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
?>
<?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/complaint/tbl-complaint/create'], $options); ?>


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

<div id="AssignComplaint"></div>
<?php
$script = "
    $(document).ready(function(){
        $(document).on('click','.applicability-modal',function(e){
            $('#pageloader').show();
            $('#loadercontent').show();
            var complaint_code= $(this).attr('data-complaint_code');
            $.ajax({
                type: 'get',
                url: '" . Url::to(['/complaint/tbl-complaint-assignment/assign-complaint']) . "',
                data:{'complaint_code':complaint_code},
                success: function(data) {     
                    $('#AssignComplaint').html(data);
                    $('#AssignComplaintModal').modal('toggle'); 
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
$this->registerJs($script, View::POS_END, 'assign-complaint');
?>