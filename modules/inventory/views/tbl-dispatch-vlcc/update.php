<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Dispatch VLCC');
$this->params['backUrl'] = Url::to(['/installation/tbl-installation/index']);

echo $this->render('_update_form', [
    'model' => $model,
    'dataProvider' => $dataProvider,
    'detailModel' => $detailModel,
    'editable' => $editable,
    'instDetailModel' => $instDetailModel,
])
?>