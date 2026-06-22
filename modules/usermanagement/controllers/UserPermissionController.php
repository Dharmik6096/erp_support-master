<?php

namespace app\modules\usermanagement\controllers;

use app\modules\usermanagement\models\TblUserItemMapping;
use webvimark\modules\UserManagement\models\rbacDB\Permission;
use webvimark\modules\UserManagement\models\rbacDB\Role;
use webvimark\modules\UserManagement\models\User;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\web\NotFoundHttpException;
use Yii;

class UserPermissionController extends \webvimark\modules\UserManagement\controllers\UserPermissionController {


    public function actionSet($id)
	{
		$user = User::findOne($id);
		if ( !$user )
		{
			throw new NotFoundHttpException('User not found');
		}

		$permissionsByGroup = [];
		$permissions = Permission::find()
			->andWhere([
				Yii::$app->getModule('user-management')->auth_item_table . '.name'=>array_keys(Permission::getUserPermissions($user->id))
			])
			->joinWith('group')
			->all();

		foreach ($permissions as $permission)
		{
			$permissionsByGroup[@$permission->group->name][] = $permission;
		}
		return $this->renderIsAjax('set', compact('user', 'permissionsByGroup'));
    }
    

    public function actionSetRoles($id)
	{
		if ( !Yii::$app->user->isSuperadmin AND Yii::$app->user->id == $id )
		{
			Yii::$app->session->setFlash('error', UserManagementModule::t('back', 'You can not change own permissions'));
			return $this->redirect(['set', 'id'=>$id]);
        }
        
		$oldAssignments = array_keys(Role::getUserRoles($id));

		// To be sure that user didn't attempt to assign himself some unavailable roles
		$newAssignments = array_intersect(Role::getAvailableRoles(Yii::$app->user->isSuperAdmin, true), (array)Yii::$app->request->post('roles', []));

		$toAssign = array_diff($newAssignments, $oldAssignments);
		$toRevoke = array_diff($oldAssignments, $newAssignments);

		foreach ($toRevoke as $role)
		{
            User::revokeRole($id, $role);
            $itemMapping = new TblUserItemMapping();
	        $itemMapping->masterCallUpdate('general/master',$role,$id);
		}

		foreach ($toAssign as $role)
		{
            User::assignRole($id, $role);
            $itemMapping = new TblUserItemMapping();
	        $itemMapping->masterCallUpdate('general/master',$role,$id);
		}
		Yii::$app->session->setFlash('success', UserManagementModule::t('back', 'Saved'));

		return $this->redirect(['set', 'id'=>$id]);
	}

    
}
