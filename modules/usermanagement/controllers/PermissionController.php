<?php

namespace app\modules\usermanagement\controllers;

use Yii;
use app\modules\usermanagement\models\Permission;

class PermissionController extends \webvimark\modules\UserManagement\controllers\PermissionController {

    /**
     * @var Permission
     */
    public $modelClass = 'app\modules\usermanagement\models\Permission';

    /**
     * @var PermissionSearch
     */
    public $modelSearchClass = 'app\modules\usermanagement\models\PermissionSearch';

    public function actionCreate() {
        $model = new Permission();
        $model->scenario = 'webInput';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->renderIsAjax('create', compact('model'));
    }

}
