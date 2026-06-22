<?php

namespace app\modules\usermanagement\controllers;

use Yii;
use app\modules\usermanagement\models\Role;

class RoleController extends \webvimark\modules\UserManagement\controllers\RoleController {

    /**
     * @var Role
     */
    public $modelClass = 'app\modules\usermanagement\models\Role';

    /**
     * @var RoleSearch
     */
    public $modelSearchClass = 'app\modules\usermanagement\models\RoleSearch';

    public function actionCreate() {
        $model = new Role;
        $model->scenario = 'webInput';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->renderIsAjax('create', compact('model'));
    }

}
