<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\components\GeneralFunctions;
use yii\web\View;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;

//$class = $type == 'create' ? "panel-collapse collapse" : "";
$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
?>
<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="<?= $class ?>" id="<?= $id ?>" style="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">

                            <?php
                            $form = ActiveForm::begin([
                                        'validateOnBlur' => false,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>

                            <div class="multi form-group col-md-12">
                                <div class="col-sm-3">                                  
                                    <?= Yii::$app->controls->date($model, $form, 'date', 'form-control-wrapper form-group col-md-6', TRUE, false, FALSE, false, false, false, $model->getAttributeLabel('date'), date('d-m-Y', strtotime("-1 days"))); ?>
                                </div>                             
                                <?= Yii::$app->controls->maskInput($model, $form, 'in_time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('in_time')); ?>
                                <?= Yii::$app->controls->maskInput($model, $form, 'out_time', 'col-md-1 pl0', '99:99', false, $model->getAttributeLabel('out_time')); ?>

                                <?= Html::hiddenInput('org_master_code', 228, ['id' => 'org_master_code']); ?>
                                <?= Html::hiddenInput('emp_code', true, ['id' => 'tblemployeeattendence-employee_code']); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'org_master_code', 'form-group col-md-3', FALSE, 'branch_code', '', false, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch'); ?>
                                <?= Yii::$app->dropdown->orgUser($model, $form, 'tblemployeeattendance-branch_code,tblemployeeattendence-employee_code', 'employee_code', false, false, 'form-group col-sm-3', 'fa fa-user fa-1halfx text-muted', 'Select User', true); ?>
                                <?=
                                $form->field($model, 'remarks', ['options' => ['class' => 'col-md-5'],
                                    'template' => '<div class="detail-icon"><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('remarks'), 'class' => 'form-control floating-label required'])
                                ?>

                            </div>

                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                    ?>
                                    <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                </div>
                            </div>

                            <?php //Pjax::end();     ?>
                            <?php ActiveForm::end(); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
