<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use app\modules\webservice\controllers\ChildController;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use Yii;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\webservice\components\HttpRequest;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;
use app\modules\trip\models\TblTripRequest;
use app\modules\trip\models\TblTripDetail;
use app\modules\trip\models\TblTripRequestHistory;
use app\modules\trip\models\TblTripDetailHistory;
use app\modules\trip\models\TblTripSubordinates;
use app\modules\trip\models\TblTripSubordinatesHistory;
use yii\helpers\ArrayHelper;

class TripRequestController extends ChildController {

    public function actionSaveDetails() {
        $data = [];
        $post_data = $this->post_data;
        $user_code = !empty($post_data['user_id']) ? $post_data['user_id'] : NULL;
        $message = 'Unable to save!';
        $updateRecord = false;
        if (!empty($post_data['content'])) {
            $tr_data = $post_data['content'];
            $tripRecords = array_merge($tr_data, $this->post_data);
            $model = new TblTripRequest();
            $model->setAttributes($post_data);
            $model->setAttributes($tr_data);
            $model->user_code = $user_code;
            $autoInc = 0;
            $childModel = [];
            $delete = [];
            if (!empty($model->trip_code)) {
                $modelData = $model->findOne($model->trip_code);
                if (!empty($modelData)) {
                    $historyModel = new TblTripRequestHistory();
                    $historyModel->history_created_by = $user_code;
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $childModel[] = $historyModel;
                    $model = $modelData;
                    $model->setAttributes($post_data);
                    $model->setAttributes($tr_data);
                    $model->updated_by = $user_code;
                    $updateRecord = true;
                }
            } else {
                $model->trip_code = Yii::$app->general->getUniqueKey($autoInc);
                $model->trip_no = $model->getTripNo();
                $model->status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
                $model->created_by = $user_code;
                $autoInc++;
            }
            if (!empty($tr_data['trip_details'])) {
                $tripDetails = $tr_data['trip_details'];
                foreach ($tripDetails as $tripDetail) {
                    $tripDetailModel = new TblTripDetail();
                    $tripDetailModel->setAttributes($post_data);
                    $tripDetailModel->setAttributes($tripDetail);
                    $tripDetailModel->region_code = !empty($tripDetailModel->region_code) ? $tripDetailModel->region_code : $model->region_code; 
                    $tripDetailModel->travelling_mode = !empty($tripDetailModel->travelling_mode) ? $tripDetailModel->travelling_mode : $model->travelling_mode; 
                    $tripDetailModel->trip_code = $model->trip_code;
                    if (!empty($tripDetailModel->trip_detail_code)) {
                        $tripDetailModelData = $tripDetailModel->findOne($tripDetailModel->trip_detail_code);
                        if (!empty($tripDetailModelData)) {
                            $historyModel = new TblTripDetailHistory();
                            $historyModel->history_created_by = $user_code;
                            Yii::$app->operation->history($tripDetailModelData, $historyModel, 'UPDATE');
                            $childModel[] = $historyModel;
                            $tripDetailModel = $tripDetailModelData;
                            $tripDetailModel->setAttributes($post_data);
                            $tripDetailModel->setAttributes($tripDetail);
                            $tripDetailModel->updated_by = $user_code;
                            $updateRecord = true;
                        }
                    } else {
                        $tripDetailModel->trip_detail_code = Yii::$app->general->getUniqueKey($autoInc);
                        $tripDetailModel->created_by = $user_code;
                        $autoInc++;
                    }
                    $tripDetailModel->user_code = $user_code;
                    $tripDetailModel->is_visited = 0;
                    $childModel[] = $tripDetailModel;
                }
            }

            if (!empty($post_data['content']['delete_details'])) {
                $deleteRecords = $post_data['content']['delete_details'];
                $tripDetailModel = new TblTripDetail();
                $deleteTripDetailRecords = $tripDetailModel->getRecords($deleteRecords);
                if (!empty($deleteTripDetailRecords)) {
                    foreach ($deleteTripDetailRecords as $deleteTripDetailRecord) {
                        $historyModel = new TblTripDetailHistory();
                        $historyModel->history_created_by = $user_code;
                        Yii::$app->operation->history($deleteTripDetailRecord, $historyModel, 'DELETE');
                        $childModel[] = $historyModel;
                        $deleteTripDetailRecord->scenario = 'deleteRecord';
                        $delete[] = $deleteTripDetailRecord;
                        $updateRecord = true;
                    }
                }
            }

            $subOrdinates = !empty($tripRecords['sub_ordinates']) ? $tripRecords['sub_ordinates'] : [];
            if (!empty($model->trip_code)) {
                $modelData = $model->findOne($model->trip_code);
                if (!empty($modelData)) {
                    $oldSubord = TblTripSubordinates::find()->where(['trip_code' => $model->trip_code])->all();
                    $oldSubord = ArrayHelper::map($oldSubord, 'user_code', 'user_code');
                    if (!empty($oldSubord)) {
                        $newSelected = [];
                        if (!empty($subOrdinates)) {
                            $newSelected = $subOrdinates;
                        }
                        $oldSelected = [];
                        if (!empty($oldSubord)) {
                            $oldSelected = array_keys($oldSubord);
                        }
                        $subOrdinates = array_diff($newSelected, $oldSelected);
                        $toRevoke = array_diff($oldSelected, $newSelected);
                    }
                    $type = 'edit';
                }
            }
            if (!empty($subOrdinates)) {
                foreach ($subOrdinates as $userCode) {
                    $subord_model = new TblTripSubordinates();
                    $subord_model->trip_code = $model->trip_code;
                    $subord_model->user_code = $userCode;
                    $childModel[] = $subord_model;
                }
            }
            if (!empty($toRevoke)) {
                foreach ($toRevoke as $removeKey) {
                    $txnDetailModel = new TblTripSubordinates();
                    $txnDetailModel->user_code = $removeKey;
                    $txnDetailModel->trip_code = $model->trip_code;
                    $txnDetailModelData = $txnDetailModel->getRecord();
                    if (!empty($txnDetailModelData)) {
                        $delete[] = $txnDetailModelData;
                        $historyModel = new TblTripSubordinatesHistory();
                        Yii::$app->operation->history($txnDetailModelData, $historyModel, 'DELETE');
                        $child_model[] = $historyModel;
                    }
                }
            }
            $transaction = $this->generalModel->saveDeleteTransaction([$model], $childModel, $delete, ['transactional data', 'create']);
            if ($transaction == 'customRedirect') {
                $message = $updateRecord ? 'Successfully Updated!' : 'Successfully Saved!';
            }
        }
        $data['message'] = $message;
        $this->response['message'] = $message;
        $this->response['data'] = $data;
        return $this->response;
    }

