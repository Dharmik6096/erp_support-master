<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
use yii\grid\GridView;
use yii\web\View;
use kartik\date\DatePicker;

//$this->title = Yii::$app->label->title('view', 'Reports');
$this->title = Yii::t('app', isset($data['title']) ? $data['title'] : '');
$inclass = !empty($result) ? '' : 'in';
$model->from_date = empty($model->from_date) ? date('d-m-Y') : $model->from_date;
$model->to_date = empty($model->to_date) ? date('d-m-Y') : $model->to_date;
$model->p_date = empty($model->p_date) ? date('d-m-Y') : $model->p_date;
?>
<?php
if (!empty($data['add_url'])) {
    echo GhostHtml::a($data['add_url']['icon'], $data['add_url']['url'], $data['add_url']['options']);
}
?>


<div class="block panel shadow-z-1 paddingview panel-default panel-grid panel-main hide_search_filter">

    <div class="block-title mb0"><h2><?= Html::encode($this->title) ?></h2></div>
    <?php
    $removeExportType = [];
    $exportEvents = [];
    if (isset($data['export_title']) && $data['export_title'] && !empty($result)) {
        $report_type = ($model->report_type == 0) ? Yii::t('app', 'VM') : (($model->report_type == 1) ? Yii::t('app', 'WQ') : Yii::t('app', 'SD'));
        $this->title = $model->bmc_code . '_' . $report_type . '_' . str_replace('-', '_', Yii::$app->controls->view_date($model->from_date)) . '_' . $model->from_shift;
        $removeExportType = ['CSV'];
        $exportEvents = ['onRenderSheet' => function($sheet, $widget) {
                $sheet->getProtection()->setSheet(true);
                $sheet->getProtection()->setPassword("password");
            },];
    }
    ?>
    <div class="panel-body pd0">
        <div class="report-area">
            <div class="table-responsive panel-collapse collapse <?= $inclass ?>" id="panel1">
                <?php
                $form = ActiveForm::begin(['options' => [
                                'id' => 'report-form',
                                'field-class' => 'form-group col-sm-3'
                            ],
                            'method' => 'get',
                            'validateOnBlur' => FALSE,
                            'validateOnChange' => FALSE,
                ]);
                ?>    
                <?php //Yii::$app->dropdown->federation($model, $form, 'federation_code', false); ?>  
                <?php
                $param = isset($data['param']) ? explode(',', $data['param']) : [];
                foreach ($param as $key => $value) {
                    $value_array = explode(':', $value);
                    $value = $value_array[0];
                    if (isset($value_array[1]) && $value_array[1] == 'string') {
                        ?>
                        <div class="col-md-3">
                            <?= Yii::$app->controls->date($model, $form, $value, 'form-control-wrapper form-group col-md-3', true, false, false, false, false, false, $model->getAttributeLabel($value)); ?>
                        </div>
                        <?php
                    }
                    if (isset($value_array[1]) && $value_array[1] == 'static_drop' && isset($value_array[2])) {
                        $flag = $value_array[2];
                        ?>
                        <?= Yii::$app->dropdown->dropdownStatic($flag, $model, $form, 'form-group col-sm-3', false, false, $value, false); ?>
                        <?php
                    }
                    if (isset($value_array[1]) && $value_array[1] == 'dropdown' && isset($value_array[2])) {
                        $flag = $value_array[2];
                        ?>
                        <?= Yii::$app->dropdown->dropdown($flag, $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel($value), false, $value);
                        ?>
                        <?php
                    }
                    if (isset($value_array[1]) && $value_array[1] == 'txt') {
                        ?>
                        <?=
                        $form->field($model, $value, ['options' => ['class' => 'col-md-6'],
                            'template' => '<div class="detail-icon"><i class="fa fa-filter fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                        ])->textInput(['placeholder' => $model->getAttributeLabel($value), 'class' => 'form-control floating-label required'])->label(false);
                        ?>
                        <?php
                    }
                    if (in_array($value, array('user_code'))) {
                        if (isset($value_array[2])) {
                            $depends_on = explode('#', $value_array[1]);
                            $depends = implode(',reportsmodel-', $depends_on);
                            $depends = 'reportsmodel-' . $depends;
                            Yii::$app->dropdown->depend_dropdown($value_array[2], $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        } else if (isset($value_array[1])) {
                            echo Html::hiddenInput('emp_code', true, ['id' => 'reportsmodel-employee_code']);
                            $depends = 'reportsmodel-' . $value_array[1] . ',' . 'reportsmodel-employee_code';
                            Yii::$app->dropdown->orgUser($model, $form, $depends, 'user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User');
                        } else {
                            Yii::$app->dropdown->OrganizationUser($model, $form, $value, 'Select User', 'fa fa-user fa-1halfx text-muted', 'form-group col-md-3', false, false);
                        }
                    }
                    if (in_array($value, array('company_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('company', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }
                    if (in_array($value, array('party_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('party', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }

                    if (in_array($value, array('plant_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('plant', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }

                    if (in_array($value, array('mcc_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }
                    if (in_array($value, array('location_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('location', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }

                    if (in_array($value, array('org_master_code'))) {
                        echo Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']);
                        echo Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', false, $value, '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch');
                    }

//                    if (in_array($value, array('type'))) {
//                        echo Yii::$app->dropdown->dropdownStatic('type', $model, $form, 'form-group col-sm-3', false, false, $value, false);
//                    }
                    if (in_array($value, array('product_code'))) {
                        echo Yii::$app->dropdown->generalMaster('machine_type', $model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'Product');
//                        echo Yii::$app->dropdown->generalMaster('spare_type', $model, $form, 'product_code', 'fa fa-cogs fa-1halfx text-muted', 'col-md-3', false, 'Spare Type');
                    }
//                    if (in_array($value, array('exp_type'))) {
//                        echo Yii::$app->dropdown->dropdownStatic('exp_type', $model, $form, 'form-group col-sm-3', false, false, $value, false);
//                    }

                    if (in_array($value, array('status'))) {
                        $notIn = [];
                        $notIn = $report == 'EmployeeAttendance' ? ['Reviewed', 'Half Approved'] : [];
                        echo Yii::$app->dropdown->generalMaster('leave_status', $model, $form, $value, 'fa fa-exclamation-circle fa-1halfx text-muted', 'col-sm-3', false, '', 'master_code', $notIn);
                    }
                    if (in_array($value, array('invoice_no'))) {
                        echo $form->field($model, $value, ['options' => ['class' => 'col-md-3'],
                            'template' => '<div class="detail-icon"><i class="fa fa-file-text fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                        ])->textInput(['placeholder' => $model->getAttributeLabel($value), 'class' => 'form-control floating-label required'])->label(false);
                    }
                    if (in_array($value, array('complaint_status'))) {
                        echo Yii::$app->dropdown->generalMaster('complaint_status', $model, $form, 'complaint_status', 'fa fa-exclamation-circle fa-1halfx text-muted', 'col-md-3');
                    }
                    if (in_array($value, array('spare_code'))) {
                        echo Html::hiddenInput('spare_type', $value_array[2], ['id' => 'reportsmodel-spare_type']);
                        $depends = 'reportsmodel-spare_type';
                        $model->spare_code = !empty($model->spare_code) && !is_array($model->spare_code) ? array_filter(explode(',', $model->spare_code)) : $model->spare_code;
                        echo Yii::$app->dropdown->machineSpare($model, $form, $depends, 'spare_code', FALSE, TRUE, 'col-sm-6', 'fa fa-cogs fa-1halfx text-muted', 'Select Spares', '', TRUE);
                    }
                    if (in_array($value, array('machine_sr_no'))) {
                        if (isset($value_array[2])) {
                            $depends = 'reportsmodel-' . $value_array[2];
                            $model->machine_sr_no = !empty($model->machine_sr_no) && !is_array($model->machine_sr_no) ? array_filter(explode(',', $model->machine_sr_no)) : $model->machine_sr_no;
                            echo Yii::$app->dropdown->machineSrNo($model, $form, $depends, 'machine_sr_no', FALSE, TRUE, 'col-sm-6', 'fa fa-cogs fa-1halfx text-muted', 'Select Sr No', '', TRUE);
                        }
                    }
                }

                if (isset($data['report_type'])) {
                    echo $form->field($model, 'report_type', ['options' => ['class' => 'form-group col-sm-3'], 'template' => '<div class="detail-icon"><i class="gi gi-globe_af fa-1halfx text-muted"></i></div>{input}{error}{hint}'])->dropDownList($data['report_type'], ['prompt' => Yii::t('app', 'Select Type')])->label(false);
                }
                ?>

                <div class="col-sm-12 mt25">
                    <?php
                    if ($param && (!isset($data['submit_btn']) || $data['submit_btn'])) {
                        echo GhostHtml::submitButton(Yii::t('app', 'Generate'), ['class' => 'btn btn-primary apply-shortcut', 'name' => 'submit_mis', 'value' => 'html', 'id' => 'html']);
                    }
                    ?>
                </div>
            </div>
            <?php if (!empty($result) && (!isset($data['submit_btn']) || $data['submit_btn'])) { ?>

                <div class="panel-footer shortcut-main report-actions" shortcut="true" display_shortcut="false" hilight_shortcut="false">
                    <?php
                    $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'collapse', 'data-target' => '#panel1', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success', 'title' => Yii::t('app', 'Search')];
                    echo GhostHtml::a_alert('<i class="fa fa-search"></i>', ['#'], $options)
                    ?>
                </div>
            <?php } ?>
            <?php
            if (!empty($result) && !is_array($result)) {
                echo "<b><p class='text-center mt22'>" . $result . "</p></b>";
            } else if (!empty($result)) {
                $attr = [];
                ?>
                <div class="mt20 set_report_grid">
                    <?php
                    foreach ($result[0] as $att => $value) {
                        $attr_arr = [];
                        if (!isset($data['select_only']) || !in_array($att, $data['select_only'])) {
                            $attr_arr = [];
                            $attr_arr['attribute'] = $att;
                            $attr[] = $attr_arr;
                        }
                    }

//                    foreach ($result[0] as $att => $value) {
//                        $attr_arr = [];
//                        $attr_arr['attribute'] = $att;
//                        $attr[] = $attr_arr;
//                    }
                    $options = [];
                    $options['id'] = 'mis-report-list';
                    $options['attributes'] = $attr;
                    $options['active_column'] = false;
                    if (isset($data['view']) && !empty($data['view'])) {
                        $url_data = [];
                        $url_data['url'] = $data['view_url'];
                        $url_data['params'] = !empty($data['search_params']) ? $data['search_params'] : [];
                        $action = [];
                        $action = function($url, $spmodel) use ($url_data, $model) {
                            $url_option = [];
                            $url_option[] = $url_data['url'];
                            if (!empty($url_data['params'])) {
                                foreach ($url_data['params'] as $param) {
                                    $url_option[$param] = !empty($spmodel[$param]) ? $spmodel[$param] : (!empty($model->{$param}) ? $model->{$param} : '');
                                }
                            }
                            return GhostHtml::a('<i class="fa fa-eye"></i>', $url_option, []);
                        };
                        $options['actions']['detail_view'] = $action;
                    }
                    $grid_option = $options;



//                    $grid_option = [
//                        'id' => 'mis-report-list',
//                        'attributes' => $attr,
//                        'active_column' => false,
//                    ];
                    var_dump($dataProvider);
                    die;
                    echo yii\grid\GridView::widget([
                        'id' => 'my-grid',
                        'dataProvider' => $dataProvider,
                        'columns' => $attr
                    ]);

                    //  Yii::$app->grid->bind($dataProvider, $model, $grid_option, ['index']);
                    ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</div>       
<?php ActiveForm::end(); ?>