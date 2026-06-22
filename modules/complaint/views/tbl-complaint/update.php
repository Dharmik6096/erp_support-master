<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Update Complaint');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/index']);

echo $this->render('_update_form', [
    'model' => $model, 'dataProvider' => $dataProvider, 'past_update' => $past_update, 'editable' => $editable,
])
?>
