<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="block panel shadow-z-1 paddingview panel-default panel-grid panel-main hide_search_filter">

    <div class="block-title mb0"><h2><?= Html::encode($this->title) ?></h2></div>

    <div class="panel-body pd0">
        <div class="report-area">
                <?php
                $form = ActiveForm::begin(['options' => [
                                'id' => 'report-form',
                                'field-class' => 'form-group col-sm-3'
                            ],
                            'method' => 'get',
                            'validateOnBlur' => FALSE,
                ]);
                ?>    
                <?=
                $form->field($model, 'sr_no', ['options' => ['class' => 'col-md-3'],
                    'template' => '<div class="detail-icon "><i class="gi gi-package fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                ])->textInput(['placeholder' => $model->getAttributeLabel('sr_no'), 'class' => 'form-control floating-label required'])
                ?>              

                <div class="col-sm-12 mt25">
                    <?php
                    echo GhostHtml::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary apply-shortcut', 'name' => 'submit_general_sr_no', 'value' => 'html', 'id' => 'html']);
                    ?>
                </div>
        </div>
    </div>
</div>       
<?php ActiveForm::end(); ?>
