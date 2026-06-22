<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="job-master-form">
    <div id="accordion" class="panel-group">
        <div class="panel">
            <div style="">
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
                                <?= Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-3 disabled', $model->getAttributeLabel('project_code'), false, 'project_code', true); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('company', $model, $form, 'tblpmsmaster-project_code', 'form-group col-md-3', false, 'company_code', 'tblpmsmaster-project_code'); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'tblpmsmaster-company_code', 'form-group col-md-3', false, 'party_code', 'tblpmsmaster-company_code'); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('plant', $model, $form, 'tblpmsmaster-party_code', 'form-group col-md-3', false, 'plant_code', 'tblpmsmaster-party_code'); ?>
                                <?= Yii::$app->dropdown->depend_dropdown('mcc', $model, $form, 'tblpmsmaster-plant_code', 'form-group col-md-3', false, 'mcc_code'); ?>
                                <?=
                                $form->field($model, 'other1', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="gi gi-globe_af fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('other1'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?= Yii::$app->dropdown->depend_dropdown('location', $model, $form, 'tblpmsmaster-project_code', 'form-group col-md-3', false, 'location_code', 'tblpmsmaster-project_code', FALSE, 'gi gi-google_maps fa-1halfx text-muted'); ?>
                                <?=
                                $form->field($model, 'vlcc_name', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_name'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'vlcc_code', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('vlcc_code'), 'class' => 'form-control floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'pms_datetime', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon "><i class="fa fa-building fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('pms_datetime'), 'class' => 'form-control floating-label required', 'readonly' => true])
                                ?>
                                <?=
                                $form->field($model, 'contact_person', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person'), 'class' => 'form-control multi_email floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'contact_person_no', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-earphone fa-1halfx  text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('contact_person_no'), 'class' => 'form-control multi_email floating-label required'])
                                ?>
                                <?=
                                $form->field($model, 'pms_remarks', ['options' => ['class' => 'col-md-3'],
                                    'template' => '<div class="detail-icon"><i class="gi gi-file fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                ])->textInput(['placeholder' => $model->getAttributeLabel('pms_remarks'), 'class' => 'form-control multi_email floating-label required'])
                                ?>

                            </div>                          
                            <div class="clearfix"></div>
                            <div class="block shadow-z-1 paddingview  hide_search_filter trip_detail_grid hide_kv-panel-before kartik-grid-view-form-fields">
                                <div class="block-title">
                                    <h1>PMS Details</h1>
                                </div>
                                <div class="">
                                    <div class="hide_date_picker_icon">
                                        <?php
                                        $attribute = [
                                                ['attribute' => 'machine_name',
                                                'format' => 'raw',
                                                'value' => function ($model, $key, $index) use ($form) {
                                                    return $form->field($model, '[' . $index . ']machine_name')->textInput(['value' => $model->machine_name, 'class' => 'form-control', 'readonly' => true])->label(FALSE);
                                                },
                                            ],
                                                ['attribute' => 'machine_sr_no',
                                                'format' => 'raw',
                                                'value' => function ($model, $key, $index) use ($form) {
                                                    $readonly = (($model->machine_name == 'Other') || ($model->machine_name == 'Solar Controller')) ? true : false;
                                                    $class = $readonly == FALSE ? '' : ' none-pointer-event';
                                                    return $form->field($model, '[' . $index . ']machine_sr_no')->textInput(['value' => $model->machine_sr_no, 'class' => 'form-control' . $class, 'disabled' => $readonly])->label(FALSE);
                                                },
                                            ],
                                        ];

                                        $grid_option = [
                                            'id' => 'pms-grid',
                                            'attributes' => $attribute,
                                            'active_column' => false,
                                        ];
                                        Yii::$app->grid->bind($pmsdataProvider, $model, $grid_option, FALSE, FALSE, FALSE);
                                        ?>
                                        <div class="form-group">
                                            <?=
                                            Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-primary', 'value' => 'update', 'name' => 'update'])
                                            ?>
                                            <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
                                        </div>
                                    </div>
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

