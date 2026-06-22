<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Registrations');
$this->params['backUrl'] = Url::to(['/inventory/tbl-dispatch-vlcc-temp/index']);

echo $this->render('_form', [
    'model' => $model, 'dataProvider' => $dataProvider,
    'dispdetailModel' => $dispdetailModel,
])
?>
