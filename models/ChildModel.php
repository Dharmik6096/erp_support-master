<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\models;

use yii\base\UserException;
use app\components\GeneralFunctions;
use Yii;
use yii\base\InvalidParamException;
use yii\base\Model;
use yii\helpers\Json;

/**
 * Description of childModel
 *
 * @author aura001
 */
class ChildModel extends \yii\db\ActiveRecord {

    public $f_from_date, $f_to_date, $f_project_code, $f_company_code, $f_party_code;

    function __construct() {
        
    }

    public function beforeSave($insert) {
        if (parent::beforeSave($insert)) {
            $user = isset(\Yii::$app->user->identity->user_code) ? \Yii::$app->user->identity->user_code : null;
            if (empty($user)) {
                try {
                    $json = Json::decode(Yii::$app->request->getRawBody());
                    $user = $json['userId'];
                } catch (\Throwable $ex) {
                    
                }
            }
            if ($insert) {
                if ($this->hasAttribute('created_by') && empty($this->created_by)) {
                    $this->created_by = $user;
                }
                if ($this->hasAttribute('created_at')) {
                    $this->created_at = date('Y-m-d H:i:s');
                }
            } else {
                if ($this->hasAttribute('updated_by')) {
                    $this->updated_by = $user;
                }
                if ($this->hasAttribute('updated_at')) {
                    $this->updated_at = date('Y-m-d H:i:s');
                }
            }
            return true;
        } else {
            return false;
        }
    }

    public function decryptModel($model) {
        $result = array_intersect($this->toEncrypt, array_keys($model->attributes));
        foreach ($result as $key => $value) {
            $decryptData = \Yii::$app->general->decryptData($model->{$value});
            if ($decryptData) {
                $model->{$value} = $decryptData;
            } else {
                if (($value == 'birth_date' || $value == 'dob') && !(bool) strtotime($model->{$value})) {
                    $model->{$value} = '';
                }
            }
        }
        return $model;
    }

    public function encryptModel($model) {
        $result = array_intersect($this->toEncrypt, array_keys($model));
        foreach ($result as $key => $value) {
            if ($this->hasAttribute($value) && $this->{$value} != '')
                $model[$value] = \Yii::$app->general->encryptData($model[$value]);
        }
        return $model;
    }

}

?>
