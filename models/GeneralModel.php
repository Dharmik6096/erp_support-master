<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of GeneralModel
 *
 * @author aura001
 */

namespace app\models;

use Yii;
use app\components\GeneralFunctions;
use yii\base\UserException;

class GeneralModel {

    public function __call($name, $arguments) {
        if ($name == 'saveTransaction') {
            switch (count($arguments)) {
                case 0 : return;
                case 1 : return;
                case 2 : return $this->save2($arguments[0], $arguments[1]);
                case 3 : return $this->save3($arguments[0], $arguments[1], $arguments[2]);
                case 4 : return $this->save4($arguments[0], $arguments[1], $arguments[2], $arguments[3]);
            }
        } else if ($name == 'deleteTransaction') {
            switch (count($arguments)) {
                case 0 : return;
                case 1 : return $this->delete1($arguments[0]);
                case 2 : return;
                case 3 : return $this->delete3($arguments[0], $arguments[1], $arguments[2]);
                case 4 : return $this->delete4($arguments[0], $arguments[1], $arguments[2], $arguments[3]);
            }
        } else if ($name == 'saveDeleteTransaction') {
            switch (count($arguments)) {
                case 0 : return;
                case 1 : return;
                case 2 : return $this->saveDelete2($arguments[0], $arguments[1]);
                case 3 : return;
                case 4 : return $this->saveDelete4($arguments[0], $arguments[1], $arguments[2], $arguments[3]);
                case 5 : return $this->saveDelete5($arguments[0], $arguments[1], $arguments[2], $arguments[3], $arguments[4]);
            }
        }
    }

