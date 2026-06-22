<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use Yii;
use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\organisation\models\TblOrganisationMaster;

class InstallationController extends ChildController {

    public function actionMasterList() {
        $response = [];
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);
        if (!empty($req_data['svc'])) {
            $data = V1::getLabels($req_data['svc']);
            if (!empty($data) && !empty($data['sp'])) {
                $sp_name = $data['sp'];
                $sp_param = [];
                $param = !empty($data['param']) ? explode(',', $data['param']) : [];
                foreach ($param as $value) {
                    $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                    $sp_param[] = $param_val;
                }
                $installationData = \Yii::$app->general->getSpData($sp_name, $sp_param);
                if (!empty($installationData)) {
                    foreach ($installationData as $installation) {
                        $installation['company'] = '';
                        $installation['party'] = '';
                        $installation['plant'] = '';
                        $installation['mcc'] = '';
                        $orgCode = $installation['org_master_code'];
                        $orgType = $installation['org_master_type'];
                        unset($installation['org_master_code']);
                        unset($installation['org_master_type']);
                        if (!empty($orgCode) && $orgCode != 'N/A') {
                            $model = new TblOrganisationMaster();
                            $orgData = $model->getSequenceData($orgType, $orgCode);
                            $installation['company'] = !empty($orgData['Company']) ? $orgData['Company'] : 'N/A';
                            $installation['party'] = !empty($orgData['Party']) ? $orgData['Party'] : 'N/A';
                            $installation['plant'] = !empty($orgData['Plant']) ? $orgData['Plant'] : 'N/A';
                            $installation['mcc'] = !empty($orgData['MCC']) ? $orgData['MCC'] : 'N/A';
                        }
                        $data = V1::getLabels('installation/details');
                        if (!empty($data) && !empty($data['sp'])) {
                            $sp_name = $data['sp'];
                            $sp_param = [];
                            $param = !empty($data['param']) ? explode(',', $data['param']) : [];
                            foreach ($param as $value) {
                                $param_val = isset($installation[$value]) ? $installation[$value] : NULL;
                                $sp_param[] = $param_val;
                            }
                        }
                        $installation['compplainactivity'] = \Yii::$app->general->getSpData($sp_name, $sp_param);
                        $response[] = $installation;
                    }
                }
            }
        }
        return $this->response['data'] = $response;
    }

}
