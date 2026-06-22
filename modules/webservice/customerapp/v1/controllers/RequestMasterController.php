<?php

namespace app\modules\webservice\customerapp\v1\controllers;

use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\controllers\CustomerChildController;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use Yii;
use app\modules\webservice\customerapp\v1\V1;
use app\modules\webservice\components\HttpRequest;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;
use app\modules\webservice\models\TblAppActivation;

class RequestMasterController extends CustomerChildController {

    public function actionIndex() {
        $req_content = $this->post_data['content'];
        $headers = $this->post_data['authentication_headers'];
        unset($this->post_data['content']);
        $appModel = new TblAppActivation();
        $appModel->setAttributes($headers);
        $appModel = $appModel->getTokenBaseData();
        $appModel = !empty($appModel) ? $appModel : [];
        $req_data = array_merge($req_content, $headers, $appModel);
        $svc = $headers['svc'];
        $data = V1::getLabels($svc);

        if (!empty($data) && !empty($data['sp']) && (!isset($data['call_action']) || !$data['call_action'])) {
            $sp_name = $data['sp'];
            $sp_param = [];
            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
            foreach ($param as $value) {
                $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                $sp_param[] = $param_val;
            }
            $data = \Yii::$app->general->getSpData($sp_name, $sp_param);
        } else {
            $svc_array = explode('/', $svc);
            $cntrlaction = 'webservice/customerapp/v1/' . $svc_array[0] . '/' . $svc_array[1];
            $data = Yii::$app->runAction($cntrlaction)['data'];
        }
        return $this->response['data'] = $data;
    }

    public function actionSaveJson() {
        $data = [];
        $req_content = $this->post_data['content'];
        $headers = $this->post_data['authentication_headers'];
        $appModel = new TblAppActivation();
        $appModel->setAttributes($headers);
        $appModel = $appModel->getTokenBaseData();
        $req_data[] = array_merge($req_content, $headers, $appModel);
        $message = 'Unable to save!';
        $success_id = [];
        $error_id = [];
        if (!empty($appModel)) {
            foreach ($req_data as $transaction_data) {
                $request = new HttpRequest();
                $model_name = str_replace(' ', '', ucwords(str_replace('_', ' ', $transaction_data['table_name'])));
                $model_name = Yii::$app->path->define($model_name);
                $model = new $model_name();
                $model->setAttributes($transaction_data);
                $childModel = [];
                if (isset($transaction_data['operation_type']) && $transaction_data['operation_type'] == 'UPDATE') {
                    $primaryKey = $model->tableSchema->primaryKey[0];
                    $key = $model->$primaryKey;
                    $model_data = $model->findOne($key);
                    if (!empty($model_data)) {
                        $model = $model_data;
                        $history = $model_name . 'History';
                        $historyModel = new $history();
                        Yii::$app->operation->history($model, $historyModel, 'UPDATE');
                        $childModel[] = $historyModel;
                    }
                }
                $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['transactional data', 'create']);
                if ($transaction == 'customRedirect') {
                    $message = 'Successfully Saved!';
                    $success_id[] = $transaction_data['activation_id'];
                } else {
                    $error_id[] = $transaction_data['activation_id'];
                }
            }
        }
        $data['success_id'] = implode(',', $success_id);
        $data['error_id'] = implode(',', $error_id);
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }

    public function SetDataType($model) {
        $scema = $model->getTableSchema();
        foreach ($model->attributes as $key => $a) {
            $type = $scema->columns[$key]->type;
            if ($type == 'boolean') {
                $a = ($a == 1) ? true : false;
            } elseif ($type == 'smallint') {
                $a = (int) $a;
            } elseif ($type == 'decimal') {
                $a = (double) $a;
            } elseif ($type == 'bigint') {
                $a = (int) $a;
            }
            $model->{$key} = $a;
        }
        return $model;
    }

}
