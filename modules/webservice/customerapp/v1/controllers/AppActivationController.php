<?php

namespace app\modules\webservice\customerapp\v1\controllers;

use app\modules\webservice\controllers\CustomerChildController;
use app\modules\webservice\models\TblAppActivation;
use webvimark\modules\UserManagement\models\User;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use Yii;
use app\modules\organisation\models\TblDcs;
use app\modules\webservice\models\TblAppMasterService;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppVersion;
use app\modules\inventory\models\TblDispatchVlcc;
use app\modules\inventory\models\TblDispatchDetailVlcc;
use app\modules\inventory\models\TblDispatchDetailVlccTemp;
use app\modules\inventory\models\TblDispatchVlccTemp;
use app\modules\complaint\models\TblAttachment;
use app\models\GeneralModel;
use yii\imagine\Image;
use yii\web\UploadedFile;
use app\modules\sms\models\TblAlertTemplate;

class AppActivationController extends CustomerChildController {

    public function actionRegister() {
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']['machine_details']);
        $req_data = $this->post_data;
        $saveModel = [];
        $detailModel = [];
        $generalModel = new GeneralModel();
        $machineData = isset($req_content['machine_details']) ? $req_content['machine_details'] : '';
        $auto_inc = 1;
        if (!empty($machineData)) {
            $content = $req_data['content'];
            $masterModel = new TblDispatchVlccTemp();
            $masterModel->setAttributes($content);
            $masterModel->dispatch_vlcc_code_temp = (string) Yii::$app->general->getUniqueKey($auto_inc);
            $saveModel[] = $masterModel;
            $detail_key_array = [];
            foreach ($machineData as $data) {
                $detailModel = new TblDispatchDetailVlccTemp();
                $detailModel->setAttributes($content);
                $detailModel->setAttributes($data);
                $detailModel->dispatch_detail_vlcc_code_temp = (string) Yii::$app->general->getUniqueKey($auto_inc);
                $detailModel->dispatch_vlcc_code_temp = $masterModel->dispatch_vlcc_code_temp;
                $detail_key_array[$detailModel->machine_code . '_' . $detailModel->machine_sr_no] = $detailModel->dispatch_detail_vlcc_code_temp;
                $saveModel[] = $detailModel;
                $auto_inc++;
            }
            $child = [];
            if (!empty($_FILES)) {
                $this->setAttachment($child, $detailModel, $_FILES, $detail_key_array);
            }
        }
        $transaction = $generalModel->saveTransaction($saveModel, [], $child, ['Feedback Master', 'create']);
        if ($transaction == 'customRedirect') {
            $message = 'Successfully Saved!';
        } else {
            $message = 'Unable to Saved!';
            $this->response['status'] = 501;
        }
        $this->response['data'] = ['message' => $message];
        return $this->response;
    }

