<?php

use app\modules\usermanagement\components\GhostHtml;
use app\modules\usermanagement\models\Role;
use yii\bootstrap\BootstrapPluginAsset;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

BootstrapPluginAsset::register($this);
$this->title = 'Roles and permissions for user: ' . $user->username;
$this->params['backUrl'] = Url::to(['/usermanagement/user/index']);
?>


<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-center">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">
        
        <div class="block-title">
            <h1><?= 'Roles' ?></h1>
        </div>

        <div class="multi form-group col-md-12 ">     
            <?= Html::beginForm(['set-roles', 'id' => $user->id]) ?>

            <?php foreach (Role::getAvailableRoles() as $aRole): ?>
                <label>
                    <?php $isChecked = in_array($aRole['name'], ArrayHelper::map(Role::getUserRoles($user->id), 'name', 'name')) ? 'checked' : '' ?>

                    <?php if (Yii::$app->getModule('user-management')->userCanHaveMultipleRoles): ?>
                        <div class="col-sm-1 dcs-checklist">
                            <input type="checkbox" <?= $isChecked ?> name="roles[]" value="<?= $aRole['name'] ?>">
                        </div>
                    <?php else: ?>
                        <div class="col-sm-1 dcs-checklist mr15">
                            <input type="radio" <?= $isChecked ?> name="roles" value="<?= $aRole['name'] ?>">
                        </div>
                    <?php endif; ?>

                    <?= $aRole['description'] ?>
                </label>

                <br/>
            <?php endforeach ?>

            <br/>
        </div>
        <?php if (Yii::$app->user->isSuperadmin OR Yii::$app->user->id != $user->id): ?>

            <?=
            Html::submitButton(Yii::t('app', 'Create'), ['class' => 'btn btn-primary'])
            ?>
          <?= Yii::$app->controls->reset(); ?>
        <?php else: ?>
            <div class="alert alert-warning well-sm text-center">
                <?= 'You can not change own permissions' ?>
            </div>
        <?php endif; ?>


        <?= Html::endForm() ?>
    </div>
</div>




