<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Installation');
$this->params['backUrl'] = Url::to(['/installation/tbl-installation/index']);

echo $this->render('_update_form', [
    'model' => $model, 'dataProvider' => $dataProvider, 'miscdataProvider' => $miscdataProvider,
    'instDetailModel' => $instDetailModel, 'editable' => $editable
])
?>
