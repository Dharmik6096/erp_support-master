<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblProject */
/* @var $form yii\widgets\ActiveForm */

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
//                                        'action' => ['create'],
                                        'validateOnBlur' => true,
//                                        'enableAjaxValidation' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block '],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">
                                <div class="multi form-group col-md-12 ">
                                    <?=
                                    $form->field($model, 'leave_status', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->dropDownList(array("1" => "Accept", "0" => "Reject"), ['prompt' => 'Select ' . $model->getAttributeLabel('leave_status'),]);
                                    ?>

                                    <?=
                                    $form->field($model, 'reject_reason', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->textInput(['placeholder' => $model->getAttributeLabel('reject_reason'), 'class' => 'form-control floating-label required'])
                                    ?>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12 top-bottom-15 padding-50">
                                        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                        <?=
                                        Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                        ?>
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