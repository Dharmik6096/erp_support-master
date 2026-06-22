<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use app\modules\webservice\controllers\ChildController;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use Yii;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\webservice\components\HttpRequest;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;

class RequestMasterController extends ChildController {

    public function actionIndex() {
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']);
        $req_data = array_merge($req_content, $this->post_data);
        $svc = $req_data['svc'];
        $data = V1::getLabels($svc);

        if (!empty($data) && !empty($data['sp']) && (!isset($data['call_action']) || !$data['call_action'])) {
            $sp_name = $data['sp'];
            $sp_param = [];
            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
            //  $org_codes = $this->getOrgCodes($this->post_data['code']);
            foreach ($param as $value) {
                $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                $sp_param[] = $param_val;
            }
            if (isset($data['checkdate']) && $data['checkdate'] == TRUE) {
                $deleted_data = '';
                $master_call_model = new TblAppMasterCall();
                $master_call_model->request_url = $svc;
                $master_call_model->activation_id = $req_data['activation_id'];
                $master_call_data = $master_call_model->getSingleUpdateMaster();
                if (!empty($master_call_data)) {
                    $deleted_data = !empty($master_call_data->deleted_data) ? $master_call_data->deleted_data : '';
                    $childModel = [];
                    $master_model = [];
                    $content = $sp_param;
                    $sp_param[] = NULL; //$master_call_data->last_datetime;
                    $historyModel = new TblAppMasterCallHistory();
                    Yii::$app->operation->history($master_call_data, $historyModel, 'UPDATE');
                    $childModel[] = $historyModel;
                    $master_call_data->deleted_data = NULL;
                    $master_call_data->last_datetime = date('Y-m-d H:i:s');
                    $content[] = $master_call_data->last_datetime;
                    $master_call_data->content = json_encode($content);
                    $master_model[] = $master_call_data;
                    $transaction = $this->generalModel->saveTransaction($master_model, [], $childModel, ['APP Master Call', 'edit']);
                } else {
                    $sp_param[] = NULL;
                }
                if (isset($data['deleted_data']) && $data['deleted_data']) {
                    $data = [];
                    $data['master_data'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                    $data['deleted_data'] = $deleted_data;
                } else {
                    $data = \Yii::$app->general->getSpData($sp_name, $sp_param);
                }
            } else {
                $data = \Yii::$app->general->getSpData($sp_name, $sp_param);
            }
        } else {
            $svc_array = explode('/', $svc);
            $cntrlaction = 'webservice/erpsupport/v1/' . $svc_array[0] . '/' . $svc_array[1];
            $response = Yii::$app->runAction($cntrlaction);
            $data = $response['data'];
            $message = !empty($response['error']['message']) ? $response['error']['message'] : '';
            $this->response['message'] = $message;
        }
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionSaveJson() {
        $data = [];
        $post_data = $this->post_data;
        $user_code = !empty($post_data['user_id']) ? $post_data['user_id'] : NULL;
        $message = 'Unable to save!';
        $success_id = [];
        $error_id = [];
        if (!empty($post_data['content'])) {
            $tr_data = $post_data['content'];
            foreach ($tr_data as $transaction_data) {
                unset($post_data['content']);
                $post_data['content'][] = $transaction_data;
                try {
                    $saveBackDateRecord = false;
                    $checkBackDateRecord = $this->isRecordBackDated($user_code, $post_data, $transaction_data, $saveBackDateRecord);
                    if (!$checkBackDateRecord) {
                        $request = new HttpRequest();
                        $model_name = str_replace(' ', '', ucwords(str_replace('_', ' ', $transaction_data['table_name'])));
                        $model_name = Yii::$app->path->define($model_name);
                        $json = $transaction_data['json'];
                        $request->camelCaseToUnderscore($json);
                        $model = new $model_name();
                        !empty($this->post_data['device_id']) ? $json['device_id'] = $this->post_data['device_id'] : NULL;
                        //  !empty($this->post_data['lat_long']) ? $json['lat_long'] = $this->post_data['lat_long'] : NULL;
                        if (isset($transaction_data['operation_type']) && $transaction_data['operation_type'] == 'UPDATE') {
                            $json['sync_update_timestamp'] = $transaction_data['created_date'];
                        } else {
                            $json['sync_create_timestamp'] = $transaction_data['created_date'];
                        }
                        $model->setAttributes($json);
                        $childModel = [];
                        $deleteModel = [];
                        if (isset($transaction_data['operation_type']) && $transaction_data['operation_type'] == 'UPDATE' && $transaction_data['table_name'] != 'tbl_employee_attendance') {
                            $primaryKey = $model->tableSchema->primaryKey[0];
                            $key = $model->$primaryKey;
                            $model_data = $model->findOne($key);
                            if (!empty($model_data)) {
                                $model = $model_data;
                                $this->setHistoryModel($model, $model_name, $childModel);
                                $model->setAttributes($json);
                            }
                        }

                        if ($transaction_data['table_name'] == 'tbl_employee_attendance') {
                            $existInTime = NULL;
                            $existOutTime = NULL;
                            $newInTime = !empty($json['in_time']) ? date('H:i:s', strtotime($json['in_time'])) : NULL;
                            $newOutTime = !empty($json['out_time']) ? date('H:i:s', strtotime($json['out_time'])) : NULL;

                            $model_data = $model->getExistRecords();
                            if (!empty($model_data)) {
                                $model = $model_data;
                                $this->setHistoryModel($model, $model_name, $childModel);
                                $existInTime = !empty($model->in_time) ? date('H:i:s', strtotime($model->in_time)) : NULL;
                                $existOutTime = !empty($model->out_time) ? date('H:i:s', strtotime($model->out_time)) : NULL;
                                $model->setAttributes($json);
                            }
                            if (!empty($existInTime)) {
                                if (!empty($newInTime)) {
                                    $model->in_time = $existInTime < $newInTime ? $existInTime : $newInTime;
                                } else {
                                    $model->in_time = $existInTime;
                                }
                            }
                            if (!empty($existOutTime)) {
                                if (!empty($newOutTime)) {
                                    $model->out_time = $existOutTime > $newOutTime ? $existOutTime : $newOutTime;
                                } else {
                                    $model->out_time = $existOutTime;
                                }
                            }
                        }
                        if ($model->hasAttribute('user_code') && !in_array($transaction_data['table_name'], ['tbl_complaint_detail', 'tbl_complaint_activity', 'tbl_complaint_assignment'])) {
                            $model->user_code = $user_code;
                        }
                        $model = $this->SetDataType($model);
                        if ($model->hasMethod('setChildTable')) {
                            $model->setChildTable($model, $childModel, $deleteModel);
                        }
                        $transaction = $this->generalModel->saveDeleteTransaction([$model], $childModel, $deleteModel, ['transactional data', 'create']);
                        if ($transaction == 'customRedirect') {
                            $message = 'Successfully Saved!';
                            $success_id[] = $transaction_data['id'];
                        } else {
                            $error = true;
                            $saveErrorLog = false;
                            $this->setInboxError($user_code, $post_data, $transaction_data, $model->getErrors(), $transaction, $error, $saveErrorLog);
                            if ($error || !$saveErrorLog) {
                                $error_id[] = $transaction_data['id'];
                            } else {
                                $message = 'Successfully Saved!';
                                $success_id[] = $transaction_data['id'];
                            }
                        }
                    } else {
                        if ($saveBackDateRecord) {
                            $message = 'Successfully Saved!';
                            $success_id[] = $transaction_data['id'];
                        } else {
                            $error_id[] = $transaction_data['id'];
                        }
                    }
                } catch (\Throwable $ex) {
                    $msg = !empty($ex->xdebug_message) ? [$ex->xdebug_message] : [];
                    $this->setInboxError($user_code, $post_data, $transaction_data, $msg, 'Exception');
                    $success_id[] = $transaction_data['id'];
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

    public function actionAcknowledgement() {
        $childModel = [];
        $master_model = [];
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']);
        $req_data = array_merge($req_content, $this->post_data);
        $master_call_model = new TblAppMasterCall();
        $master_call_model->setAttributes($req_data);
        $master_call_data = $master_call_model->getSingleUpdateMaster();
        $message = 'Master Call Not Updated.';
        if (!empty($master_call_data)) {
            $historyModel = new TblAppMasterCallHistory();
            Yii::$app->operation->history($master_call_data, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $master_call_data->is_updated = 0;
            $master_model[] = $master_call_data;
            $transaction = $this->generalModel->saveTransaction($master_model, [], $childModel, ['APP Master Call', 'edit']);
            if ($transaction == 'customRedirect') {
                $message = 'Master Call Successfully Updated.';
            }
        }
        $data['message'] = $message;
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }

    private function setHistoryModel($model, $model_name, &$childModel) {
        $history = $model_name . 'History';
        $historyModel = new $history();
        Yii::$app->operation->history($model, $historyModel, 'UPDATE');
        $childModel[] = $historyModel;
    }

}
