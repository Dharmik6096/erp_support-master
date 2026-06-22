<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use kartik\depdrop\DepDrop;
use yii\captcha\Captcha;
use yii\helpers\Url;

$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$diableDiv = $type == 'update' ? 'disabled_div' : '';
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
                                        'validateOnBlur' => true,
                                        'errorCssClass' => 'error',
                                        'fieldConfig' => [
                                            'errorOptions' => ['class' => 'help-block'],
                                            'options' => ['class' => 'form-group col-md-12'],
                                        ],
                            ]);
                            ?>
                            <div class="form clearfix">
                                <div class="multi form-group col-md-12">
                                    
                                    <?= Yii::$app->dropdown->dropdown('role', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('role_name'), false, 'role_name', false); ?>
                                    
                                    <?php
                                    echo Html::hiddenInput('spare_type', 'spare_type', ['id' => 'spare_type']);
                                    echo Html::hiddenInput('machine_type', 'machine_type', ['id' => 'machine_type']);
                                    echo Html::hiddenInput('role_mapping', false, ['id' => 'role_mapping']);
                                    $depends = 'spare_type,machine_type,role_mapping';
                                        echo Yii::$app->dropdown->machineSpare($model, $form, $depends, 'product_code', FALSE, TRUE, 'col-sm-8', 'fa fa-cogs fa-1halfx text-muted', 'Select Product', '', TRUE);
                                    ?>
                                </div>
                               
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 top-bottom-15 padding-50">
                                    <?=
                                    Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary', 'id' => 'submit_btn'])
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
