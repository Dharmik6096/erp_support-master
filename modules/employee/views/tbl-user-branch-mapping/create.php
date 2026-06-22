<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use app\modules\organisation\models\TblLocations;

$this->title = Yii::t('app', 'User Branch Mapping');
//$this->params['backUrl'] = is_array($backUrl) ? Url::to($backUrl) : Url::to([$backUrl]);
?>

<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="block-title">
                <h1><?= $this->title ?></h1>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="btn-group button-margin mt85 ml880">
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
                    'validateOnBlur' => true,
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
                echo $form->field($model, 'organization_code')->checkboxList(
                        $allBranch
                        , [
                    'id' => 'routes-list',
                    'item' =>
                    function ($index, $label, $name, $checked, $value) use ($empBranch, $userBranchMap) {
                        $checked = in_array((string) $value, $empBranch, true) || in_array((string) $value, $userBranchMap, true);
                        $disabled = in_array((string) $value, $empBranch, true) ? 'disabled_div' : '';
                        return "<div class='col-sm-3 dcs-checklist " . $disabled . "'><div class='check-box'>" . Html::checkbox($name, $checked, [
                                    'value' => $value,
                                    'label' => $label,
                                    'labelOptions' => [
                                        'class' => 'select2-container',
                                    ],
                                    'class' => 'route-checkbox'
                                ]) . "</div></div>";
                    },]
                )->label(false);
                ?>
            </div>
            <div class="clearfix"></div>
            <div class="col-sm-12 shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">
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


