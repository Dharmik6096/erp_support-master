<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use Yii;
use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\pms\models\TblPmsMaster;
use app\modules\pms\models\TblPmsDetail;
use app\modules\pms\models\TblPmsActivity;

class PmsController extends ChildController {

    public function actionCreate() {
        $reqData = $this->post_data;
        $saveData = !empty($reqData['content']) ? $reqData['content'] : [];
        $master = [];
        $child = [];
        $message = 'Unable to save!';
        if (!empty($saveData)) {
            $model = new TblPmsMaster();
            $model->setAttributes($saveData);
            $model->pms_master_code = (string) Yii::$app->general->getUniqueKey();
            $model->pms_datetime = date('Y-m-d H:i:s');
            $status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
            $model->approval_status = $status;
            $model->pms_status = $status;
            $master[] = $model;
            Yii::$app->general->setAttachment($child, $model, [], $model->pms_master_code);
            if (!empty($saveData['machine_details'])) {
                $i = 0;
                $machineDetails = $saveData['machine_details'];
                foreach ($machineDetails as $machineDetail) {
                    $detailModel = new TblPmsDetail();
                    $detailModel->setAttributes($machineDetail);
                    $detailModel->setAttributes($model->getAttributes());
                    $detailModel->user_code = !empty($reqData['user_id']) ? $reqData['user_id'] : $detailModel->user_code;
                    $detailModel->pms_master_code = $model->pms_master_code;
                    $detailModel->pms_detail_code = (string) Yii::$app->general->getUniqueKey($i);
                    $child[] = $detailModel;

                    $i++;
                    if (!empty($machineDetail['machine_que'])) {
                        $machineQues = $machineDetail['machine_que'];
                        foreach ($machineQues as $machineQue) {
                            $activityModel = new TblPmsActivity();
//                            $activityModel->setAttributes($model->getAttributes());
                            $activityModel->setAttributes($detailModel->getAttributes());
                            $activityModel->setAttributes($machineQue);
                            $activityModel->pms_detail_code = $detailModel->pms_detail_code;
                            $activityModel->pms_master_code = $detailModel->pms_master_code;
                            $child[] = $activityModel;
                        }
                    }
                }
            }
            $transaction = $this->generalModel->saveTransaction($master, [], $child, ['pms data', 'create']);
            if ($transaction == 'customRedirect') {
                $message = 'Successfully Saved!';
            }
        }
        $this->response['message'] = $message;
        $this->response['data'] = [];
        return $this->response;
    }

    public function actionMasterList() {
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);
        $response = [];
        $data = V1::getLabels('pms/master-list');
        $sp_name = $data['sp'];
        if (!empty($data) && !empty($data['sp'])) {
            $sp_name = $data['sp'];
            $sp_param = [];
            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
            foreach ($param as $value) {
                $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                $sp_param[] = $param_val;
            }
        }
        $pms_data = \Yii::$app->general->getSpData($sp_name, $sp_param);
        $sp_param = [];
        if (!empty($pms_data)) {
            foreach ($pms_data as $pms) {
                $req_data['pms_master_code'] = $pms['pms_master_code'];
                $data = V1::getLabels('pms/details');
                $sp_name = $data['sp'];
                if (!empty($data) && !empty($data['sp'])) {
                    $sp_name = $data['sp'];
                    $sp_param = [];
                    $param = !empty($data['param']) ? explode(',', $data['param']) : [];
                    foreach ($param as $value) {
                        $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                        $sp_param[] = $param_val;
                    }
                }
                $detailData = [];
                $detailData = $pms;
                $machineDetails = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $detailData['machineDetails'] = $machineDetails;
                if (!empty($machineDetails)) {
                    foreach ($machineDetails as $key => $machineDetail) {
                        $req_data['pms_detail_code'] = $machineDetail['pms_detail_code'];
                        $data = V1::getLabels('pms/activity');
                        $sp_name = $data['sp'];
                        if (!empty($data) && !empty($data['sp'])) {
                            $sp_name = $data['sp'];
                            $sp_param = [];
                            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
                            foreach ($param as $value) {
                                $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                                $sp_param[] = $param_val;
                            }
                            $machineQue = \Yii::$app->general->getSpData($sp_name, $sp_param);
                            $detailData['machineDetails'][$key]['machineQue'] = $machineQue;
                        }
                    }
                }

//                $data = V1::getLabels('pms/activity');
//                $sp_name = $data['sp'];
//                $comp['activityData'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $response[] = $detailData;
            }
        }
        return $this->response['data'] = $response;
    }

}
