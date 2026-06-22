<?php

namespace app\modules\usermanagement\models;

use Yii;

class AuthItemGroup extends \webvimark\modules\UserManagement\models\rbacDB\AuthItemGroup {

    public static function tableName() {
        return Yii::$app->getModule('usermanagement')->auth_item_group_table;
    }

}
