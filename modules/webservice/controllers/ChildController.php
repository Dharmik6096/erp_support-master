<?php

namespace app\modules\webservice\controllers;

use Yii;
use app\models\GeneralModel;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;
use app\modules\webservice\models\TblInboxError;
use app\modules\general\models\TblLateRecords;
use app\modules\general\models\TblSaveDataConfig;
use yii\helpers\Json;
use app\modules\webservice\components\HttpResponse;

/**
 * Default controller for the `restservices` module
 */
class ChildController extends RestController {

    protected $generalModel;

    public function init() {
        parent::init();
        $this->generalModel = new GeneralModel();
    }

    public function getOrgCodes($user_id) {
        $mapping_model = new TblUserOrganizationMapping();
        $mapping_model->user_code = $user_id;
        return $mapping_model->getOrgData();
    }

    public function UpdatedMaster() {
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);
        $svc = $req_data['svc'];
        $data = V1::getLabels($svc);
        if (!empty($data) && !empty($data['sp'])) {
            $sp_name = $data['sp'];
            $sp_param = [];
            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
            foreach ($param as $value) {
                $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                $sp_param[] = $param_val;
            }
            $master_call_model = new TblAppMasterCall();
            $master_call_model->request_url = $svc;
            $master_call_model->activation_id = $req_data['activation_id'];
            $master_call_data = $master_call_model->getSingleUpdateMaster();
            $content = $sp_param;
            $master_call = [];
            if (!empty($master_call_data)) {
                $sp_param[] = $master_call_data->last_datetime;
                $historyModel = new TblAppMasterCallHistory();
                Yii::$app->operation->history($master_call_data, $historyModel, 'UPDATE');
                $master_call[] = $historyModel;
                $master_call_data->is_updated = 0;
                $master_call_data->deleted_data = NULL;
                $master_call_data->last_datetime = date('Y-m-d H:i:s');
                $content[] = $master_call_data->last_datetime;
                $master_call_data->content = json_encode($content);
                $master_call[] = $master_call_data;
            } else {
                $sp_param[] = NULL;
                $master_call_model->is_updated = 0;
                $master_call_model->deleted_data = NULL;
                $master_call_model->last_datetime = date('Y-m-d H:i:s');
                $content[] = $master_call_model->last_datetime;
                $master_call_model->content = json_encode($content);
                $master_call[] = $master_call_model;
            }
            $transaction = $this->generalModel->saveTransaction($master_call, ['APP Master Call', 'create']);
            if ($transaction !== 'customRedirect') {
                return FALSE;
            }
            return \Yii::$app->general->getSpData($sp_name, $sp_param);
        }
        return FALSE;
    }

    public function setInboxError($user_code, $post_data, $data, $error_log, $transaction, &$error = true, &$saveErrorLog = true) {
        $response = new HttpResponse();
        $modelErr = Json::encode($error_log);
        $inbox_model = new TblInboxError();
        $inbox_model->table_name = $data['table_name'];
        $inbox_model->user_code = $user_code;
        //$inbox_model->json_text = Yii::$app->request->getRawBody();
        $single_json = $post_data;
        $inbox_model->json_text = Json::encode($response->underscoreToCamelCase($single_json));
        $inbox_model->url = Yii::$app->request->hostInfo . Yii::$app->request->url;
        $inbox_model->opertaion_type = $data['operation_type'];
        $inbox_model->activation_id = $post_data['activation_id'];
        $inbox_model->token = $post_data['token'];
        $inbox_model->svc = $post_data['svc'];
        $inbox_model->validation_error = $modelErr;
        $msg = Yii::$app->session->getFlash('success');
        $error_msg = $msg['message'];
        if (strstr($error_msg, 'Cannot insert duplicate key') || strstr($modelErr, 'has already been taken')) {
            $inbox_model->response_status = 1;
            $error = false;
        }
        if (in_array($transaction, ['Exception', 'Approved'])) {
            $inbox_model->response_status = 1;
            $inbox_model->transaction_error = $transaction;
        } else {
            $inbox_model->transaction_error = 'Type:' . $transaction . ',' . 'Message' . ':' . $msg['type'] . '-' . $error_msg;
        }
        $transaction = $this->generalModel->saveTransaction([$inbox_model], ['Inbox Error', 'create']);
        if ($transaction == 'customRedirect') {
            $saveErrorLog = true;
        }
    }

    public function isRecordBackDated($user_code, $post_data, $data, &$saveBackDateRecord) {
        $oldRecord = false;
        if (!empty($data['table_name'])) {
            $configModel = new TblSaveDataConfig();
            $configModel->table_name = $data['table_name'];
            $configModelData = $configModel->getRecord();
            if (!empty($configModelData)) {
                $currenDateTime = date('Y-m-d H:i:s');
                $saveDataDate = $data['created_date'];
                $hours = round((strtotime($currenDateTime) - strtotime($saveDataDate)) / 3600, 2);
                if ($hours > $configModelData['check_hours']) {
                    $response = new HttpResponse();
                    $model = new TblLateRecords();
                    $model->table_name = $data['table_name'];
                    $model->user_code = $user_code;
                    //$model->json = Yii::$app->request->getRawBody();
                    $single_json = $post_data;
                    $model->json = Json::encode($response->underscoreToCamelCase($single_json));
                    $model->url = Yii::$app->request->hostInfo . Yii::$app->request->url;
                    $model->operation_type = $data['operation_type'];
                    $model->activation_id = $post_data['activation_id'];
                    $model->token = $post_data['token'];
                    $model->lat = $data['lat'];
                    $model->lang = $data['lat'];
                    $transaction = $this->generalModel->saveTransaction([$model], ['Late Records', 'create']);
                    if ($transaction == 'customRedirect') {
                        $saveBackDateRecord = true;
                    }
                    $oldRecord = true;
                } else if (!empty($configModelData->master_table)) {
                    $model_name = str_replace(' ', '', ucwords(str_replace('_', ' ', $configModelData->master_table)));
                    $model_name = Yii::$app->path->define($model_name);
                    $model = new $model_name();
                    $checkKey = explode(',', $configModelData->master_key_field);
                    $where = [];
                    foreach ($checkKey as $key) {
                        $where[$key] = $data['json'][$key];
                    }
                    $record = $model->find()->where($where)->one();
                    if (!empty($record)) {
                        $status = !empty($configModelData->status_value) ? $record->{$configModelData->status_value} : $record;
                        if (!empty($status)) {
                            $status_val = $status->{$configModelData->status_key_field};
                            if (in_array(strtolower($status_val), ['approved', 'reviewed', 'rejected'])) {
                                $error = FALSE;
                                $this->setInboxError($user_code, $post_data, $data, [], 'Approved', $error, $saveBackDateRecord);
                                $oldRecord = true;
                            }
                        }
                    }
                }
            }
        }
        return $oldRecord;
    }

}
