<?php

use app\modules\usermanagement\components\GhostHtml;
use webvimark\modules\UserManagement\models\rbacDB\Role;
use webvimark\modules\UserManagement\models\User;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\web\View;
use yii\helpers\Url;
use app\components\GeneralFunctions;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\User $model
 */
$this->title = Yii::$app->label->title('view', Yii::$app->general->getUserName($model->username));
?>
<div class="tbl-member-view">
    <div class="panel panel-main">
        <div class="panel-heading"><?= Html::encode($this->title) ?></div>
        <div class="panel-body">
            <div class="table-responsive">
                <?php
                // DetailView Attributes Configuration
                $attributes = [

                    [
                        'columns' => [
                            [
                                'attribute' => 'user_code',
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                            [
                                'attribute' => 'username',
                                'value' => Yii::$app->general->getUserName($model->username),
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [
                            [
                                'attribute' => 'name',
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                            [
                                'attribute' => 'mobile_no',
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [

                            [
                                'attribute' => 'email',
                                'value' => $model->email,
                                'format' => 'email',
                                'valueColOptions' => ['style' => 'width:80%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [
                            [
                                'label' => UserManagementModule::t('back', 'Roles'),
                                'value' => implode('<br>', ArrayHelper::map(Role::getUserRoles($model->id), 'name', 'description')),
                              //  'visible' => User::hasPermission('viewUserRoles'),
                                'format' => 'raw',
                                'valueColOptions' => ['style' => 'width:80%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [
                            [
                                'label' => 'Organazations',
                                'value' => call_user_func(function ($data) {
                                            $org = User::getUserOrganizations($data->user_code);
                                            if ($org)
                                                return implode('<br>', User::getUserOrganizations($data->user_code));
                                        }, $model),
                                'format' => 'raw',
                                'valueColOptions' => ['style' => 'width:80%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [
                            [
                                'attribute' => 'created_at',
                                'value' => Yii::$app->controls->view_date_time($model->created_at),
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                            [
                                'attribute' => 'updated_at',
                                'value' => Yii::$app->controls->view_date_time($model->updated_at),
                                // 'value' => Yii::$app->general->getUserName($model->username),
                                'valueColOptions' => ['style' => 'width:30%'],
                            ],
                        ],
                    ],
                    [
                        'columns' => [
                            [
                                'attribute' => 'entry_type',
                                'format' => 'html',
                                'value' => Yii::$app->dropdown->getRecords('portal_type')['data'][$model->entry_type],
                            ],
                            [
                                'attribute' => 'is_active',
                                'label' => Yii::t('app', 'Status'),
                                'format' => 'html',
                                'value' => GeneralFunctions::getRecordStatus($model->is_active),
                            ],
                        ],
                    ],
                ];

// View file rendering the widget
                echo DetailView::widget([
                    'model' => $model,
                    'attributes' => $attributes,
                    'mode' => 'view',
                    'bordered' => false,
                    'striped' => false,
                    'responsive' => true,
                    'hAlign' => 'left',
                    'vAlign' => 'top',
                    'deleteOptions' => [ // your ajax delete parameters
                        'params' => ['id' => 1000, 'kvdelete' => true],
                    ],
                    'container' => ['id' => 'kv-demo'],
                ]);
                ?>
            </div>
        </div>
        <div class="panel-footer shortcut-main" shortcut="true" display_shortcut="false" hilight_shortcut="false">
            <?= Yii::t('app', Yii::$app->controls->cancel($model)); ?>
        </div>
    </div>
</div>



















