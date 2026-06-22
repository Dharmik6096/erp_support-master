<?php

namespace app\modules\webservice\components;

use yii\helpers\Json;
use Yii;
use app\modules\webservice\models\TblAppActivation;
use app\modules\webservice\models\TblApiRequestLog;

class HttpRequestCustomer extends HttpRequest {

    public $headers = [];
    public $authenticationData = [];

    public function ParseRequest() {

        if (strpos(Yii::$app->request->headers['content-type'], 'multipart/form-data') === 0 && !empty($_REQUEST['formData'])) {
            \Yii::$app->request->setRawBody($_REQUEST['formData']);
        }
        $post_data = Json::decode(Yii::$app->request->getRawBody());
        $request = $this->camelCaseToUnderscore($post_data);
        $this->headers = getallheaders();
        $this->headers['svc'] = !empty($this->headers['svc']) ? $this->headers['svc'] : (!empty($this->headers['Svc']) ? $this->headers['Svc'] : '');
        $this->headers['token'] = !empty($this->headers['token']) ? $this->headers['token'] : (!empty($this->headers['Token']) ? $this->headers['Token'] : '');
        $request['authentication_headers'] = $this->headers;
        if (!empty($this->headers['token'])) {
            $appModel = new TblAppActivation();
            $appModel->token = $this->headers['token'];
            $appModelData = $appModel->getTokenBaseData();
            if (!empty($appModelData)) {
                $this->authenticationData = $appModelData;
            }
        } else {
            $this->authenticationData = $request['content'];
            $this->setIdentityCode($this->authenticationData);
        }

        $this->req_url = Yii::$app->controller->module->id . '/' . Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
        $this->action_url = !empty($request['svc']) ? $request['svc'] : (!empty($this->headers['svc']) ? $this->headers['svc'] : '');
        $this->request = $request;
        $this->allow_call = $this->AuthenticateRequest();
        $this->setRequestLog();
        if ($this->allow_call) {
            return $this->request;
        }
        return FALSE;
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
        if (!empty($this->authenticationData['device_id'])) {
            if (in_array($this->action_url, $this->is_free)) {
                return TRUE;
            } else if (!empty($this->authenticationData['token'])) {
                $model = new TblAppActivation();
                $model->token = $this->authenticationData['token'];
                $model->imei_no = !empty($this->authenticationData['imei_no']) ? $this->authenticationData['imei_no'] : NULL;
                $model->device_id = $this->authenticationData['device_id'];
                $model->code = $this->authenticationData['code'];
                $model->type = $this->authenticationData['type'];
                $model_data = $model->getAllActiveRecordData();
                if (count($model_data) == 1) {
                    $this->request['activation_id'] = $model_data[0]->activation_id;
                    return TRUE;
                } else {
                    $message[] = 'Authentication Failed.';
                }
            } else {
                $message[] = 'Authentication Failed.';
            }
        } else {
            $message[] = 'Device Id can not be blank.';
        }
        Yii::$app->apiError->error($message, 'error');
        return FALSE;
    }

    private function setIdentityCode(&$request) {
        $this->authenticationData['code'] = !empty($request['vlc_code']) ? $request['vlc_code'] : NULL;
    }

}
