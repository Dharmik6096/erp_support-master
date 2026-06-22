<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
use yii\web\View;

//$this->title = Yii::$app->label->title('view', 'Reports');
$this->title = Yii::t('app', isset($data['title']) ? $data['title'] : '');
$inclass = !empty($result) ? '' : 'in';
$model->p_from_date = empty($model->p_from_date) ? date('d-m-Y') : $model->p_from_date;
$model->p_to_date = empty($model->p_to_date) ? date('d-m-Y') : $model->p_to_date;
?>
<div class="block panel shadow-z-1 paddingview panel-default panel-grid panel-main hide_search_filter">

    <div class="block-title mb0"><h2><?= Html::encode($this->title) ?></h2></div>
    <div class="panel-body">
        <?php
        $form = ActiveForm::begin(['options' => [
                        'id' => 'report-form',
                        'field-class' => 'form-group col-sm-3'
                    ], 'validateOnBlur' => FALSE,
        ]);
        ?>    
        <div class="report-area">
            <div class="table-responsive mt10 panel-collapse collapse <?= $inclass ?>" id="panel1">
                <?php
                $param = isset($data['param']) ? explode(',', $data['param']) : [];
                foreach ($param as $key => $value) {
                    $value_array = explode(':', $value);
                    $value = $value_array[0];
                    if (in_array($value, array('p_project_code'))) {
                        Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('project_code'), false, $value);
                    }
                    if (in_array($value, array('p_company_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('company', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }
                    if (in_array($value, array('p_party_code'))) {
                        if (isset($value_array[1])) {
                            $depends = 'reportsmodel-' . $value_array[1];
                            Yii::$app->dropdown->depend_dropdown('party', $model, $form, $depends, 'form-group col-md-3', false, $value, $depends);
                        }
                    }
                    if (isset($value_array[1]) && $value_array[1] == 'string') {
                        ?>
                        <div class="col-sm-3">
                            <?php
                            echo Yii::$app->controls->date($model, $form, $value, 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, true);
                            ?>
                        </div>    
                        <?php
                    }
                    if (in_array($value, array('user_code'))) {
                        if (isset($value_array[1])) {
                            echo Html::hiddenInput('emp_code', true, ['id' => 'reportsmodel-employee_code']);
                            $depends = 'reportsmodel-' . $value_array[1] . ',' . 'reportsmodel-employee_code';
                            echo Yii::$app->dropdown->orgUser($model, $form, $depends, 'user_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User');
                        }
                    }
                    if (in_array($value, array('org_master_code')) || in_array($value, array('p_org_master_code'))) {
                        echo Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']);
                        echo Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', false, $value, '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch');
                    }
                    if (isset($value_array[1]) && $value_array[1] == 'static_drop' && isset($value_array[2])) {
                        $flag = $value_array[2];
                        ?>
                        <?= Yii::$app->dropdown->dropdownStatic($flag, $model, $form, 'form-group col-sm-3', false, false, $value, false); ?>
                        <?php
                    }
                    if (in_array($value, array('p_trip_party'))) {
                        echo Html::hiddenInput('changeOrgDropdown', true, ['id' => 'changeOrgDropdown']);
                        echo Yii::$app->dropdown->partyList($model, $form, 'changeOrgDropdown', $value, false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select Organization', true);
                    }
                    if (in_array($value, array('p_product_code'))) {
                        echo Yii::$app->dropdown->generalMaster('machine_type', $model, $form, $value, 'fa fa-cog fa-1halfx text-muted', 'col-md-3', false, 'Product','master_code', '', FALSE, '', '', '', false, '', FALSE,'', '',true, true);
                    }
                }
                if (isset($data['report_type'])) {
                    echo $form->field($model, 'report_type', ['options' => ['class' => 'form-group col-sm-3'], 'template' => '<div class="detail-icon"><i class="gi  gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'])->dropDownList($data['report_type'], ['prompt' => Yii::t('app', 'Select Type')])->label(false);
                }
                if (isset($data['report_type2'])) {
                    echo $form->field($model, 'report_type2', ['options' => ['class' => 'form-group col-sm-3'], 'template' => '<div class="detail-icon"><i class="gi  gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'])->dropDownList($data['report_type2'], ['prompt' => Yii::t('app', 'Select Type Two')])->label(false);
                }
                ?>

                <!--            <div class="clearfix"></div>-->
                <div class="col-sm-12 mt25">
                    <?php
                    if ($param) {
                        echo GhostHtml::submitButton(Yii::t('app', 'Generate'), ['class' => 'btn btn-primary apply-shortcut', 'name' => 'submit_jasper', 'value' => 'html', 'id' => 'html']);
                    }
                    ?>
                </div>
            </div>
            <?php if ($result != '') { ?>

                <div class="panel-footer shortcut-main report-actions" shortcut="true" display_shortcut="false" hilight_shortcut="false">
                    <?php
                    $options = ['title' => Yii::t('app', 'View'), 'data-toggle' => 'collapse', 'data-target' => '#panel1', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success', 'title' => Yii::t('app', 'Search')];
                    echo GhostHtml::a_alert('<i class="fa fa-search"></i>', ['#'], $options)
                    ?>
                    <?= GhostHtml::submitButton('<i class="text-white fa fa-file-pdf-o"></i>', ['title' => Yii::t('app', 'PDF'), 'class' => 'btn ml5 btn-effect-ripple btn-fab btn-fab-xs btn-primary apply-shortcut', 'name' => 'submit_jasper', 'value' => 'pdf', 'id' => 'pdf']); ?>
                    <?php // GhostHtml::submitButton('<i class="fa fa-file-code-o"></i>', ['class' => 'btn btn-default apply-shortcut', 'name' => 'submit', 'value' => 'csv', 'id' => 'csv', 'title' => Yii::t('app', 'csv')]); ?>
                    <?= GhostHtml::submitButton('<i class="fa fa-file-excel-o"></i>', ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger ml5 apply-shortcut', 'name' => 'submit_jasper', 'value' => 'xls', 'id' => 'xls', 'title' => Yii::t('app', 'Excel')]); ?>
                </div>
            <?php } ?>
        </div>
        <?php ActiveForm::end(); ?>
        <?php if ($result != '') { ?>
            <div class="report-grid mt20">
                <?php echo $result; ?>
            </div>

        <?php }
        ?>
    </div>
</div>            
