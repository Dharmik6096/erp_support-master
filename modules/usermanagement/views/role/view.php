<?php

use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Permissions for role: ' . $role->description;
$this->params['backUrl'] = Url::to(['/usermanagement/role/index']);
?>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-center">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>

<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="block-title">
                <h1><?= 'Permissions' ?></h1>
            </div>
        </div>
      
            <?= Html::beginForm(['set-child-permissions', 'id' => $role->name]) ?>

            <?php foreach ($permissionsByGroup as $groupName => $permissions): ?>
                <div class="col-sm-6">
                    <fieldset>
                        <h4 class="panel-subtitle check-box mt6">
                            &nbsp;&nbsp;&nbsp;  <div> <input type="checkbox"  name="checkall[]" class="check-all" value="<?= str_replace(' ', '', $permissions[0]->group_code) ?>"> </div>
                            <?= $groupName ?></h4>
                        <?php foreach ($permissions as $permission): ?>
                            <div class="check-box mt6">
                                <label>
                                    <?php $isChecked = in_array($permission->name, ArrayHelper::map($currentPermissions, 'name', 'name')) ? 'checked' : '' ?>

                                    <input type="checkbox" <?= $isChecked ?> name="child_permissions[]" value="<?= $permission->name ?>" class="<?= str_replace(' ', '', $permission->group_code) ?>">
                                    <?= $permission->description ?>
                                </label>


                                <?php
                                echo GhostHtml::a(
                                        '<span class="glyphicon glyphicon-edit"></span>', ['/usermanagement/permission/view', 'id' => $permission->name], ['target' => '_blank', 'title' => 'Edit']
                                );
                                ?>

                            </div>
                        <?php endforeach ?>

                    </fieldset>
                    <br>
                </div>
         

        <?php endforeach ?>
        <div class="clearfix"></div>
        <div class="col-sm-12 shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">
            <div class="form-group">
                <?= Yii::$app->controls->save('Create', $role); ?>
                <?= Yii::$app->controls->reset(); ?>
            </div>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php
$this->registerJs(<<<JS

     $('.check-all').click(function(event) {
         $('.'+this.value).prop('checked', this.checked); 
        });          

JS
);
?>