    //put your code here
    /*
     * used: state,district,sub-district
     */
    public function save2($model, $message) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($model as $m) {
                $master[] = $m->save();
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                Yii::$app->display->message(true, $message[0], $message[1]);
                return 'customRedirect';
            } else {
                $transaction->rollback();
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
                return 'customRender';
            }
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function save3($model, $localModel, $message) {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($model as $m) {
                $master[] = $m->save();
            }
//            if (GeneralFunctions::organizationSessionCheck() && !in_array(FALSE, $master)) {
            if (!in_array(FALSE, $master)) {
                foreach ($localModel as $m) {
                    $master[] = $m->save();
                }
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                Yii::$app->display->message(true, $message[0], $message[1]);
                return 'customRedirect';
            } else {
                $child = new ChildModel();
                foreach ($model as $m) {
                    $child->decryptModel($m);
                }
                $transaction->rollback();
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
                return 'customRender';
            }
        } catch (UserException $e) {
            $child = new ChildModel();
            foreach ($model as $m) {
                $child->decryptModel($m);
            }
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $child = new ChildModel();
            foreach ($model as $m) {
                $child->decryptModel($m);
            }
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function save4($model, $localModel, $childModel, $message) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($model as $m) {
                $master[] = $m->save();
            }
//            if (GeneralFunctions::organizationSessionCheck() && !in_array(FALSE, $master)) {
            if (!in_array(FALSE, $master)) {
                foreach ($localModel as $m) {
                    $master[] = $m->save();
                }
            }

            if (!in_array(FALSE, $master)) {
                foreach ($childModel as $m) {
                    $master[] = $m->save(FALSE);
                }
                if (!in_array(FALSE, $master)) {
                    $transaction->commit();
                    Yii::$app->display->message(true, $message[0], $message[1]);
                    return 'customRedirect';
                }
            }
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
            return 'customRender';
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function appTransaction($childModel, $message) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($childModel as $key => $m) {
                if (isset($m->operation_type) && strpos($m->tableName(), 'history') === false && $m->operation_type == 'DELETE') {
                    $master[] = $m->delete();
                } else {
                    $master[] = $m->save();
                }
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                Yii::$app->display->message(true, $message[0], $message[1]);
                return 'customRedirect';
            } else {
                $transaction->rollback();
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
                return 'customRender';
            }
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function mappingTransaction($revoke, $assign, $modelName, $fields, $code) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $count = [];
            foreach ($revoke as $r) {
                $model = Yii::$app->path->define($modelName[0]);
                $modelMapping = $model::find()->where([$fields[0] => $code, $fields[1] => $r])->one();
                $history = Yii::$app->path->define($modelName[1]);
                $historyModel = new $history();
                Yii::$app->operation->history($modelMapping, $historyModel, DELETE);
                $count[] = $historyModel->save();
                $count[] = $modelMapping->delete();
            }
            foreach ($assign as $r) {
                $model = Yii::$app->path->define($modelName[0]);
                $modelMapping = $model::find()->where([$fields[0] => $code, $fields[1] => $r])->one();
                if ($modelMapping) {
                    $modelMapping->is_delete = 0;
                    $history = Yii::$app->path->define($modelName[1]);
                    $historyModel = new $history();
                    Yii::$app->operation->history($modelMapping, $historyModel, UPDATE);
                    $count[] = $historyModel->save();
                } else {
                    $model = Yii::$app->path->define($modelName[0]);
                    $modelMapping = new $model();
                    $modelMapping->{$fields[0]} = $code;
                    $modelMapping->{$fields[1]} = $r;
                    $modelMapping->is_active = 1;
                }
                $count[] = $modelMapping->save(false);
            }
            if (in_array(FALSE, $count)) {
                $transaction->rollback();
                throw new UserException("Due to Validation Error Data is not saved. Please try again!");
            } else {
                $transaction->commit();
                return TRUE;
            }
            return false;
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function delete1($model) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            for ($i = 0; $i < count($model); $i+=2) {
                $master[] = $model[$i + 1]->save();
                $master[] = $model[$i]->delete();
            }
            if (in_array(FALSE, $master)) {
                $transaction->rollback();
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'This record cannot be deleted due to some reference Error.')];
            } else {
                $transaction->commit();
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Record is successfully deleted.')];
            }
        } catch (UserException $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => $e->getMessage()];
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')];
        }
        return $record;
    }

    public function delete3($model, $local, $field) {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($model[0]->hasAttribute('is_delete')) {
                $model[0]->is_delete = 1;
            }
            $master[] = $model[1]->save();
            if ($local != '') {
                $flag = $this->deleteLocal($local, $field, $model[0]->{$field});
                array_push($master, $flag);
            }
            $master[] = $model[0]->delete();

            if (in_array(FALSE, $master)) {
                $transaction->rollback();
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'This record cannot be deleted due to some reference Error.')];
            } else {
                $transaction->commit();
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Record is successfully deleted.')];
            }
        } catch (UserException $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => $e->getMessage()];
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')];
        }
        return $record;
    }

    public function delete4($model, $local, $mapping, $field) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $model[0]->is_delete = 1;
            if (!empty($model[2]))
                $model[0]->scenario = $model[2];
            $master[] = $model[1]->save();

            if ($local != '') {
                $flag = $this->deleteLocal($local, $field, $model[0]->{$field});
                if (is_array($flag)) {
                    $tmp = array_merge($master, $flag);
                    $master = $tmp;
                }
            }
            $flag = $this->deleteMapping($mapping, $field, $model[0]->{$field});

            if (is_array($flag)) {
                $tmp = array_merge($master, $flag);
                $master = $tmp;
            }
            $master[] = $model[0]->delete();

            if (in_array(FALSE, $master)) {
                $transaction->rollback();
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'This record cannot be deleted due to some reference Error.')];
            } else {
                $transaction->commit();
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Record is successfully deleted.')];
            }
        } catch (UserException $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => $e->getMessage()];
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')];
        }
        return $record;
    }

    public static function callSp($spname, $param) {
        try {
            $str = '';
            for ($i = 1; $i <= count($param); $i++) {
                $str.='@paramName' . $i . ' =:paramName' . $i . ', ';
            }
            $sql = '{ CALL ' . $spname . ' (' . $str . '@out=:out)}';
            $out = '';
            $command = Yii::$app->db->createCommand($sql);
            foreach ($param as $key => $value) {
                $command->bindParam(':paramName' . ($key + 1), $param[$key]);
            }
            $command->bindParam(":out", $out);
            return $command->queryScalar();
        } catch (Exception $e) {
            Log::trace("Error : " . $e);
            throw new Exception("Error : " . $e);
        }
        return $list;
    }

    public function deleteLocal($modelName, $fieldName, $fieldValue) {


        $model = Yii::$app->path->define($modelName[0]);
        $data = $model::find()->where([$fieldName => $fieldValue])->all();

        if ($data) {
            foreach ($data as $row) {
                $modelLocalHistory = Yii::$app->path->getModel($modelName[1]);
                if (!empty($modelName[2]))
                    $row->scenario = $modelName[2];
                Yii::$app->operation->history($row, $modelLocalHistory, DELETE);
                $flag[] = $modelLocalHistory->save();
                if ($row->hasAttribute('is_delete')) {
                    $row->is_delete = 1;
                }
                $flag[] = $row->delete();
            }
            return $flag;
        }
        return true;
    }

    public function deleteMapping($modelName, $fieldName, $fieldValue) {

        $model = Yii::$app->path->define($modelName[0]);

        $data = $model::find()->where([$fieldName => $fieldValue])->all();
        if ($data) {
            foreach ($data as $row) {
                $modelMappingHistory = Yii::$app->path->getModel($modelName[1]);
                Yii::$app->operation->history($row, $modelMappingHistory, DELETE);
                $flag[] = $modelMappingHistory->save();
                if ($row->hasAttribute('is_delete')) {
                    $row->is_delete = 1;
                }
                $flag[] = $row->delete();
            }
            return $flag;
        }
        return true;
    }

    public function saveDelete4($model, $saveChild, $deleteChild, $message) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($model as $m) {
                $master[] = $m->save();
            }
            if (!in_array(FALSE, $master)) {
                foreach ($saveChild as $m) {
                    $master[] = $m->save();
                }
            }
            if (!in_array(FALSE, $master)) {
                foreach ($deleteChild as $m) {
                    $master[] = $m->delete();
                }
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                Yii::$app->display->message(true, $message[0], $message[1]);
                return 'customRedirect';
            }
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
            return 'customRender';
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function saveDelete5($model, $saveChild, $deleteChild, $localModel, $message) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($model as $m) {
                $master[] = $m->save();
            }
            if (!in_array(FALSE, $master)) {
                foreach ($saveChild as $m) {
                    $master[] = $m->save();
                }
            }
            if (!in_array(FALSE, $master)) {
                foreach ($deleteChild as $m) {
                    $master[] = $m->delete();
                }
            }
            if (GeneralFunctions::organizationSessionCheck() && !in_array(FALSE, $master)) {
                foreach ($localModel as $m) {
                    $master[] = $m->save();
                }
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                Yii::$app->display->message(true, $message[0], $message[1]);
                return 'customRedirect';
            }
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
            return 'customRender';
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
    }

    public function saveDelete2($saveChild, $deleteChild) {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $master = [];
            foreach ($saveChild as $m) {
                $master[] = $m->save();
            }

            if (!in_array(FALSE, $master)) {
                foreach ($deleteChild as $m) {
                    $master[] = $m->delete();
                }
            }
            if (in_array(FALSE, $master)) {
                $transaction->rollback();
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'This record cannot be deleted due to some reference Error.')];
            } else {
                $transaction->commit();
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Record is successfully deleted.')];
            }
        } catch (UserException $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => $e->getMessage()];
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            $record = ['status' => 'error', 'msg' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')];
        }
        return $record;
    }

}

?>
