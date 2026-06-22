<?php

namespace app\modules\usermanagement\components;

use yii\web\User;
use Yii;

/**
 * Class UserConfig
 * @package webvimark\modules\UserManagement\components
 */
class UserConfig extends \webvimark\modules\UserManagement\components\UserConfig {

    /**
     * @inheritdoc
     */
    public $identityClass = 'app\modules\usermanagement\models\User';

    /**
     * @inheritdoc
     */
    public $loginUrl = ['/usermanagement/auth/login'];

}
