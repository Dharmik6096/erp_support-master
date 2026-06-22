<?php

namespace app\modules\trip\controllers;

use Yii;
use app\modules\trip\models\TblTripRequest;
use app\modules\trip\models\TblTripRequestSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\trip\models\TblTripDetail;
use app\modules\trip\models\TblTripTransaction;
use yii\widgets\ActiveForm;
use yii\web\Response;
use app\modules\trip\models\TblTripDetailSearch;
use app\modules\trip\models\TblTripTransactionSearch;
use app\modules\trip\models\TblTripRequestHistory;
use app\modules\trip\models\TblTripDetailHistory;
use app\modules\trip\models\TblTripTransactionHistory;
use yii\helpers\Url;
use app\modules\trip\models\TblTripTransactionDetail;
use app\modules\trip\models\TblTripTransactionDetailHistory;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblProposedParty;
use app\modules\trip\models\TblTripSubordinates;
use app\modules\trip\models\TblTripSubordinatesHistory;
use app\modules\trip\models\TblTripParticipants;
use app\modules\trip\models\TblTripParticipantsHistory;
use app\modules\trip\models\TblTripParticipantsSearch;
use app\modules\trip\models\TblTripTransactionDetailSearch;
use yii\helpers\Json;
use app\modules\complaint\models\TblAttachment;
use app\modules\sms\models\TblAlertNotification;
use app\modules\sms\models\TblApiMaster;
use app\models\GeneralModel;

/**
 * Default controller for the `trip` module
 */
class DefaultController extends Controller {

    public $freeAccessActions = ['approve-trip'];

    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex() {
        return $this->render('index');
    }

    public function actionApproveTrip($trip_code = '', $user_code = '') {
        $model = new TblTripRequest();
        $model = $model->findOne($trip_code);
        $model->scenario = 'ApproveStatus';
        if (Yii::$app->request->post()) {
            $childModel = [];
            $model->load(Yii::$app->request->post());
            $modelData = $model->findOne($model->trip_code);
            $historyModel = new TblTripRequestHistory();
            Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;
            $modelData->status = $model->status;
            $modelData->status_remarks = $model->status_remarks;
            $modelData->approved_by = $user_code;
            $master = [];
            $master[] = $modelData;
            $trpDetailModel = new TblTripDetail();
            $trpDetailModel->trip_code = $model->trip_code;
            $tripDetailData = $trpDetailModel->getData();
            if (!empty($tripDetailData)) {
                foreach ($tripDetailData as $tripDetail) {
                    $historyModel = new TblTripDetailHistory();
                    Yii::$app->operation->history($tripDetail, $historyModel, 'UPDATE');
                    $childModel[] = $historyModel;
                    $tripDetail->status = $modelData->status;
                    $tripDetail->status_remarks = $modelData->status_remarks;
                    $tripDetail->approved_by = $modelData->approved_by;
                    $master[] = $tripDetail;
                }
            }
            $generalModel = new GeneralModel();
            $transaction = $generalModel->saveTransaction($master, [], $childModel, ['Trip Approval', 'edit']);
            if ($transaction == 'customRedirect') {
                $this->redirect(Url::to(['/trip/default/approve-reject-trip', 'trip_code' => $model->trip_code, 'user_code' => $user_code]));
                return;
            }
        }
        return $this->renderAjax('trip_approve', [
                    'model' => $model,
                    'user_code' => $user_code
        ]);
    }

    public function actionUpdateTripDetailRecord() {
        $model = new TblTripDetail();
        if (Yii::$app->request->post()) {
            $model->setAttributes(Yii::$app->request->post());
            if (!empty($model->trip_detail_code)) {
                $childModel = [];
                $modelData = $model->findOne($model->trip_detail_code);
                if (!empty($modelData)) {
                    $historyModel = new TblTripDetailHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $childModel[] = $historyModel;
                    $modelData->priority = $model->priority;
                    $modelData->substitute = $model->substitute;
                    $generalModel = new GeneralModel();
                    $transaction = $generalModel->saveTransaction([$modelData], [], $childModel, ['Trip Detail', 'edit']);
                }
            }
        }
    }

