<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;

$this->title = Yii::t('app', ' Employee Attendance List');
$this->params['breadcrumbs'][] = $this->title;
$options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add Employee Attendance', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
echo GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/employee/tbl-employee-attendance/create'], $options);
$default_popup = !empty($model->getErrors()) ? true : false;
?>

<div class="tbl-employee-master-index">
    <?php echo $this->render('@app/components/views/_search_filter', ['model' => $model]); ?>
</div>
<div class="block shadow-z-1 paddingview hide_search_filter height_100-115 overflow_hidden_kartik_grid">
    <?php
    if (!empty($result) && !is_array($result)) {
        echo "<b><p class='text-center mt22'>" . $result . "</p></b>";
    } else if (!empty($result)) {
        foreach ($result[0] as $att => $value) {
            if (!in_array($att, $notInArray)) {
                $attr_arr = [];
                $attr_arr['attribute'] = $att;
                $attr_arr['format'] = 'raw';
                $attr[] = $attr_arr;
            }
        }

        $grid_option = [
            'id' => 'attendance-detail',
            'attributes' => $attr,
            'active_column' => false,
            'actions' => [
                'view_list' => function ($url, $model) {
                    $url = '/employee/tbl-employee-attendance/view';
                    $options = ['title' => Yii::t('app', 'View'), 'data-employee_code' => $model['employee_code'], 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => ' pull-center '];
                    return GhostHtml::a('<i class="fa fa-search"></i>', [$url, 'employee_code' => $model['employee_code']], $options);
                },
                'approve_reject' => function ($url, $model) {
                    $url = '/employee/tbl-employee-attendance/employee-attendance-detail';
                    $select_date = !empty($model['date']) && $model['date'] != 'N/A' ? date('Y-m-d', strtotime($model['date'])) : NULL;
                    $class = !empty($select_date) && $select_date < date('Y-m-d') && !empty($model['employee_attendance_code']) && $model['employee_attendance_code'] != 'N/A' && !in_array($model['status'], ['Rejected']) ? '' : 'disabled_div';
                    $options = ['title' => Yii::t('app', 'Approve/Reject'), 'data-employee_attendance_code' => $model['employee_attendance_code'], 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Approve/Reject'), 'class' => ' approve_reject pull-center ml15 ' . $class . ' collapse_' . $model['employee_attendance_code']];
                    return GhostHtml::a_alert('<i class="fa fa-check collapse_' . $model['employee_attendance_code'] . '"></i>', [$url, 'employee_attendance_code' => $model['employee_attendance_code']], $options) . '';
                },
            ],
        ];
        Yii::$app->grid->bind($dataProvider, $model, $grid_option);
    }
    ?>

</div>
<div class="collapse collapsible_div" id="collapse_attendance_update_section"></div>
<?php
$script = "
            $(document).ready(function(){
                $('.approve_reject').on('click',function(e) {
                    var top_margin = $(this).offset().top;
                    top_margin = top_margin + 20;
                    var att_code = $(this).attr('data-employee_attendance_code');
                    $('.collapsible_div').collapse('hide');
                    $.ajax({
                        type: 'post',
                        url: '" . Url::to(['/employee/tbl-employee-attendance/employee-attendance-detail']) . "',
                        data:{'employee_attendance_code':att_code},
                        success: function(data) {     
                            $('#collapse_attendance_update_section').html(data);
                            $('#collapse_attendance_update_section').collapse('toggle');
                            $('#collapse_attendance_update_section').css('top', top_margin+'px');
                        },    
                        error: function(data) {    
                        }
                    });


                });

            });
            
            $('.paddingview').on('click', function(){
                $('.collapsible_div').collapse('hide');
            });
        ";

if ($default_popup) {
    $script .= "
                $('#SearchModal').modal('toggle'); 
            ";
}
$this->registerJs($script, View::POS_END, 'attendance-pjax-details');
?>