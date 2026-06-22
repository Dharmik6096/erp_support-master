<?php

use yii\helpers\Url;

$this->title = Yii::t('app', 'Update PMS');
$this->params['backUrl'] = Url::to(['/pms/tbl-pms-master/index']);

echo $this->render('_update_form', [
    'model' => $model,
    'pmsdataProvider' => $pmsdataProvider
])
?>
