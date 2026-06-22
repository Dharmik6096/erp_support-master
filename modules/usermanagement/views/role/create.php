<?php

use yii\helpers\Url;

$this->title = Yii::$app->label->title('create', 'Role');
$this->params['backUrl'] = Url::to(['/usermanagement/role/index']);
?>
<?=

$this->render('_form', [
    'model' => $model, 'type' => 'create'
])
?>