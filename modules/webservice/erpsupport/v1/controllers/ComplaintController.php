<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use Yii;
use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\erpsupport\v1\V1;

class ComplaintController extends ChildController {

    public function actionMasterList() {
        $complaint_data = $this->UpdatedMaster();
        $response = [];
        if ($complaint_data) {
            $req_content = $this->post_data['content'];
            $req_data = array_merge($req_content, $this->post_data);
            foreach ($complaint_data as $comp) {
                $req_data['complaint_code'] = $comp['complaint_code'];
                $data = V1::getLabels('complaint/details');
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
                $comp['detailData'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $data = V1::getLabels('complaint/assignment');
                $sp_name = $data['sp'];
                $comp['assignmentData'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $response[] = $comp;
            }
        }
        return $this->response['data'] = $response;
    }

    public function actionBiMasterList() {
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);
        $svc = $req_data['svc'];
        $data = V1::getLabels($svc);
        $sp_name = $data['sp'];
        $sp_param = [];
        $response = [];
        $param = !empty($data['param']) ? explode(',', $data['param']) : [];
        foreach ($param as $value) {
            $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
            $sp_param[] = $param_val;
        }
        $complaint_data = \Yii::$app->general->getSpData($sp_name, $sp_param);
        foreach ($complaint_data as $comp) {
            $req_data['complaint_code'] = $comp['complaint_code'];
            $data = V1::getLabels('complaint/details');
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
            $comp['detailData'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
            $data = V1::getLabels('complaint/assignment');
            $sp_name = $data['sp'];
            $comp['assignmentData'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
            $response[] = $comp;
        }
        return $this->response['data'] = $response;
    }

}
