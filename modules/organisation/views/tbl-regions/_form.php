<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */
/* @var $form yii\widgets\ActiveForm */

$btn = $type == 'create' ? "Create" : "Update";
$class = $type == 'create' ? '' : 'none-pointer-event';
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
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
                                        'errorOptions' => ['class' => 'help-block'],
                                        'options' => ['class' => 'form-group col-md-12'],
                                    ],
                        ]);
                        ?>
                        <div class="form clearfix">


                            <div class="multi form-group col-md-12 ">

                                <?php
//                                    $form->field($model, 'region_code', ['options' => ['class' => 'col-md-3'],
//                                        'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
//                                    ])->textInput(['placeholder' => $model->getAttributeLabel('region_code'), 'class' => 'form-control floating-label required', 'readonly' => $readonly])
//                                    
                                ?>

                                <?=
                                $form->field($model, 'region_name', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-google_maps fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('region_name'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Yii::$app->dropdown->dropdown('states', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3 ' . $class, $model->getAttributeLabel('state_code'), $readonly, 'state_code'); ?>
                                <?php Yii::$app->dropdown->depend_dropdown('district', $model, $form, 'tblregions-state_code', 'form-group col-md-3', false, 'district_code', 'tblregions-state_code', $readonly); ?>
                                <?= Html::hiddenInput('branch_code', 228, ['id' => 'branch_code']); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'branch_code', 'form-group col-md-3', FALSE, 'org_master_code', '', $readonly, '', 'Select Branch'); ?>

                            </div>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                    ?>
                                    <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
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