    public function actionVerification() {
        $appModel = new TblAppActivation();
        $otpcontent = $this->post_data['content'];
        $tokencontent = $this->post_data['authentication_headers'];
        $content = array_merge($otpcontent, $tokencontent);
        $appModel->setAttributes($content);
        $appModel = $appModel->activationInformation($content);
        $data = [];
        if (!empty($appModel)) {
            $appModel->is_active = 1;
            $transaction = $this->generalModel->saveTransaction([$appModel], ['app verification', 'create']);
            if ($transaction !== 'customRedirect') {
                return FALSE;
            }
            $DispModel = new TblDispatchVlcc();
            $DispModel->contact_person_no = $appModel->mobile_no;
            $dispData = $DispModel->getDispDetail();
            $projectName = '';
            if (!empty($dispData)) {
                $projectName = Yii::$app->general->getforeignkey($dispData->projectCode, 'project_name');
            }
            $data['token'] = $appModel->token;
            $data['project_name'] = $projectName;
            $data['contact_person'] = !empty($dispData) ? $dispData->contact_person : '';
            $data['mobile_no'] = !empty($dispData) ? $dispData->contact_person_no : '';
            $data['vlcc_name'] = !empty($dispData) ? $dispData->vlcc_name : '';
            $data['vlcc_code'] = !empty($dispData) ? $dispData->vlcc_code : '';
        }
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionLogin() {
        $data = [];
        $content = $this->post_data['content'];
        $mobNo = $content['mobile_no'];
        $DispModel = new TblDispatchVlcc();
        $DispModel->contact_person_no = $mobNo;
        $dispData = $DispModel->getDispDetail();
        $DispTempModel = new TblDispatchVlccTemp();
        $DispTempModel->contact_person_no = $mobNo;
        $dispDataTemp = $DispTempModel->getDispDetail();
        if (!empty($dispData)) {
            $appModel = new TblAppActivation();
            $appModel->setAttributes($content);
            $appModel->type = '2';
            $appModel->code = $dispData->vlcc_code;
            $appModel->name = $dispData->contact_person;
            $appModel->vlc_name = $dispData->vlcc_name;
            $appModel->identity_code = NULL;
            if (YII_ENV_DEV) {
                $appModel->otp_code = 1234;
            } else {
                $appModel->otp_code = rand(1000, 9999);
            }
            $appModel->token = Yii::$app->security->generateRandomString(20);
            $appModel->version_no = 'v1';
            $appModel->orignating_timestamp = date('Y-m-d H:i:s');
            $master[] = $appModel;
            $existAppModelData = $appModel->getExistData();
            if (!empty($existAppModelData)) {
                foreach ($existAppModelData as $existAppModelRecord) {
                    $existAppModelRecord->is_active = 0;
                    $master[] = $existAppModelRecord;
                }
            }
            $transaction = $this->generalModel->saveTransaction($master, ['app registration', 'create']);
            if ($transaction == 'customRedirect') {
                $data['token'] = $appModel->token;
//                $message = 'Dear Your OTP Pin is ' . $appModel->otp_code . '.Enter this pin to login your account.';
                $templateModel = new TblAlertTemplate();
                $templateData = $templateModel->getMessage('SMS', 'customer_app_login');
                $message = str_replace('{otp}', $appModel->otp_code, $templateData->message);
                $sms_data = [];
                $sms_data['refecence_code'] = (string) $appModel->activation_id;
                $sms_data['module_type'] = 'app_activation';
                $sms_data['template_id'] = $templateData->header_info;
                Yii::$app->general->saveAlertNotification($content['mobile_no'], $message, $sms_data, true);
            } else {
                return false;
            }
        }

        $this->response['data'] = $data;
        if (empty($dispData) && !empty($dispDataTemp)) {
            $messages = 'Your Registration is under process once its confirmed we will let you know.';
            $this->response['data'] = ['message' => $messages];
        } elseif (empty($dispData) && empty($dispDataTemp)) {
            $messages = 'Data Not Available';
            $this->response['data'] = ['message' => $messages];
        }
        return $this->response;
    }

    private function setAttachment(&$child, $detailModel, $fileArray = '', $detail_key_array) {
        $uploads = UploadedFile::getInstancesByName("file");
        $auto_inc = 0;
        foreach ($uploads as $key => $file) {
            $without_extension = pathinfo($file->name, PATHINFO_FILENAME);
            $validFile = isset($detail_key_array[$without_extension]) ? $detail_key_array[$without_extension] : '';
            if (!empty($validFile)) {

                $file_name = $file->name;
                $path = Yii::$app->basePath . '/' . Yii::$app->params['import_image_path'] . '/' . $file_name; //Generate your save file path here;
                if ($file->saveAs($path)) {
                    $modelAttachment = new TblAttachment();
                    $modelAttachment->scenario = 'register';
                    $modelAttachment->attachment_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                    $file = Yii::$app->urlManager->createAbsoluteUrl('') . 'web/images/' . $file_name;
                    $modelAttachment->attachment = $file;
                    $modelAttachment->module_name = $detailModel->tableSchema->name;
                    $modelAttachment->module_code = $validFile;
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $modelAttachment->remarks = 'CUSTOMERAPP';
                    $modelAttachment->attachment_type = $ext;
                    // save thumbnail
                    $imagePath = Yii::getAlias('@webroot') . '/' . Yii::$app->params['import_image_path'];
                    $thumbnail_path = $imagePath . 'thumbnail';
                    $thumbnail_base_path = Yii::$app->urlManager->createAbsoluteUrl('') . Yii::$app->params['import_image_path'] . 'thumbnail';
                    if (Yii::$app->general->checkDirectory($thumbnail_path)) {
                        list($width, $height) = getimagesize($file);
                        $data = Image::thumbnail($file, 60, 60)->save($thumbnail_path . '/' . $file_name, ['quality' => 100]);
                        $modelAttachment->thumbnail = $thumbnail_base_path . '/' . $file_name;
                    }
                    $child[] = $modelAttachment;
                    $auto_inc++;
                }
            }
        }
    }

    public function actionLogout() {
        $messages = 'error';
        $datacontent = $this->post_data;
        $tokencontent = $this->post_data['authentication_headers'];
        $content = array_merge($datacontent, $tokencontent);
        $appModel = new TblAppActivation();
        $appModel->setAttributes($content);
        $appModel->type = '2';
        $appModel = $appModel->getActiveRecordCustomer();
        if (!empty($appModel)) {
            $appModel->is_active = 0;
            $transaction = $this->generalModel->saveTransaction([$appModel], ['app logout', 'create']);
            if ($transaction == 'customRedirect') {
                $messages = 'success';
            }
        }
        $this->response['data'] = ['message' => $messages];
        return $this->response;
    }

}
