<?php

namespace app\modules\usermanagement\controllers;

/**
 * AuthItemGroupController implements the CRUD actions for AuthItemGroup model.
 */
class AuthItemGroupController extends \webvimark\modules\UserManagement\controllers\AuthItemGroupController {

    /**
     * @var AuthItemGroup
     */
    public $modelClass = 'app\modules\usermanagement\models\AuthItemGroup';

    /**
     * @var AuthItemGroupSearch
     */
    public $modelSearchClass = 'app\modules\usermanagement\models\AuthItemGroupSearch';

    protected function getRedirectPage($action, $model = null) {
        return ['index'];
    }

}
