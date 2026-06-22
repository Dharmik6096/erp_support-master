<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$title = Yii::$app->label->title($type, 'Permission');
$btn = $type == 'create' ? "Create" : "Update";
$this->title = Yii::t('app', $title);
?>
<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div class="panel-body">
                <div class="row">  
                    <div class="col-md-12">
                        <?php
                        $form = ActiveForm::begin([
                                    'id' => 'permission-form',
                                    'validateOnBlur' => false,
                                ])
                        ?>
                        <div class="multi form-group col-md-12 ">  
                            <?=
                            $form->field($model, 'name', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('name'), 'class' => 'form-control floating-label required', 'maxlength' => 64])
                            ?>

                            <?php /* $form->field($model, 'name')->textInput(['maxlength' => 64]) */ ?>
                            
                            <?=
                            $form->field($model, 'description', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="fa fa-pencil-square-o fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('description'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autofocus' => $model->isNewRecord ? true : false])
                            ?>
                            <?php /* $form->field($model, 'description')->textInput(['maxlength' => 255, 'autofocus' => $model->isNewRecord ? true : false]) */ ?>

                            <?= Yii::$app->dropdown->dropdown('permission_group', $model, $form, 'fa fa-group fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('group_code'), false, 'group_code'); ?>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12 top-bottom-15 padding-50">
                                <?=
                                Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                ?>                                
                                <?= Yii::$app->controls->reset(); ?>
                            </div>
                        </div>

                        <?php ActiveForm::end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>