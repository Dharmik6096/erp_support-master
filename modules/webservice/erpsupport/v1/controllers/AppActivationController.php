<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\models\TblAppActivation;
use webvimark\modules\UserManagement\models\User;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use Yii;
use app\modules\organisation\models\TblDcs;
use app\modules\webservice\models\TblAppMasterService;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppVersion;
use app\modules\sms\models\TblAlertTemplate;

class AppActivationController extends ChildController {

    public function actionRegister() {
        $appModel = new TblAppActivation();
        $appModel->setAttributes($this->post_data);
        $appModel->setAttributes($this->post_data['content']);
        $appModelData = $appModel->checkActiveRecordCount();
        $data = [];
        if (count($appModelData) == 0) {
            $model = new User();
            $model->setAttributes($this->post_data);
            $model->setAttributes($this->post_data['content']);
            $model_data = $model->getUserData();
            if (!empty($model_data)) {
                $appModel = new TblAppActivation();
                $appModel->setAttributes($this->post_data);
                $appModel->setAttributes($this->post_data['content']);
                $appModel->imei_no = $this->post_data['imei'];
                $appModel->type = $this->post_data['type'];
                $appModel->device_id = $this->post_data['device_id'];
                $appModel->code = $model_data->id;
                $appModel->identity_code = NULL; //$union_code;
                $appModel->mobile_no = $model_data->mobile_no;
                if (YII_ENV_DEV) {
                    $appModel->otp_code = 1234;
                } else {
                    $appModel->otp_code = rand(1000, 9999);
                }
                $appModel->token = Yii::$app->security->generateRandomString(20);
                $appModel->orignating_timestamp = date('Y-m-d H:i:s');
                $transaction = $this->generalModel->saveTransaction([$appModel], ['app registration', 'create']);
                if ($transaction == 'customRedirect') {
                    $data['token'] = $appModel->token;
//                    $message = 'Dear Your OTP Pin is ' . $appModel->otp_code . '.Enter this pin to login your account.';
                    $templateModel = new TblAlertTemplate();
                    $templateData = $templateModel->getMessage('SMS', 'app_activation');
                    $message = str_replace('{otp}', $appModel->otp_code, $templateData->message);
                    $sms_data = [];
                    $sms_data['refecence_code'] = (string) $appModel->activation_id;
                    $sms_data['module_type'] = 'app_activation';
                    $sms_data['template_id'] = $templateData->header_info;
                    if (YII_ENV_DEV) {
                        //     Yii::$app->general->saveAlertNotification($model_data->mobile_no, $message, $sms_data, true);
                    } else {
                        Yii::$app->general->saveAlertNotification($model_data->mobile_no, $message, $sms_data, true);
                    }
                } else {
                    return false;
                }
            }
        } else {
            if ($appModelData[0]->is_block == 1) {
                $message = 'Your Login is blocked.';
            } else {
                $message = 'You are already login.';
            }
            $this->response['message'] = $message;
        }
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionVerification() {
        $appModel = new TblAppActivation();
        $appModel->setAttributes($this->post_data);
        $appModel->setAttributes($this->post_data['content']);
        $appModel->imei_no = $this->post_data['imei'];
        $appModel = $appModel->activationInfo($this->post_data);
        $data = [];
        if (!empty($appModel)) {
            $appModel->is_active = 1;
            $transaction = $this->generalModel->saveTransaction([$appModel], ['app verification', 'create']);
            if ($transaction !== 'customRedirect') {
                return FALSE;
            }
            $data['token'] = $appModel->token;
            $data['user_code'] = $appModel->code;
        }
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionInitialization() {
        $appModel = new TblAppActivation();
        $appModel->setAttributes($this->post_data);
        $appModel->setAttributes($this->post_data['content']);
        $appModel->imei_no = $this->post_data['imei'];
        $data = [];
        $api_list = [];
        $appModelData = $appModel->getActiveRecordData();
        if (!empty($appModelData)) {
            $master_call = [];
            $master_service_model = new TblAppMasterService();
            $master_service_data = $master_service_model->getAllData($appModelData->activation_id);
            if (!empty($master_service_data)) {
                foreach ($master_service_data as $master_service) {
                    $master_call_model = new TblAppMasterCall();
                    $master_call_model->activation_id = $appModelData->activation_id;
                    $master_call_model->request_url = $master_service->request_url;
                    $master_call_model->is_updated = 1;
                    $master_call[] = $master_call_model;
                    /* suggested by karan shah  */
                    if ($master_service->request_url != 'complaint/master-list') {
                        $api_list[] = $master_service->request_url;
                    }
                    /* suggested by karan shah  */
                    $transaction = $this->generalModel->saveTransaction($master_call, ['APP Master Call', 'create']);
                    if ($transaction !== 'customRedirect') {
                        return FALSE;
                    }
                }
            }
            if (empty($api_list)) {
                $master_service_call_model = new TblAppMasterCall();
                $master_service_call_model->activation_id = $appModelData->activation_id;
                $updated_services = $master_service_call_model->getUpdatedMasters();
                if (!empty($updated_services)) {
                    foreach ($updated_services as $updated_service) {
                        /* suggested by karan shah  */
                        if ($updated_service->request_url != 'complaint/master-list') {
                            $api_list[] = $updated_service->request_url;
                        }
                        /* suggested by karan shah  */
                    }
                }
            }
            $versionModel = new TblAppVersion();
            $version = $versionModel->getLatestVersion();

            $data['user_name'] = Yii::$app->general->getforeignkey($appModelData->userCode, 'name');
            $data['user_type'] = Yii::$app->general->getforeignkey($appModelData->userCode, 'vendor_type');
            $data['department'] = Yii::$app->general->getforeignkey($appModelData->userCode, 'department_code');
            $data['designation'] = Yii::$app->general->getforeignkey($appModelData->userCode, 'designation_code');
            $data['version_code'] = !empty($version) ? $version->version_code : '';
            $data['version_no'] = !empty($version) ? $version->version_no : '';
            $data['is_block'] = $appModelData->is_block;
            $data['master_api'] = $api_list;
            $data['server_time'] = date('Y-m-d H:i:s');
            $data['is_force_update'] = !empty($version) ? $version->is_force_update : 0;
            $data['allow_complaint_create'] = 0;
            $data['allow_debug'] = 0;
            if (!empty($appModelData->userCode)) {
                $data['allow_complaint_create'] = $appModelData->userCode->allow_complaint_create;
                $data['allow_debug'] = $appModelData->userCode->allow_debug;
            }
            $ftpDetail = [];
            $ftpDetail['host'] = '182.74.63.142';
            $ftpDetail['port'] = '9194';
            $ftpDetail['type'] = 'FTP';
            $ftpDetail['username'] = 'hims';
            $ftpDetail['password'] = '12345';
            $ftpDetail['directory_path'] = '/servicesupport/';
            $data['ftp_detail'] = $ftpDetail;
            $data['debugger_key'] = 'android_YTkzZDlhOWYtNTYxNy00NTQ5LTliNWItNzliNDFjMzc4MWQ4';
        }
        return $this->response['data'] = $data;
    }

    public function actionServerTime() {
        $data = [];
        $data['server_time'] = date('Y-m-d H:i:s');
        $this->response['data'] = $data;
        return $this->response;
    }

}