    public function actionApproveTripDetail() {
        $model = new TblTripDetail();
        $data['status'] = 'error';
        if (Yii::$app->request->post()) {
            $postData = Yii::$app->request->post();
            $approvedBy = $postData['approvedBy'];
            $model->setAttributes($postData);
            $master = [];
            $child_model = [];
            $modelData = $model->findOne($model->trip_detail_code);
            if (!empty($modelData)) {
                $historyModel = new TblTripDetailHistory();
                Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                $child_model[] = $historyModel;
                $modelData->status_remarks = $model->status_remarks;
                $statusCode = Yii::$app->general->getGeneralMasterCode('trip_status', 'Approved');
                $modelData->status = $statusCode;
                $modelData->approved_by = $approvedBy;
                $master[] = $modelData;

                $tripDetailData = $modelData->getData();
                $statusRecords = ArrayHelper::map($tripDetailData, 'trip_detail_code', 'status');
                unset($statusRecords[$modelData->trip_detail_code]);
                $statusRecords = array_values(array_unique($statusRecords));
                if (count($statusRecords) <= 1 && $statusRecords[0] == $statusCode) {
                    $tripModel = new TblTripRequest();
                    $tripModel->trip_code = $modelData->trip_code;
                    $tripModelData = $tripModel->findOne($tripModel->trip_code);
                    if (!empty($tripModelData)) {
                        $historyModel = new TblTripRequestHistory();
                        Yii::$app->operation->history($tripModelData, $historyModel, 'UPDATE');
                        $child_model[] = $historyModel;
                        $tripModelData->status = $statusCode;
                        $tripModelData->approved_by = $approvedBy;
                        $master[] = $tripModelData;
                    }
                }

                $generalModel = new GeneralModel();
                $transaction = $generalModel->saveTransaction($master, [], $child_model, ['Trip Detail Approve', 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    $data = ['status' => 'success', 'message' => Yii::t('app', 'Trip Detail Successfully Approved')];
                }
            }
        }
        Yii::$app->response->format = Response::FORMAT_JSON;
        return $data;
    }

    public function actionRejectTripDetail() {
        $model = new TblTripDetail();
        $data['status'] = 'error';
        if (Yii::$app->request->post()) {
            $postData = Yii::$app->request->post();
            $approvedBy = $postData['approvedBy'];
            $model->setAttributes($postData);
            $master = [];
            $child_model = [];
            $modelData = $model->findOne($model->trip_detail_code);
            if (!empty($modelData)) {
                $historyModel = new TblTripDetailHistory();
                Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                $child_model[] = $historyModel;
                $modelData->status_remarks = $model->status_remarks;
                $statusCode = Yii::$app->general->getGeneralMasterCode('trip_status', 'Rejected');
                $modelData->status = $statusCode;
                $modelData->approved_by = $approvedBy;
                $master[] = $modelData;

                $tripDetailData = $modelData->getData();
                $statusRecords = ArrayHelper::map($tripDetailData, 'trip_detail_code', 'status');
                unset($statusRecords[$modelData->trip_detail_code]);
                $statusRecords = array_values(array_unique($statusRecords));
                if (count($statusRecords) <= 1 && $statusRecords[0] == $statusCode) {
                    $tripModel = new TblTripRequest();
                    $tripModel->trip_code = $modelData->trip_code;
                    $tripModelData = $tripModel->findOne($tripModel->trip_code);
                    if (!empty($tripModelData)) {
                        $historyModel = new TblTripRequestHistory();
                        Yii::$app->operation->history($tripModelData, $historyModel, 'UPDATE');
                        $child_model[] = $historyModel;
//                        $tripModelData->status_remarks = $model->status_remarks;
                        $tripModelData->status = $statusCode;
                        $tripModelData->approved_by = $approvedBy;
                        $master[] = $tripModelData;
                    }
                }

                $generalModel = new GeneralModel();
                $transaction = $generalModel->saveTransaction($master, [], $child_model, ['Trip Detail Approve', 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    $data = ['status' => 'success', 'message' => Yii::t('app', 'Trip Detail Reject Successfully')];
                }
            }
        }
        Yii::$app->response->format = Response::FORMAT_JSON;
        return $data;
    }

    public function actionApproveRejectTrip($trip_code, $user_code) {
        $model = new TblTripRequest();
        $detailModel = new TblTripDetail();
        $model = $model->findOne($trip_code);
        $searchModel = new TblTripDetailSearch();
        $searchModel->trip_code = $model->trip_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('approve_reject_trip_detail', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'user_code' => $user_code
        ]);
    }

    public function actionTripDetailView($trip_detail_code) {
        $model = new TblTripDetail();
        $detailModel = new TblTripTransaction();
        $model = $model->findOne($trip_detail_code);
        $searchModel = new TblTripTransactionSearch();
        $searchModel->trip_detail_code = $model->trip_detail_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->renderAjax('trip_detail_view', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