    public function actionList() {
        $req_content = $this->post_data['content'];
        $req_data = array_merge($req_content, $this->post_data);
        $response = [];
        $svc = $req_data['svc'];
        $data = V1::getLabels($svc);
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
        $tripData = \Yii::$app->general->getSpData($sp_name, $sp_param);
        if (!empty($tripData)) {
            $subOrdData = V1::getLabels('trip-request/subordinates');
            $sp_name = $subOrdData['sp'];
            foreach ($tripData as $trip) {
                $req_data['trip_code'] = $trip['trip_code'];
                $sp_param = [];
                $param = !empty($subOrdData['param']) ? explode(',', $subOrdData['param']) : [];
                foreach ($param as $value) {
                    $param_val = isset($req_data[$value]) ? $req_data[$value] : NULL;
                    $sp_param[] = $param_val;
                }
                $subOrdinates = \Yii::$app->general->getSpData($sp_name, $sp_param);
                $detailData = $trip;
                $subOrds = ArrayHelper::map($subOrdinates, 'user_code', function($subOrdinates) {
                            return $subOrdinates['user_code'];
                        });
                $subOrds = !empty($subOrds) ? array_values($subOrds) : $subOrds;
                $detailData['subOrdinates'] = $subOrds;
                $subOrdinates;
                $response[] = $detailData;
            }
        }
        $this->response['data'] = $response;
        return $this->response;
    }

}
