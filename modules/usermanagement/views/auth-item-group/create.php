<?php
use yii\helpers\Url;

$this->title = Yii::$app->label->title('create', 'Permission group');
$this->params['backUrl'] = Url::to(['/usermanagement/auth-item-group/index']);
?>
<?=
$this->render('_form', [
    'model' => $model, 'type' => 'create'
])
?>

