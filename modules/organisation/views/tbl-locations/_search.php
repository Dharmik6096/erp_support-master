<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\usermanagement\components\GhostHtml;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocationsSearch */
/* @var $form yii\widgets\ActiveForm */
?>


<?php

$form = ActiveForm::begin([
            'action' => $action,
            'method' => 'get',
        ]);
?>

<?= Yii::$app->dropdown->dropdown('region', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-3', $model->getAttributeLabel('region_code'), false, 'region_code',TRUE); ?>

<?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search mt20 ml15']) ?>

<?php ActiveForm::end(); ?>

