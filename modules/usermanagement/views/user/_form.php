<?php

use webvimark\modules\UserManagement\models\User;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use webvimark\extensions\BootstrapSwitch\BootstrapSwitch;
use yii\web\View;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\User $model
 * @var yii\bootstrap\ActiveForm $form
 */
$class = $type == 'create' ? "" : "";
$btn = $type == 'create' ? "Create" : "Update";
$id = $type == 'create' ? "" : "";
$readonly = $type == 'create' ? false : true;
$mobile_readonly = ($model->vendor_type !== 'OTHER' && $type == 'edit') ? TRUE : FALSE;


//$title = Yii::$app->label->title($type, 'user');
//$button = Yii::$app->label->button($type);
//$this->title = Yii::t('app', $title);
$readOnly = false;
if (!$model->isNewRecord)
    $readOnly = true;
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
                                        'id' => 'user',
//		'layout'=>'horizontal',
                                        'validateOnBlur' => false,
                            ]);
                            ?>

                            <!--<div class="panel-body">-->
                            <!--<div class="panel-subheading">-->
                            <?php /* echo $form->errorSummary($model); */ ?>
                            <!--<div class="row">-->
                            <?php
//           echo $form->field($model->loadDefaultValues(), 'status', [ 'options' => ['class' => 'form-group col-sm-3',]])
//                ->dropDownList(User::getStatusList())
                            ?>
                            <div class="form clearfix">

                                <!--<?= $form->field($model, 'user_code', [ 'options' => ['class' => 'form-group col-sm-3',]])->textInput(['maxlength' => 255, 'autocomplete' => 'off', 'readOnly' => $readOnly]) ?>-->

                                <?=
                                $form->field($model, 'name', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('name'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off'])
                                ?>


                                <?=
                                $form->field($model, 'username', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('username'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off', 'readOnly' => $readOnly])
                                ?>

                                <?=
                                $form->field($model, 'email', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-envelope fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('email'), 'class' => 'form-control floating-label required', 'maxlength' => 255])
                                ?>
                                <?=
                                $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-phone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off', 'readonly' => $mobile_readonly])
                                ?>

                                <?php //if (User::hasPermission('editUserEmail')):   ?>
                                <?php //endif; ?>

                                <!--<div class="clearfix"></div>-->

                                <?php if ($type !== 'edit') { ?>
                                    <?=
                                    $form->field($model, 'password', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="	fa fa-eye-slash fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('password'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off'])
                                    ?>

                                    <?=
                                    $form->field($model, 'repeat_password', ['options' => ['class' => 'col-md-3'],
                                        'template' => '<div class="detail-icon "><i class="	fa fa-eye-slash fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                    ])->passwordInput(['placeholder' => $model->getAttributeLabel('repeat_password'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off'])
                                    ?>
                                <?php }; ?>


                                <?php // endif; ?>

                                <?php /*
                                  $form->field($model, 'mobile_no', ['options' => ['class' => 'col-md-3'],
                                  'template' => '<div class="detail-icon "><i class="fa fa-phone fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                  ])->passwordInput(['placeholder' => $model->getAttributeLabel('mobile_no'), 'class' => 'form-control floating-label required', 'maxlength' => 255, 'autocomplete' => 'off'])
                                 */ ?>

                                <div class="clearfix"></div>

                                <?php //  if ($model->isNewRecord):   ?>      
                                <?php
//                              echo $form->field($model, 'role', [ 'options' => ['class' => 'form-group col-sm-6',]])
//                              ->dropDownList(User::getAvailableRoles(), ['multiple' => 'multiple']);
                                ?>

                                <?php //  endif;   ?>

                                <?php //  Yii::$app->controls->active($model, $form);   ?>


                                <div class="form-group">
                                    <div class="col-md-12 top-bottom-15 padding-50">
                                        <?=
                                        Html::submitButton(Yii::t('app', $btn), ['class' => 'btn btn-primary'])
                                        ?>
                                        <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                    </div>
                                </div>

                                <!--<div class="panel-footer shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">-->
                                <?php /*
                                  <?= Yii::$app->controls->save($button, $model); ?>
                                  <?= Yii::$app->controls->reset(); ?>
                                  <?= Yii::$app->controls->cancel($model); */ ?>
                                <!--</div>-->

                                <?php ActiveForm::end(); ?>

                                <?php BootstrapSwitch::widget() ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>                
    </div>
</div>
