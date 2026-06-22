<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use kartik\depdrop\DepDrop;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Allow Without Serial No.');
$this->params['backUrl'] = Url::to(['/organisation/tbl-organisation-master/party-permission-list']);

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
                                    <div class="row">
                                        <?= Yii::$app->dropdown->orgDropdown($model, $form, 'party_code', 'Select Party', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-3', false, FALSE, 'ORGANIZATION_TYPE', 'PARTY'); ?>
                                        <div class="col-sm-3 mt20 disabled_div">
                                            <?= $form->field($model, 'is_allow_without_sr_no')->checkbox(['class' => 'col-sm-3 ml15 mt25 ' ,'label' => '<span class="ml15">'.$model->getAttributeLabel('is_allow_without_sr_no').'</span>']);?>
                                        </div>
                                    </div>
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