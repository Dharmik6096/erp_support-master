<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\components\GeneralFunctions;
use yii\web\View;
use kartik\depdrop\DepDrop;
use kartik\date\DatePicker;
use webvimark\modules\UserManagement\models\User;
use app\modules\general\models\TblGeneralMaster;

//$class = $type == 'create' ? "panel-collapse collapse" : "";
//$id = $type == 'create' ? "collapseOne" : "";
?>
<!--<a class="btn btn-fab btn-raised btn-danger add myButton bottom-right" href="javascript:void(0)" data-target="#collapseOne" data-toggle="collapse">
    <i class="mdi-content-add" id="arrow"></i>
</a>-->
<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="panel-collapse collapse" id="collapseOne" style="">
                <div class="panel-body">
                    <div class="row">  
                        <div class="col-md-12">
                            <?php
                            $form = ActiveForm::begin([
                                        'action' => ['create', 'complaint_code' => $model->complaint_code, 'complaint_detail_code' => $model->complaint_detail_code],
                                        'validateOnBlur' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block animation-pullUp'],
                                            'options' => ['class' => 'form-group col-xs-12'],
                                        ],
                            ]);
                            ?>
                            <div class="row">
                                <div class="form">
                                    <?= Html::activeHiddenInput($model, 'complaint_code'); ?>
                                    <?= Html::activeHiddenInput($model, 'complaint_detail_code'); ?>
                                    <div class="multi form-group col-xs-12">
                                        <?= Yii::$app->dropdown->generalMaster('complaint_status', $model, $form, 'complaint_status', 'gi gi-user fa-1halfx text-muted', 'col-md-6'); ?>
                                        <?=
                                        $form->field($model, 'status_datetime', ['options' => ['class' => 'col-md-6']])->widget(DatePicker::classname(), [

                                            'options' => ['placeholder' => 'Status Datetime'],
                                            'pluginOptions' => [
                                                'autoclose' => true,
                                                'format' => 'yyyy-mm-dd',
                                                'label' => false,
                                            ]
                                        ])->label(false);
                                        ?>    
                                    </div>
                                    <div class="multi form-group col-xs-12">
                                        <?= Yii::$app->dropdown->generalMaster('warranty_status', $model, $form, 'warranty_status', 'fa fa-sun-o fa-1halfx text-muted', 'col-md-6'); ?>                                   
                                        <?= Yii::$app->dropdown->dropdown('user', $model, $form, 'fa fa-cog fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('user_code'), false, 'user_code'); ?>

                                    </div>
                                    <div class="multi form-group col-xs-12">

                                        <?=
                                        $form->field($model, 'is_spare_required', ['options' => ['class' => 'col-md-6'], 'template' => '<div class="detail-icon"><i class="gi gi-settings fa-1halfx text-muted"></i></div><div class="form-control-wrapper">{label}{input}{error}{hint}</div>'
                                        ])->radioList([1 => 'Yes', 0 => 'No'])->label('Is spare required?');
                                        ?>  

                                        <?= $form->field($model, 'is_spare_changed', ['options' => ['class' => 'col-md-6'], 'template' => '<div class="detail-icon"><i class="gi gi-settings fa-1halfx text-muted"></i></div><div class="form-control-wrapper">{label}{input}{error}{hint}</div>'])->radioList([1 => 'Yes', 0 => 'No'])->label('Is spare changed?'); ?>  

                                    </div>

                                    <div class="multi form-group col-xs-12">
                                        <?= Yii::$app->dropdown->generalMaster('machine_type', $model, $form, 'parent_item', 'fa fa-cog fa-1halfx text-muted'); ?>

                                        <?php // Yii::$app->dropdown->generalMaster('spare_type', $model, $form, 'spare_item', 'fa fa-cogs fa-1halfx text-muted');  ?>


                                        <?=
                                                $form->field($model, 'spare_item', ['options' => ['class' => 'col-md-6'],
                                                    'template' => '<div class="detail-icon"><i class="fa fa-cogs fa-1halfx text-muted"></i></div>{input}{error}{hint}'])
                                                ->widget(DepDrop::classname(), [
                                                    'data' => [$model->spare_item => $model->spare_item],
                                                    'pluginOptions' => [
                                                        'depends' => ['tblcomplaintactivity-parent_item'],
                                                        'placeholder' => Yii::t('app', 'Spare Item'),
                                                        'initialize' => true,
                                                        'url' => Url::to(['/complaint/tbl-complaint-activity/get-spares'])
                                                    ]
                                                ])->label(false);
                                        ?>
                                    </div>
                                    <div class="multi form-group col-xs-12">
                                        <?=
                                        $form->field($model, 'old_sr_no', ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('old_sr_no'), 'class' => 'form-control floating-label required'])
                                        ?>

                                        <?=
                                        $form->field($model, 'new_sr_no', ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('new_sr_no'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                    <div class="multi form-group col-xs-12">
                                        <?=
                                        $form->field($model, 'complaint_remarks', [
                                            'template' => '<div class="detail-icon"><i class="fa fa-comments-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('complaint_remarks'), 'class' => 'form-control floating-label required'])
                                        ?>
                                        <?=
                                        $form->field($model, 'spare_detail', [
                                            'template' => '<div class="detail-icon"><i class="gi mdi-editor-border-color fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel('spare_detail'), 'class' => 'form-control floating-label required'])
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12 top-bottom-15 padding-50">
                                            <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                            <?= Html::submitButton(Yii::t('app', 'Create'), ['class' => 'btn btn-effect-ripple btn-raised btn-primary']) ?>
                                        </div>
                                    </div>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
