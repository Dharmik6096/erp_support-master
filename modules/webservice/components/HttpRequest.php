<?php

namespace app\modules\webservice\components;

use yii\helpers\Json;
use Yii;
use app\modules\webservice\models\TblAppActivation;
use app\modules\webservice\models\TblApiRequestLog;

class HttpRequest extends \yii\base\Component {

    public $token;
    public $imei;
    public $request_time;
    public $identity_code;
    public $member_code;
    public $type;
    public $device_id;
    public $content = [];
    public $req_url;
    public $is_free = ['app-activation/register', 'app-activation/verification', 'app-activation/initialization', 'app-activation/server-time', 'app-activation/login', 'machine/list'];
    public $request;
    public $allow_call = FALSE;
    public $action_url;
    public $headers = [];

    public function ParseRequest() {
        if (strpos(Yii::$app->request->headers['content-type'], 'multipart/form-data') === 0 && !empty($_REQUEST['formData'])) {
            \Yii::$app->request->setRawBody($_REQUEST['formData']);
        }
        $post_data = Json::decode(Yii::$app->request->getRawBody());
        $request = $this->camelCaseToUnderscore($post_data);
        $this->setIdentityCode($request);
        $this->req_url = Yii::$app->controller->module->id . '/' . Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
        $this->headers = getallheaders();
        $this->action_url = !empty($request['svc']) ? $request['svc'] : (!empty($this->headers['svc']) ? $this->headers['svc'] : '');
        $this->request = $request;
        $this->allow_call = $this->AuthenticateRequest();
        $this->setRequestLog();
        if ($this->allow_call) {
            return $this->request;
        }
        return FALSE;
    }

    public function &camelCaseToUnderscore(&$post_data) {
        if (is_array($post_data)) {
            $post_data = array_combine(array_map(function($str) {
                        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $str));
                    }, array_keys($post_data)), array_values($post_data));
            foreach ($post_data as $key => $val) {
                if (is_array($post_data[$key])) {
                    $arr1 = array_combine(array_map(function($str) {
                                return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $str));
                            }, array_keys($post_data[$key])), array_values($post_data[$key]));
                    $post_data[$key] = $arr1;
                    $this->camelCaseToUnderscore($post_data[$key]);
                }
            }
            return $post_data;
        }
        return $post_data;
    }

    private function setRequestLog() {
        $log = new TblApiRequestLog();
        $log->setAttributes($this->request);
        $log->content = Yii::$app->request->getRawBody();
        $log->request_url = $this->req_url;
        $log->request_time = date('Y-m-d H:i:s');
        $log->is_called = $this->allow_call;
        $log->save();
    }

    private function AuthenticateRequest() {
        $message = [];
        if (!empty($this->request['imei'])) {
            if (in_array($this->action_url, $this->is_free)) {
                return TRUE;
            } else if (!empty($this->request['token'])) {
                $model = new TblAppActivation();
                $model->token = $this->request['token'];
                $model->imei_no = $this->request['imei'];
                $model->code = $this->request['code'];
                $model->type = $this->request['type'];
                $model_data = $model->getAllActiveRecordData();
                if (count($model_data) == 1) {
                    if ($model_data[0]->is_block == 1) {
                        $message[] = 'Your Login is blocked.';
                    } else {
                        $this->request['activation_id'] = $model_data[0]->activation_id;
                        return TRUE;
                    }
                } else {
                    $message[] = 'Authentication Failed.';
                }
            } else {
                $message[] = 'Authentication Failed.';
            }
        } else {
            $message[] = 'Imei Can not be blank.';
        }
        Yii::$app->apiError->error($message, 'error');
        return FALSE;
    }

    private function setIdentityCode(&$request) {
        $request['code'] = !empty($request['user_id']) ? $request['user_id'] : NULL;
    }

}
