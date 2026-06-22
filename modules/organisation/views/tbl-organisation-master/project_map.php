<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use app\modules\organisation\models\TblLocations;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Project Group Mapping');
$this->params['backUrl'] = Url::to(['index']);
$title = 'Company: ' . Yii::$app->general->getforeignkey($model->orgMasterCode, 'organisation_name');
?>

<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="block-title">
                <h1><?= $title ?></h1>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="">
                <span id="show-only-selected-routes" class="btn btn-primary">
                    <i class="fa fa-minus"></i> Show only selected
                </span>
                <span id="show-all-routes" class="btn btn-primary hide">
                    <i class="fa fa-plus"></i> Show all
                </span>
            </div>
        </div>
        <?php
        $form = ActiveForm::begin([
//                  'action' => ['create'],
                    'validateOnBlur' => true,
//                  'enableAjaxValidation' => true,
                    'errorCssClass' => 'error',
                    'fieldConfig' => [
                        'errorOptions' => ['class' => 'help-block animation-pullUp'],
                        'options' => ['class' => 'form-group col-md-12'],
                    ],
        ]);
        ?>
        <?php echo $form->errorSummary($model); ?>
        <div class="row">
            <div class="col-sm-12">
                <?php
                echo $form->field($model, 'project_group_code')->checkboxList(
                        $projectGroupData, [
                    'id' => 'routes-list',
                    'item' =>
                    function ($index, $label, $name, $checked, $value) use ($mappedRecords, $toAssign, $model) {
                        $finalArray = array_merge($mappedRecords, $toAssign);
                        $checked = in_array((string) $value, $finalArray, true);
                        $disabled = in_array((string) $value, $mappedRecords, true);
                        $projectCode = $model->getProjectCode($value);
                        if (!empty($projectCode)) {
                            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'locations', 'class' => 'product-del pull-right'];
                            $btn = GhostHtml::a('<i class="gi gi-google_maps"></i>', ['/organisation/tbl-project/location-map', 'id' => $projectCode, 'backUrl' => '/organisation/tbl-organisation-master/project-group-mapping', 'org_master_code' => $model->org_master_code], $options);
                            $label = $label . $btn;
                        }
                        return "<div class='col-sm-3 dcs-checklist'><div class='check-box'>" . Html::checkbox($name, $checked, [
                                    'value' => $value,
                                    'label' => $label,
                                    'labelOptions' => [
                                        'class' => 'select2-container',
                                    ],
                                    'class' => 'route-checkbox',
                                    'disabled' => $disabled
                                ]) . "</div></div>";
                    },])->label(false);
                        ?>
                    </div>

                    <div class="clearfix"></div>
                    <div class="col-sm-12 mt20 shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">
                        <div class="form-group">                    
                            <?=
                            Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary'])
                            ?>
                            <?=
                            Html::resetButton(Yii::t('app', 'reset'), ['class' => 'btn btn-primary'])
                            ?>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>


        <?php
        $js = <<<JS

var routeCheckboxes = $('.route-checkbox');
var routeText = $('.dcs-checklist');

// For checked routes
var backgroundColor = '#D6FFDE';
function showAllRoutesBack() {
	$('.dcs-checklist').each(function(){
		$(this).removeClass('hide');
	});
}


// Highlight selected checkboxes
routeCheckboxes.each(function(){
	var _t = $(this);

	if ( _t.is(':checked') )
	{
		_t.closest('label').css('background', backgroundColor);
	}
});

// Change background on check/uncheck
routeCheckboxes.on('change', function(){
	var _t = $(this);

	if ( _t.is(':checked') )
	{
		_t.closest('label').css('background', backgroundColor);
	}
	else
	{
		_t.closest('label').css('background', 'none');
	}
});


// Hide on not selected routes
$('#show-only-selected-routes').on('click', function(){
	$(this).addClass('hide');
	$('#show-all-routes').removeClass('hide');

	routeCheckboxes.each(function(){
		var _t = $(this);

		if ( ! _t.is(':checked') )
		{
			_t.closest('.dcs-checklist').addClass('hide');
		}
	});
});

// Show all routes back
$('#show-all-routes').on('click', function(){
	$(this).addClass('hide');
	$('#show-only-selected-routes').removeClass('hide');

	showAllRoutesBack();
});

JS;

        $this->registerJs($js);
        ?>


