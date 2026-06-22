<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use app\modules\webservice\controllers\ChildController;
use Yii;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\webservice\components\HttpRequest;
use app\modules\employee\models\TblEmployeeAttendance;
use app\modules\employee\models\TblEmployeeAttendanceHistory;
use app\modules\employee\models\TblEmployeeLeaveDetail;
use app\modules\expense\models\TblExpenseDetail;
use app\modules\expense\models\TblExpenseFor;
use app\modules\expense\models\TblExpenseMaster;
use app\modules\inventory\models\TblMaterialStock;

class RealtimeServicesController extends ChildController {

    public function actionCreateEmployeeAttendance() {
        $data = [];
        $post_data = $this->post_data;
        $user_code = !empty($post_data['user_id']) ? $post_data['user_id'] : NULL;
        $message = 'Unable to save!';
        if (!empty($post_data['content'])) {
            $attData = $post_data['content'];
            $punchType = strtolower($attData['punch_type']);
            $timeField = $punchType . '_time';
            $latLongField = $punchType . '_lat_long';
            $descField = $punchType . '_desc';
            $model = new TblEmployeeAttendance();
            $model->date = date('Y-m-d');
            $model->employee_code = $user_code;
            $model_data = $model->getExistRecords();
            $childModel = [];
            if (!empty($model_data)) {
                $model = $model_data;
                $historyModel = new TblEmployeeAttendanceHistory();
                Yii::$app->operation->history($model, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
            } else {
                $model->employee_attendance_code = (string) Yii::$app->general->getUniqueKey();
            }
            if (empty($model->{$timeField})) {
                $model->{$timeField} = date('H:i:s');
                $model->{$latLongField} = $attData['lat_long'];
                $model->{$descField} = $attData['desc'];
                $transaction = $this->generalModel->saveTransaction([$model], [], $childModel, ['employee attendance', 'create']);
                if ($transaction == 'customRedirect') {
                    $message = 'Successfully Saved!';
                }
            }
        }
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }
    
    public function actionCreateEmployeeLeave() {
        $data = [];
        $master = [];
        $post_data = $this->post_data;
        $user_code = !empty($post_data['user_id']) ? $post_data['user_id'] : NULL;
        $message = 'Unable to save!';
        if (!empty($post_data['content'])) {
            $attData = $post_data['content'];
            $model = new TblEmployeeLeaveDetail();
            $childModel = [];
            if (empty($attData->leave_detail_code)) {
                $model->attributes = $attData;
                $model->created_by = $user_code;
                if ($model->validate()) {
                    $transaction = $this->generalModel->saveTransaction([$model], [], [], ['employee leave', 'create']);
                    if ($transaction == 'customRedirect') {
                        $message = 'Successfully Saved!';
                    }
                }
            }
        }
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionCheckStock() {
        $data = [];
        $master = [];
        $post_data = $this->post_data;
        $user_code = !empty($post_data['user_id']) ? $post_data['user_id'] : NULL;
        $message = 'Unable to fetch!';
        if (!empty($post_data['content'])) {
            $attData = $post_data['content'];
            $model = new TblMaterialStock();
            $stockQty = $model->getUserStockAPI($attData['product_code'],$attData['user_code']);
            if ($stockQty > 0) {
                $message = "Successfully fetched stocks";
                $data['flag'] = true;
                $data['qty'] = $stockQty;
            }
            else{
                $data['flag'] = false;
                $data['qty'] = $stockQty;
            }
        }
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }
}