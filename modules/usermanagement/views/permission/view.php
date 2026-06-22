<?php

use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Settings for permission: ' . $item->description;
$this->params['backUrl'] = Url::to(['/usermanagement/permission/index']);
?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-center">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default">
            <div class="panel-heading header-border">
                ROUTES
                <?=
                Html::a(
                        'Refresh Routes (And Delete Unused)', ['refresh-routes', 'id' => $item->name, 'deleteUnused' => 1], [
                    'class' => 'btn btn-danger pull-right mt5',
                    'style' => 'margin-top:-5px; text-transform:none;',
                    'data-confirm' => 'Routes that are not exists in this application will be deleted. Do not recommended for application with "advanced" structure, because frontend and backend have they own set of routes.',
                        ]
                )
                ?>
                <?=
                Html::a(
                        'Refresh Routes', ['refresh-routes', 'id' => $item->name], [
                    'class' => 'btn btn-success pull-right mt5',
                    'style' => 'margin-top:-5px; text-transform:none;',
                        ]
                )
                ?>

            </div>
            <div class="panel-body">

                <?= Html::beginForm(['set-child-routes', 'id' => $item->name]) ?>

                <div class="row">

                    <?=
                    Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary'])
                    ?>


                    <div class="col-sm-8">
                        <input id="search-in-routes" autofocus="on" type="text" class="form-control input-sm floating-label required" placeholder="<?= 'Search route'; ?>">
                    </div>

                    <div class="btn-group">

                        <span id="show-only-selected-routes" class="btn btn-primary">
                            <i class="fa fa-minus"></i> Show only selected
                        </span>
                        <span id="show-all-routes" class="btn btn-primary hide">
                            <i class="fa fa-plus"></i> Show all
                        </span>
                    </div>
                </div>


                <?=
                Html::checkboxList(
                        'child_routes', ArrayHelper::map($childRoutes, 'name', 'name'), ArrayHelper::map($routes, 'name', 'name'), [
                    'id' => 'routes-list',
                    'separator' => '<div class="separator"></div>',
                    'item' => function($index, $label, $name, $checked, $value) {
                        return "<div class='check-box mt6'>" . Html::checkbox($name, $checked, [
                                    'value' => $value,
                                    'label' => '<span class="route-text">' . $label . '</span>',
                                    'labelOptions' => ['class' => 'route-label'],
                                    'class' => 'route-checkbox',
                                ]) . "</div>";
                    },
                                ]
                        )
                        ?>

                        <?=
                        Html::submitButton(Yii::t('app', 'Create'), ['class' => 'btn btn-primary'])
                        ?> 
                        <?= Yii::$app->controls->reset(); ?>
                        <?= Html::endForm() ?>

                    </div>
                </div>
            </div>
        </div>

        <?php
        $js = <<<JS

var routeCheckboxes = $('.route-checkbox');
var routeText = $('.route-text');

// For checked routes
var backgroundColor = '#D6FFDE';

function showAllRoutesBack() {
	$('#routes-list').find('.hide').each(function(){
		$(this).removeClass('hide');
	});
}

//Make tree-like structure by padding controllers and actions
routeText.each(function(){
	var _t = $(this);

	var chunks = _t.html().split('/').reverse();
	var margin = chunks.length * 40 - 40;

	if ( chunks[0] == '*' )
	{
		margin -= 40;
	}

	_t.closest('label').css('margin-left', margin);

});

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
			_t.closest('label').addClass('hide');
			_t.closest('div.separator').addClass('hide');
		}
	});
});

// Show all routes back
$('#show-all-routes').on('click', function(){
	$(this).addClass('hide');
	$('#show-only-selected-routes').removeClass('hide');

	showAllRoutesBack();
});

// Search in routes and hide not matched
$('#search-in-routes').on('change keyup', function(){
	var input = $(this);

	if ( input.val() == '' )
	{
		showAllRoutesBack();
		return;
	}

	routeText.each(function(){
		var _t = $(this);

		if ( _t.html().indexOf(input.val()) > -1 )
		{
			_t.closest('label').removeClass('hide');
			_t.closest('div.separator').removeClass('hide');
		}
		else
		{
			_t.closest('label').addClass('hide');
			_t.closest('div.separator').addClass('hide');
		}
	});
});

JS;

        $this->registerJs($js);
        ?>