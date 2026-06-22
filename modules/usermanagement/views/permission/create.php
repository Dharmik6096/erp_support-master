<?php

use yii\helpers\Url;

$this->title = Yii::$app->label->title('create', 'Permission');
$this->params['backUrl'] = Url::to(['/usermanagement/permission/index']);
?>
<?=

$this->render('_form', [
    'model' => $model, 'type' => 'create'
])
?>