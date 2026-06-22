<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$title = Yii::$app->label->title($type, 'permission group');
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
                                    'id' => 'auth-item-group-form',
                                    'validateOnBlur' => false,
                        ]);
                        ?>

                        <div class="multi form-group col-md-12 ">

                            <?=
                            $form->field($model, 'code', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('code'), 'class' => 'form-control floating-label required', 'maxlength' => 64])
                            ?>
                            <?php /* $form->field($model, 'code')->textInput(['maxlength' => 64]) */ ?>

                            <?=
                            $form->field($model, 'name', ['options' => ['class' => 'col-md-3'],
                                'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                            ])->textInput(['placeholder' => $model->getAttributeLabel('name'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autofocus' => $model->isNewRecord ? true : false])
                            ?>
                            <?php /* $form->field($model, 'name')->textInput(['maxlength' => 255, 'autofocus' => $model->isNewRecord ? true : false]) */ ?>

                        </div>
                        <div class="form-group">
                            <div class="col-md-12 top-bottom-15 padding-50">
                                <?=
                                Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                ?>
                                <?= Yii::$app->controls->reset(); ?>
                            </div>
                        </div>


                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
