<?php

namespace app\modules\webservice\customerapp\v1\controllers;

use Yii;
use app\modules\webservice\controllers\CustomerChildController;
use app\modules\webservice\customerapp\v1\V1;
use app\modules\webservice\models\TblAppActivation;
use app\modules\general\models\TblServiceFeedback;
use app\models\GeneralModel;
use app\modules\inventory\models\TblDispatchVlcc;

class CustomServiceController extends CustomerChildController {

    public function actionDeviceList() {
        $response = [];
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);

        if (!empty($req_data['authentication_headers']['svc'])) {
            $data = V1::getLabels('device/list');
            if (!empty($data) && !empty($data['sp'])) {
                $sp_name = $data['sp'];
                $sp_param = [];
                $appModel = new TblAppActivation();
                $appModel->setAttributes($req_data['authentication_headers']);
                $appModel = $appModel->getTokenBaseData();
                $appModel = !empty($appModel) ? $appModel : [];

                $param = !empty($data['param']) ? explode(',', $data['param']) : [];
                $moNo = $appModel['mobile_no'];
                foreach ($param as $value) {
                    $param_val = isset($appModel[$value]) ? $appModel[$value] : NULL;
                    $sp_param[] = $param_val;
                }
                $deviceList = [];
                $machineDetail = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $child = [];
                if (!empty($machineDetail)) {
                    $i = 0;
                    foreach ($machineDetail as $machine) {
                        $child['deviceList'][$i] = $machine;
                        $data = V1::getLabels('complaint-sub-type/list');
                        $sp_name = 'sp_app_customer_v1_device_complaint_sub_type_list';
                        $sp_param = [];
                        $sp_param[] = $machine['product_code'];
                        $child['deviceList'][$i]['compliantSubType'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                        $deviceList[] = $child;
                        $i++;
                    }
                }
                $fbdata = V1::getLabels('complaint-feedback/list');
                $sp_name = 'sp_app_customer_v1_complaint_feedback_list';
                $response = $child;
                $fb_sp_param = [];
                $fb_sp_param[] = $moNo;
                $feedBackRecord = \Yii::$app->general->getSpData($sp_name, $fb_sp_param);
                $response['feedback'] = !empty($feedBackRecord[0]) ? $feedBackRecord[0] : new \stdClass();
            }
        }
        return $this->response['data'] = $response;
    }

    public function actionFeedbackSave() {
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']['question']);
        $req_data = $this->post_data;
        $saveModel = [];
        $queData = isset($req_content['question']) ? $req_content['question'] : '';
        $auto_inc = 1;
        if (!empty($queData)) {
            $content = $req_data['content'];
            foreach ($queData as $data) {
                $serviceModel = new TblServiceFeedback();
                $serviceModel->setAttributes($content);
                $serviceModel->service_feedback_code = (string) Yii::$app->general->getCodeAutoIncrement($serviceModel, $auto_inc);
                $serviceModel->setAttributes($data);
                $saveModel[] = $serviceModel;
                $auto_inc++;
            }
        }
        $generalModel = new GeneralModel();
        $transaction = $generalModel->saveTransaction($saveModel, ['Feedback Master', 'create']);
        if ($transaction == 'customRedirect') {
            $message = 'Successfully Saved!';
        } else {
            $message = 'Unable to Saved!';
            $this->response['status'] = 501;
        }
        $this->response['data'] = ['message' => $message];
        return $this->response;
    }

    public function actionUserDetails() {
        $req_content = $this->post_data['content'];
        $headers = $this->post_data['authentication_headers'];
        unset($this->post_data['content']);
        $appModel = new TblAppActivation();
        $appModel->setAttributes($headers);
        $appModelData = $appModel->getTokenBaseData();
        if (!empty($appModelData)) {
            $DispModel = new TblDispatchVlcc();
            $DispModel->contact_person_no = $appModelData['mobile_no'];
            $dispData = $DispModel->getDispDetail();
            $projectName = '';
            if (!empty($dispData)) {
                $projectName = Yii::$app->general->getforeignkey($dispData->projectCode, 'project_name');
            }
            $data['project_name'] = $projectName;
            $data['contact_person'] = !empty($dispData) ? $dispData->contact_person : '';
            $data['mobile_no'] = !empty($dispData) ? $dispData->contact_person_no : '';
            $data['vlcc_name'] = !empty($dispData) ? $dispData->vlcc_name : '';
            $data['vlcc_code'] = !empty($dispData) ? $dispData->vlcc_code : '';
        }
        $this->response['data'] = $data;
        return $this->response;
    }

}
