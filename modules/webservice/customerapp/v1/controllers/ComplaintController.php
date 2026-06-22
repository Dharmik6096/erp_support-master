<?php

namespace app\modules\webservice\customerapp\v1\controllers;

use Yii;
use app\modules\webservice\controllers\CustomerChildController;
use app\modules\webservice\models\TblAppActivation;
use app\modules\complaint\models\TblComplaint;
use app\modules\complaint\models\TblComplaintHistory;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\complaint\models\TblComplaintDetailHistory;

class ComplaintController extends CustomerChildController {

    public function actionCloseComplaint() {
        $data = [];
        $req_content = $this->post_data['content'];
        $headers = $this->post_data['authentication_headers'];
        $appModel = new TblAppActivation();
        $appModel->setAttributes($headers);
        $appModel = $appModel->getTokenBaseData();
        $req_data = array_merge($req_content, $headers, $appModel);
        $message = 'Unable to save!';
        $success_id = [];
        $error_id = [];
        if (!empty($appModel)) {
            $saveModel = [];
            $historyModel = [];
            $msg = '';
            $complaintModel = new TblComplaint();
            $complaintModel->complaint_code = $req_data['complaint_code'];
            $modelCompalint = $complaintModel->getComplaint();
            if (!empty($modelCompalint)) {
                $complaintHistory = new TblComplaintHistory();
                Yii::$app->operation->history($modelCompalint, $complaintHistory, 'UPDATE');
                $historyModel[] = $complaintHistory;
                $modelCompalint->final_status_remarks = !empty($req_data['final_status_remarks']) ? $req_data['final_status_remarks'] : '';
                $modelCompalint->final_status_by = !empty($req_data['activation_id']) ? $req_data['activation_id'] : '';
                $modelCompalint->final_status = !empty($req_data['final_status']) ? $req_data['final_status'] : 0;
                $modelCompalint->final_status_from = 'CUSTOMER';
                $modelCompalint->final_status_at = date('Y-m-d H:i:s');
                if ($req_data['final_status'] == '2') {
                    $modelCompalint->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                    $msg = 'Complaint Re-Open';
                } else if ($req_data['final_status'] == '1') {
                    $msg = 'Complaint Close';
                }
                $saveModel[] = $modelCompalint;

                $complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                if ($modelCompalint->complaint_status == $complaint_status) {
                    $detailModel = TblComplaintDetail::find()->where(['complaint_code' => $modelCompalint->complaint_code])->all();
                    foreach ($detailModel as $detailData) {
                        $detailHistoryModel = new TblComplaintDetailHistory();
                        Yii::$app->operation->history($detailData, $detailHistoryModel, 'UPDATE');
                        $historyModel[] = $detailHistoryModel;
                        $detailData->complaint_status = Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
                        $saveModel[] = $detailData;
                    }
                }

                $transaction = $this->generalModel->saveTransaction($saveModel, $historyModel, [$msg, 'edit']);
                if ($transaction == 'customRedirect') {
                    $message = 'Successfully Saved!';
                } else {
                    $message = 'Unable to Saved!';
                    $this->response['status'] = 501;
                }
                $this->response['data'] = ['message' => $message];
                return $this->response;
            }
        }
    }

}
