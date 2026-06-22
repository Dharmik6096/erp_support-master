<?php

use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\User $model
 */
$this->title = UserManagementModule::t('back', 'Create User');
$this->params['backUrl'] = Url::to(['/usermanagement/user/index']);

?>
<div class="user-create">
    <div class="panel panel-main">
        <?= $this->render('_form', ['model' => $model, 'type' => 'create',]) ?>
    </div>
</div>