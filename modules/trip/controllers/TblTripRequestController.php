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

/**
 * TblTripRequestController implements the CRUD actions for TblTripRequest model.
 */
class TblTripRequestController extends \app\controllers\ChildController {

    public $freeAccessActions = ['create-trip-detail', 'get-trip-detail-record', 'get-trip-transaction-record', 'validate-participant', 'view-trip-transaction-record', 'save-attachement', 'finalize-trip', 'temp', 'approve-reject-trip'];

    /**
     * Lists all TblTripRequest models.
     * @return mixed
     */
    public function actionIndex($list_type = 'card_view') {
        $searchModel = new TblTripRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new TblTripRequest();
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'list_type' => $list_type,
                    'model' => $model
        ]);
    }

    /**
     * Displays a single TblTripRequest model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TblTripRequest model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblTripRequest();
        $detail_model = new TblTripDetail();
        $subord_model = new TblTripSubordinates();
        $searchModel = new TblTripDetailSearch();
        $searchModel->trip_code = $model->trip_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $partyModel = new TblProposedParty();
        if ($model->load(Yii::$app->request->post())) {
            $type = 'create';
            $master_save = [];
            $child_model = [];
            $deleteModel = [];
            $toRevoke = [];
            $model->user_code = Yii::$app->session->get('UserCode');
            $subOrdinates = Yii::$app->request->post()['TblTripSubordinates']['user_code'];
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

                    $historyModel = new TblTripRequestHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $child_model[] = $historyModel;
                    $model = $modelData;
                    $model->load(Yii::$app->request->post());
                    $type = 'edit';
                }
            } else {
                $model->trip_code = !empty($model->trip_code) ? $model->trip_code : Yii::$app->general->getUniqueKey();
                $model->trip_no = $model->getTripNo();
            }
            if (!empty($subOrdinates)) {
                foreach ($subOrdinates as $userCode) {
                    $subord_model = new TblTripSubordinates();
                    $subord_model->trip_code = $model->trip_code;
                    $subord_model->user_code = $userCode;
                    $master_save[] = $subord_model;
                }
            }
            if (!empty($toRevoke)) {
                foreach ($toRevoke as $removeKey) {
                    $txnDetailModel = new TblTripSubordinates();
                    $txnDetailModel->user_code = $removeKey;
                    $txnDetailModel->trip_code = $model->trip_code;
                    $txnDetailModelData = $txnDetailModel->getRecord();
                    if (!empty($txnDetailModelData)) {
                        $deleteModel[] = $txnDetailModelData;
                        $historyModel = new TblTripSubordinatesHistory();
                        Yii::$app->operation->history($txnDetailModelData, $historyModel, DELETE);
                        $child_model[] = $historyModel;
                    }
                }
            }
            $model->from_date = !empty($model->from_date) ? date('Y-m-d', strtotime($model->from_date)) : NULL;
            $model->to_date = !empty($model->to_date) ? date('Y-m-d', strtotime($model->to_date)) : NULL;
            $model->status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
            $master_save[] = $model;
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveDeleteTransaction($master_save, $child_model, $deleteModel, ['Trip Request', $type]);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    return ['status' => 'success', 'message' => $msg, 'trip_code' => $model->trip_code];
                }
            } else {
                return ActiveForm::validate($model);
            }
        }

        return $this->render('create', [
                    'model' => $model,
                    'detail_model' => $detail_model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'partyModel' => $partyModel,
                    'subord_model' => $subord_model
        ]);
    }

    public function actionCreateTripDetail() {
        $model = new TblTripDetail();
        $searchModel = new TblTripDetailSearch();
        if ($model->load(Yii::$app->request->post())) {
            $child_model = [];
            $model->user_code = Yii::$app->session->get('UserCode');
            if (!empty($model->trip_detail_code)) {
                $modelData = $model->findOne($model->trip_detail_code);
                if (!empty($modelData)) {
                    $historyModel = new TblTripDetailHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $child_model[] = $historyModel;
                    $model = $modelData;
                    $model->load(Yii::$app->request->post());
                }
            } else {
                $model->trip_detail_code = !empty($model->trip_detail_code) ? $model->trip_detail_code : Yii::$app->general->getUniqueKey();
            }
            $model->from_date = !empty($model->from_date) ? date('Y-m-d', strtotime($model->from_date)) : NULL;
            $model->to_date = !empty($model->to_date) ? date('Y-m-d', strtotime($model->to_date)) : NULL;
            $model->is_visited = !empty($model->is_visited) ? $model->is_visited : 0;
            $model->status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
            $model->status_remarks = $model->remarks;
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Trip Detail', 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    $searchModel->trip_code = $model->trip_code;
                    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
                    $reqModel = new TblTripRequest();
                    $reqModelData = $reqModel->findOne($model->trip_code);
                    if (!empty($reqModelData)) {
                        $reqModel = $reqModelData;
                    }
                    $model = new TblTripDetail();
                    return $this->renderAjax('trip_detail_grid', [
                                'detail_model' => $model,
                                'searchModel' => $searchModel,
                                'dataProvider' => $dataProvider,
                                'actions' => true,
                                'tripReqMdel' => $reqModel
                    ]);
                }
            } else {
                $data = [];
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($model);
                return $data;
            }
        }
    }

    public function actionGetTripDetailRecord() {
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!empty($_POST)) {
            $model = new TblTripDetail();
            $model->trip_detail_code = $_POST['trip_detail_code'];
            $modelData = $model->findOne($model->trip_detail_code);
            if (!empty($modelData)) {
                $modelData->from_date = !empty($modelData->from_date) ? date('d-m-Y', strtotime($modelData->from_date)) : NULL;
                $modelData->to_date = !empty($modelData->to_date) ? date('d-m-Y', strtotime($modelData->to_date)) : NULL;
                $data['status'] = 'success';
                $data['trip_detail_data'] = $modelData;
            }
        }
        return $data;
    }

    public function actionDeleteTripDetailRecord($trip_detail_code) {
        $model = new TblTripDetail();
        $modelData = $model->findOne($trip_detail_code);
        Yii::$app->response->format = Response::FORMAT_JSON;
        $data = [];
        $data['status'] = 'error';
        if (!empty($modelData)) {
            if ($modelData->delete()) {
                $data['status'] = 'success';
                $data['message'] = Yii::t('app', 'Trip Detail deleted Successfuly');
            }
        }
        return $data;
    }

    /**
     * Updates an existing TblTripRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($trip_code) {
        $model = new TblTripRequest();
        $subord_model = new TblTripSubordinates();
        $subordModelData = TblTripSubordinates::find()->where(['trip_code' => $trip_code])->all();
        $subordModelData = ArrayHelper::map($subordModelData, 'user_code', 'user_code');
        $subord_model->user_code = $subordModelData;
        $model = $model->findOne($trip_code);
        $detail_model = new TblTripDetail();
        $detail_model->trip_code = $trip_code;
        $searchModel = new TblTripDetailSearch();
        $searchModel->trip_code = $model->trip_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $partyModel = new TblProposedParty();
        if ($model->load(Yii::$app->request->post())) {
            $child_model = [];
            $type = 'create';
            $model->user_code = Yii::$app->session->get('UserCode');
            if (!empty($model->trip_code)) {
                $modelData = $model->findOne($model->trip_code);
                if (!empty($modelData)) {
                    $historyModel = new TblTripRequestHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $child_model[] = $historyModel;
                    $model = $modelData;
                    $model->load(Yii::$app->request->post());
                    $type = 'edit';
                }
            } else {
                $model->trip_code = !empty($model->trip_code) ? $model->trip_code : Yii::$app->general->getUniqueKey();
                $model->trip_no = $model->getTripNo();
            }
            $model->from_date = !empty($model->from_date) ? date('Y-m-d', strtotime($model->from_date)) : NULL;
            $model->to_date = !empty($model->to_date) ? date('Y-m-d', strtotime($model->to_date)) : NULL;
            $model->status = Yii::$app->general->getGeneralMasterCode('trip_status', 'Created');
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Trip Request', $type]);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    return ['status' => 'success', 'message' => $msg, 'trip_code' => $model->trip_code];
                }
            } else {
                return ActiveForm::validate($model);
            }
        }

        return $this->render('update', [
                    'model' => $model,
                    'detail_model' => $detail_model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'partyModel' => $partyModel,
                    'subord_model' => $subord_model
        ]);
    }

    /**
     * Deletes an existing TblTripRequest model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TblTripRequest model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblTripRequest the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblTripRequest::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionTripView($trip_code) {
        $model = new TblTripRequest();
        $detailModel = new TblTripDetail();
        $model = $model->findOne($trip_code);
        $searchModel = new TblTripDetailSearch();
        $searchModel->trip_code = $model->trip_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('trip_request_view', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionTripDetailTransaction($trip_code, $org_master_code) {
        $model = new TblTripDetail();
        $modelData = $model->findOne(['trip_code' => $trip_code, 'org_master_code' => $org_master_code]);
        $model = !empty($modelData) ? $modelData : $model;
        $trip_detail_code = $model->trip_detail_code;
//        $model->scenario = 'create_transaction';
        $searchModel = new TblTripTransactionSearch();
        $searchModel->trip_detail_code = $model->trip_detail_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $transactionModel = new TblTripTransaction();
        $transactionModel->trip_detail_code = $model->trip_detail_code;
        $transactionModel->trip_code = $model->trip_code;
        $txnDetailModel = new TblTripTransactionDetail();
        $participantModel = new TblTripParticipants();
        if ($model->load(Yii::$app->request->post()) && $transactionModel->load(Yii::$app->request->post())) {
            $child_model = [];
            $dateTime = '';
            $toDateTime = null;
            if (!empty($transactionModel->meeting_date) && !empty($transactionModel->time)) {
                $dateTime = date('Y-m-d', strtotime($transactionModel->meeting_date)) . ' ' . $transactionModel->time;
            }
            if (!empty($transactionModel->to_time)) {
                $toDateTime = date('Y-m-d', strtotime($transactionModel->meeting_date)) . ' ' . $transactionModel->to_time;
            }
            $model->user_code = Yii::$app->session->get('UserCode');
            if (!empty($model->trip_detail_code)) {
                $modelData = $model->findOne($model->trip_detail_code);
                if (!empty($modelData)) {
                    $historyModel = new TblTripDetailHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                    $child_model[] = $historyModel;
                    $model = $modelData;
                    $model->load(Yii::$app->request->post());
                }
            } else {
                $model->trip_detail_code = !empty($model->trip_detail_code) ? $model->trip_detail_code : Yii::$app->general->getUniqueKey();
            }
            $transactionModel->user_code = Yii::$app->session->get('UserCode');
            if (!empty($transactionModel->trip_transaction_code)) {
                $transactionModelData = $transactionModel->findOne($transactionModel->trip_transaction_code);
                if (!empty($transactionModelData)) {
                    $txnHistoryModel = new TblTripTransactionHistory();
                    Yii::$app->operation->history($transactionModelData, $txnHistoryModel, 'UPDATE');
                    $child_model[] = $txnHistoryModel;
                    $transactionModel = $transactionModelData;
                    $transactionModel->load(Yii::$app->request->post());
                }
            } else {
                $transactionModel->trip_transaction_code = !empty($transactionModel->trip_transaction_code) ? $transactionModel->trip_transaction_code : Yii::$app->general->getUniqueKey();
            }
            $transactionModel->meeting_date = $dateTime;
            $transactionModel->meeting_to_date = $toDateTime;
            Yii::$app->response->format = Response::FORMAT_JSON;
//            $model->scenario = 'create_transaction';
            $child_model[] = $transactionModel;
            $postData = Yii::$app->request->post();
            $i = 1;
            $deleteModel = [];
            $existRecord = [];
            $txnDetailModel = new TblTripTransactionDetail();
            $txnDetailModel->trip_transaction_code = $transactionModel->trip_transaction_code;
            $txnDetailModelData = $txnDetailModel->getRecords();
            if (!empty($txnDetailModelData)) {
                $existRecord = ArrayHelper::map($txnDetailModelData, 'trip_transaction_detail_code', 'trip_transaction_detail_code');
            }

            if (!empty($postData['tbltriptransactiondetail'])) {
                $txnDetails = $postData['tbltriptransactiondetail'];
                foreach ($txnDetails as $key => $mom) {
                    $txnDetailModel = new TblTripTransactionDetail();
                    $txnDetailModel->setAttributes($mom);
                    $txnDetailModelData = [];
                    if (!empty($txnDetailModel->trip_transaction_detail_code)) {
                        $txnDetailModelData = $txnDetailModel->findOne($txnDetailModel->trip_transaction_detail_code);
                    }
//                    $txnDetailModelData = $txnDetailModel->findOne($txnDetailModel->trip_transaction_detail_code);
                    if (!empty($txnDetailModelData)) {
                        $txnDetailModel = $txnDetailModelData;
                        $historyModel = new TblTripTransactionDetailHistory();
                        Yii::$app->operation->history($txnDetailModelData, $historyModel, DELETE);
                        $child_model[] = $historyModel;
                        unset($existRecord[$key]);
                    } else {
                        $txnDetailModel->trip_transaction_detail_code = Yii::$app->general->getUniqueKey($i);
                        $txnDetailModel->setAttributes($transactionModel->attributes);
                        $txnDetailModel->setAttributes($mom);
                        $i++;
                    }
                    $child_model[] = $txnDetailModel;
                }
            }
            if (!empty($existRecord)) {
                foreach ($existRecord as $removeKey) {
                    $txnDetailModel = new TblTripTransactionDetail();
                    $txnDetailModelData = $txnDetailModel->findOne((string) $removeKey);
                    if (!empty($txnDetailModelData)) {
                        $deleteModel[] = $txnDetailModelData;
                        $historyModel = new TblTripTransactionDetailHistory();
                        Yii::$app->operation->history($txnDetailModelData, $historyModel, DELETE);
                        $child_model[] = $historyModel;
                    }
                }
            }

            $tripParticipantModel = new TblTripParticipants();
            $tripParticipantModel->trip_transaction_code = $transactionModel->trip_transaction_code;
            $tripParticipantModelData = $tripParticipantModel->getRecords();
            $existParticipantsRecord = [];
            if (!empty($tripParticipantModelData)) {
                $existParticipantsRecord = ArrayHelper::map($tripParticipantModelData, 'trip_participants_code', 'trip_participants_code');
            }
            if (!empty($postData['tbltripparticipants'])) {
                $txnDetails = $postData['tbltripparticipants'];
                foreach ($txnDetails as $key => $participants) {
                    $participantModel = new TblTripParticipants();
                    $participantModel->setAttributes($participants);
                    $participantModelData = [];
                    if (!empty($participantModel->trip_participants_code)) {
                        $participantModelData = $participantModel->findOne($participantModel->trip_participants_code);
                    }
                    if (!empty($participantModelData)) {
                        $participantModel = $participantModelData;
                        $historyModel = new TblTripParticipantsHistory();
                        Yii::$app->operation->history($participantModel, $historyModel, DELETE);
                        $child_model[] = $historyModel;
                        unset($existParticipantsRecord[$participantModel->trip_participants_code]);
                    } else {
                        $participantModel->setAttributes($transactionModel->attributes);
                        $participantModel->setAttributes($participants);
                    }
                    $child_model[] = $participantModel;
                }
            }
            if (!empty($existParticipantsRecord)) {
                foreach ($existParticipantsRecord as $removeKey) {
                    $txnDetailModel = new TblTripParticipants();
                    $txnDetailModelData = $txnDetailModel->findOne((string) $removeKey);
                    if (!empty($txnDetailModelData)) {
                        $deleteModel[] = $txnDetailModelData;
                        $historyModel = new TblTripParticipantsHistory();
                        Yii::$app->operation->history($txnDetailModelData, $historyModel, DELETE);
                        $child_model[] = $historyModel;
                    }
                }
            }
            if (!empty(Yii::$app->request->post('file_name'))) {
                $modelAttachment = new TblAttachment();
                $modelAttachment->scenario = 'create_trip_transaction';
                $this->setAttachment($modelAttachment, $transactionModel);
                $child_model[] = $modelAttachment;
            }
            if ($model->validate() && $transactionModel->validate()) {
                $transaction = $this->generalModel->saveDeleteTransaction([$model], $child_model, $deleteModel, ['MOM', 'edit']);
//                $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Trip Detail', 'edit']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $msg = $msg['message'];
                    }
                    $searchModel->trip_detail_code = $model->trip_detail_code;
                    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
                    return $this->renderAjax('trip_transaction_grid', [
                                'searchModel' => $searchModel,
                                'dataProvider' => $dataProvider,
                                'actions' => true
                    ]);
                } else {
                    $data = [];
                    $data['status'] = 'error';
//                    $data['errors'] = ActiveForm::validate($model, $transactionModel);
                    return $data;
                }
            } else {
                $data = [];
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($model, $transactionModel);
                return $data;
            }
        }

        return $this->render('trip_detail_transaction', [
                    'model' => $model,
                    'transactionModel' => $transactionModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'txnDetailModel' => $txnDetailModel,
                    'participantModel' => $participantModel
        ]);
    }

    public function actionGetTripTransactionRecord() {
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!empty($_POST)) {
            $model = new TblTripTransaction();
            $model->trip_transaction_code = $_POST['trip_transaction_code'];
            $modelData = $model->findOne($model->trip_transaction_code);
            $data['trip_transaction_detail_data'] = '';
            $data['trip_participant_data'] = '';
            $data['time'] = '';
            if (!empty($modelData)) {
                $meeting_date = $modelData->meeting_date;
                $modelData->meeting_date = !empty($meeting_date) ? date('d-m-Y', strtotime($meeting_date)) : $meeting_date;
                $data['status'] = 'success';
                $data['trip_transaction_data'] = $modelData;
                $data['time'] = !empty($meeting_date) ? date('H:i', strtotime($meeting_date)) : $meeting_date;
                $data['to_time'] = !empty($modelData->meeting_to_date) ? date('H:i', strtotime($modelData->meeting_to_date)) : $modelData->meeting_to_date;
                $detailModel = new TblTripTransactionDetail();
                $detailModel->trip_transaction_code = $modelData->trip_transaction_code;
                $detailModelData = $detailModel->getRecords();
                if (!empty($detailModelData)) {
                    $detailRecordArray = [];
                    foreach ($detailModelData as $key => $detailModels) {
                        $detailRecordArray[$key] = $detailModels->attributes;
                        $action_taken_by_text = Yii::$app->general->getforeignkey($detailModels->user, 'name');
                        $detailRecordArray[$key]['action_taken_by_text'] = $action_taken_by_text != 'N/A' ? $action_taken_by_text : '';
                    }
                    $data['trip_transaction_detail_data'] = $detailRecordArray;
                }

                $participantModel = new TblTripParticipants();
                $participantModel->trip_transaction_code = $modelData->trip_transaction_code;
                $participantModelData = $participantModel->getRecords();
                if (!empty($participantModelData)) {
                    $data['trip_participant_data'] = $participantModelData;
                }
            }
        }
        return $data;
    }

    public function actionDeleteTripTransactionRecord($trip_transaction_code) {
        $model = new TblTripTransaction();
        $modelData = $model->findOne($trip_transaction_code);
        Yii::$app->response->format = Response::FORMAT_JSON;
        $data = [];
        $data['status'] = 'error';
        if (!empty($modelData)) {
            $deleteModel = [];
            $history_model = [];
            $deleteModel[] = $modelData;
            $historyModel = new TblTripTransactionHistory();
            Yii::$app->operation->history($modelData, $historyModel, DELETE);
            $history_model[] = $historyModel;
            $txnDetailModel = new TblTripTransactionDetail();
            $txnDetailModel->trip_transaction_code = $modelData->trip_transaction_code;
            $txnDetailModelRecords = $txnDetailModel->getRecords();
            if (!empty($txnDetailModelRecords)) {
                foreach ($txnDetailModelRecords as $txnDetailModelRecord) {
                    $deleteModel[] = $txnDetailModelRecord;
                    $historyModel = new TblTripTransactionDetailHistory();
                    Yii::$app->operation->history($txnDetailModelRecord, $historyModel, DELETE);
                    $history_model[] = $historyModel;
                }
            }



            $participantModel = new TblTripParticipants();
            $participantModel->trip_transaction_code = $modelData->trip_transaction_code;
            $participantModelRecords = $participantModel->getRecords();
            if (!empty($participantModelRecords)) {
                foreach ($participantModelRecords as $participantModelRecord) {
                    $deleteModel[] = $participantModelRecord;
                    $historyModel = new TblTripParticipantsHistory();
                    Yii::$app->operation->history($participantModelRecord, $historyModel, DELETE);
                    $history_model[] = $historyModel;
                }
            }
            $transaction = $this->generalModel->saveDeleteTransaction([], $history_model, $deleteModel, ['Trip Transaction', 'delete']);
            $msg = Yii::t('app', 'Trip Transaction deleted Successfully');
            if (Yii::$app->session->hasFlash('success')) {
                $msg = Yii::$app->session->getFlash('success');
                $msg = $msg['message'];
            }
            if ($transaction == 'customRedirect') {
                $data['status'] = 'success';
                $data['message'] = $msg;
            }
        }
        return $data;
    }

    public function actionApproveTrip($trip_code = '') {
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
            $modelData->approved_by = Yii::$app->session->get('UserCode');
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

            $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Trip Approval', 'edit']);
            $this->redirect(Url::to(['/trip/tbl-trip-request/trip-view', 'trip_code' => $model->trip_code]));
            return;
        }
        return $this->renderAjax('trip_approve', [
                    'model' => $model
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
                    $transaction = $this->generalModel->saveTransaction([$modelData], [], $childModel, ['Trip Detail', 'edit']);
                }
            }
        }
    }

    public function actionCreateProposedParty() {
        $model = new TblProposedParty();
        if ($model->load(Yii::$app->request->post())) {
            $child_model = [];
//            $model->user_code = Yii::$app->session->get('UserCode');
            $model->proposed_party_code = $model->getCode();
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Proposed Party', 'create']);
                if ($transaction == 'customRedirect') {
                    $msg = '';
                    if (Yii::$app->session->hasFlash('success')) {
                        $msg = Yii::$app->session->getFlash('success');
                        $data = [];
                        $data['status'] = 'success';
                        $data['msg'] = $msg['message'];
                        return $data;
                    }
                }
            } else {
                $data = [];
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($model);
                return $data;
            }
        }
    }

    public function actionValidateParticipant() {
        $model = new TblTripParticipants();
        $model->setAttributes(Yii::$app->request->post());
        Yii::$app->response->format = Response::FORMAT_JSON;
        if ($model->validate()) {
            $data['status'] = 'success';
        } else {
            $data['status'] = 'error';
            $data['errors'] = ActiveForm::validate($model);
        }
        return $data;
    }

    public function actionViewTripTransactionRecord($trip_transaction_code) {
        $searchModel = new TblTripParticipantsSearch();
        $searchModel->trip_transaction_code = $trip_transaction_code;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $txnSearchModel = new TblTripTransactionDetailSearch();
        $txnSearchModel->trip_transaction_code = $trip_transaction_code;
        $txnDataProvider = $txnSearchModel->search(Yii::$app->request->queryParams);
        return $this->renderAjax('view_trip_transaction_details', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'txnSearchModel' => $txnSearchModel,
                    'txnDataProvider' => $txnDataProvider
        ]);
    }

    public function actionDetailTripView($trip_code) {
        $model = new TblTripRequest();
        $model = $model->findOne($trip_code);
        $detailModel = new TblTripDetail();
        $detailModel->trip_code = $trip_code;
        $detailModelData = $detailModel->getData();
        $tripTxnModel = new TblTripTransaction();
        $tripParticipantModel = new TblTripParticipants();
        $tripMomModel = new TblTripTransactionDetail();
        return $this->render('detail_trip_view', [
                    'model' => $model,
                    'detailModel' => $detailModel,
                    'detailModelData' => $detailModelData,
                    'tripTxnModel' => $tripTxnModel,
                    'tripParticipantModel' => $tripParticipantModel,
                    'tripMomModel' => $tripMomModel
        ]);
    }

    public function actionApproveTripDetail() {
        $model = new TblTripDetail();
        $data['status'] = 'error';
        if (Yii::$app->request->post()) {
            $model->setAttributes(Yii::$app->request->post());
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
                $modelData->approved_by = Yii::$app->session->get('UserCode');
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
                        $tripModelData->approved_by = Yii::$app->session->get('UserCode');
                        $master[] = $tripModelData;
                    }
                }

                $transaction = $this->generalModel->saveTransaction($master, [], $child_model, ['Trip Detail Approve', 'create']);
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
            $model->setAttributes(Yii::$app->request->post());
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
                $modelData->approved_by = Yii::$app->session->get('UserCode');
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
                        $tripModelData->approved_by = Yii::$app->session->get('UserCode');
                        $master[] = $tripModelData;
                    }
                }

                $transaction = $this->generalModel->saveTransaction($master, [], $child_model, ['Trip Detail Approve', 'create']);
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

    public function actionSaveAttachement() {
        $basePath = $path = Yii::$app->basePath . '/' . Yii::$app->params['import_image_path'];
        if (!is_dir($basePath)) {
            mkdir($basePath);
            chmod($basePath, 0777);
        }
        try {
            $file = \yii\web\UploadedFile::getInstanceByName('file');
            $name = 'trip_transaction_' . time() . '.' . $file->extension;
            if ($file->saveAs($basePath . $name)) {
                $record = ['status' => 'success', 'msg' => $name];
            } else {
                $record = ['status' => 'error', 'msg' => 'File Not Uploaded Due to Error'];
            }
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        } catch (\Exception $e) {
            $record = ['status' => 'error', 'msg' => 'File Not Uploaded Due to Error'];
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return Json::encode($record);
        }
    }

    private function setAttachment(&$modelAttachment, $detailModel, $file_name = '') {
        $file_name = !empty($file_name) ? $file_name : Yii::$app->request->post('file_name');
        $modelAttachment->module_name = $detailModel->tableSchema->name;
        $modelAttachment->module_code = $detailModel->trip_transaction_code;
        $modelAttachmentData = []; //$modelAttachment->getRecord();
        if (!empty($modelAttachmentData)) {
            $modelAttachment = $modelAttachmentData;
            $modelAttachment->scenario = 'create_trip_transaction';
        } else {
            $modelAttachment->attachment_code = (string) Yii::$app->general->getUniqueKey();
        }
        $file = Yii::$app->urlManager->createAbsoluteUrl('') . 'web/images/' . $file_name;
        $modelAttachment->attachment = $file;
        $modelAttachment->thumbnail = $file;
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $modelAttachment->remarks = 'Portal';
        $modelAttachment->attachment_type = $ext;
    }

    public function actionFinalizeTrip() {
        $model = new TblTripRequest();
        if ($model->load(Yii::$app->request->post())) {
            $modelData = $model->findOne($model->trip_code);
            if (!empty($modelData)) {
                $child_model = [];
                $historyModel = new TblTripRequestHistory();
                Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                $child_model[] = $historyModel;
                $model = $modelData;
                $model->data_lock = 1;
                Yii::$app->response->format = Response::FORMAT_JSON;
                $authorityMail = Yii::$app->general->getforeignkey($model->approvalAuthorityCode, 'email');
                if (!empty($authorityMail) && $authorityMail != 'N/A') {
                    $apiMaster = new TblApiMaster();
                    $apiMaster->receiver_type = 'EMAIL';
                    $apiMasterData = $apiMaster->getAPI();
                    if (!empty($apiMasterData)) {
                        $htmlContent = "";
                        $message = "";
                        $this->setHtmlContent($model->trip_code, $htmlContent, $message);
                        $notificationModel = new TblAlertNotification();
                        $notificationModel->receiver_type = 'EMAIL';
                        $notificationModel->message = $htmlContent;
                        $notificationModel->header_info = $message;
                        $notificationModel->send_status = 0;
                        $notificationModel->content_id = $apiMasterData->api_master_id;
                        $notificationModel->refecence_code = $model->trip_code;
                        $notificationModel->module_type = "trip_request";
                        $notificationModel->entry_datetime = date('Y-m-d H:i:s');
                        $notificationModel->send_mail = 1;
                        $notificationModel->receiver_detail = $authorityMail;
                        $child_model[] = $notificationModel;
                    }
                }
                $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Trip Request', 'edit']);
                if ($transaction == 'customRedirect') {
                    $url = Url::to(['/trip/tbl-trip-request/index']);
                    return ['status' => 'success', 'url' => $url];
                }
            }
        }
        return ['status' => 'error'];
    }

    public function setHtmlContent($tripCode = '', &$htmlContent, &$message) {

        $tripModel = new TblTripRequest();
        $tripModelData = $tripModel->findOne($tripCode);
        $tripUser = Yii::$app->general->getforeignkey($tripModelData->userCode, 'name');
        $region = !empty(Yii::$app->general->getGeneralMasterName($tripModelData->region_code)) ? Yii::$app->general->getGeneralMasterName($tripModelData->region_code) : Yii::$app->general->getforeignkey($tripModelData->regionCode, 'region_name');
        $fromDate = Yii::$app->controls->view_date($tripModelData->from_date);
        $toDate = Yii::$app->controls->view_date($tripModelData->to_date);
        $travellMode = Yii::$app->general->getGeneralMasterName($tripModelData->travelling_mode);
        $remarks = $tripModelData->remarks;
        $message = 'Trip created by ' . $tripUser . ' for ' . $region . 'zone';
        $model = new TblTripRequest();
        $model->trip_code = $tripCode;
        $tripTransaction = new TblTripDetail();
        $tripTransaction->trip_code = $tripCode;
        $tripTransactionData = $tripTransaction->getData();
        $baseUrl = Yii::$app->request->baseUrl;
        $hostUrl = Url::base('http');
        $image_path = $hostUrl . '/themes/eipl/assets/img/';
        $hostUrl = str_replace($baseUrl, '', $hostUrl);
        $htmlContent = '';
//        $htmlContent .= $message;
        $htmlContent .= '<div class=" clearfix "><img src="' . $image_path . 'everest_logo.png" class="main_logo"></div><span class="sidebar-nav-mini-hide"></span>';
        $htmlContent .= '<br/><br/>';
        $htmlContent .= "<table cellpadding='5'  cellspacing='0'><tbody>";
//        $htmlContent .= "<tr>";
//        $htmlContent .= "<td><b>From Date: </b>" . $fromDate . "</td>";
//        $htmlContent .= "<td><b>To Date: </b>" . $toDate . "</td>";
//        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td colspan='2'><b>Date: </b>" . $fromDate . " to " . $toDate . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td><b>Region: </b>" . $region . "</td>";
        $htmlContent .= "<td><b>Travel Mode: </b>" . $travellMode . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td colspan='2'><b>Remarks: </b>" . $remarks . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "</tbody></table>";
        $htmlContent .= '<br/>';
        $htmlContent .= "<table cellpadding='5'  cellspacing='0'><thead><tr>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc'>#</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('org_master_code') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('from_date') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('to_date') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('purpose') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('region_code') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('travelling_mode') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('priority') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('substitute') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('is_visited') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('remarks') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('status_remarks') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('action') . "</th>";
        $htmlContent .= "</tr></thead><tbody>";
        $i = 1;
        foreach ($tripTransactionData as $model) {
            $url = $hostUrl . Url::to(['/trip/default/approve-reject-trip', 'trip_code' => $model->trip_code, 'user_code' => $tripModelData->approval_authority]);
            $htmlContent .= "<tr><td style='border: 1px solid #ccc; border-top:0px;'>" . $i . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->getPartyName() . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->controls->view_date($model->from_date) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->controls->view_date($model->to_date) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->purpose . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getforeignkey($model->priorityType, 'field_value') . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getforeignkey($model->user, 'name') . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . ($model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No')) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->remarks . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->status_remarks . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><a target='_blank' href='" . $url . "'>Approve</a></td></tr>";
            $i++;
        }
        $htmlContent .= "</tbody></table>";
    }

    public function actionTemp() {
        $this->layout = false;

        $tripModel = new TblTripRequest();
        $tripModelData = $tripModel->findOne('00012019111818421865');
        $tripUser = Yii::$app->general->getforeignkey($tripModelData->userCode, 'name');
        $region = !empty(Yii::$app->general->getGeneralMasterName($tripModelData->region_code)) ? Yii::$app->general->getGeneralMasterName($tripModelData->region_code) : Yii::$app->general->getforeignkey($tripModelData->regionCode, 'region_name');
        $fromDate = Yii::$app->controls->view_date($tripModelData->from_date);
        $toDate = Yii::$app->controls->view_date($tripModelData->to_date);
        $travellMode = Yii::$app->general->getGeneralMasterName($tripModelData->travelling_mode);
        $remarks = $tripModelData->remarks;
        $message = 'Trip created by ' . $tripUser . ' for ' . $region . 'zone';
        $model = new TblTripRequest();
        $model->trip_code = '00012019111818421865';
        $tripTransaction = new TblTripDetail();
        $tripTransaction->trip_code = '00012019111818421865';
        $tripTransactionData = $tripTransaction->getData();
        $baseUrl = Yii::$app->request->baseUrl;
        $hostUrl = Url::base('http');
        $image_path = $hostUrl . '/themes/eipl/assets/img/';
        $hostUrl = str_replace($baseUrl, '', $hostUrl);
        $htmlContent = '';
        $htmlContent .= $message;
        $htmlContent .= '<div class=" clearfix "><img src="' . $image_path . 'everest_logo.png" class="main_logo"></div><span class="sidebar-nav-mini-hide"></span>';
        $htmlContent .= '<br/><br/>';
        $htmlContent .= "<table cellpadding='5'  cellspacing='0'><tbody>";
//        $htmlContent .= "<tr>";
//        $htmlContent .= "<td><b>From Date: </b>" . $fromDate . "</td>";
//        $htmlContent .= "<td><b>To Date: </b>" . $toDate . "</td>";
//        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td colspan='2'><b>Date: </b>" . $fromDate . " to " . $toDate . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td><b>Region: </b>" . $region . "</td>";
        $htmlContent .= "<td><b>Travel Mode: </b>" . $travellMode . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "<tr>";
        $htmlContent .= "<td colspan='2'><b>Remarks: </b>" . $remarks . "</td>";
        $htmlContent .= "</tr>";
        $htmlContent .= "</tbody></table>";
        $htmlContent .= '<br/>';
        $htmlContent .= "<table cellpadding='5'  cellspacing='0'><thead><tr>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc'>#</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('org_master_code') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('from_date') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('to_date') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('purpose') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('region_code') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('travelling_mode') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('priority') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('substitute') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('is_visited') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('remarks') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('status_remarks') . "</th>";
        $htmlContent .= "<th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'>" . $tripTransaction->getAttributeLabel('action') . "</th>";
        $htmlContent .= "</tr></thead><tbody>";
        $i = 1;
        foreach ($tripTransactionData as $model) {
            $url = $hostUrl . Url::to(['/trip/default/approve-reject-trip', 'trip_code' => $model->trip_code, 'user_code' => $tripModelData->approval_authority]);
            $htmlContent .= "<tr><td style='border: 1px solid #ccc; border-top:0px;'>" . $i . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->getPartyName() . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->controls->view_date($model->from_date) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->controls->view_date($model->to_date) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->purpose . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . (!empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name')) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getGeneralMasterName($model->travelling_mode) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getforeignkey($model->priorityType, 'field_value') . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . Yii::$app->general->getforeignkey($model->user, 'name') . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . ($model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No')) . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->remarks . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'>" . $model->status_remarks . "</td>";
            $htmlContent .= "<td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><a target='_blank' href='" . $url . "'>Approve</a></td></tr>";
            $i++;
        }
        $htmlContent .= "</tbody></table>";
        echo $htmlContent;
        die;
//        return $this->render('trip_mail_template', [
//                    'tripTransaction' => $tripTransaction,
//                    'tripTransactionData' => $tripTransactionData
//        ]);
    }

    public function actionApproveRejectTrip($trip_code) {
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
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionPrintExpense($id) {
        $controls = [];
        $controls['p_expense_master_code'] = $id;
        $this->printDocument($controls, '/TravelingExpense', 'TravelingExpense', 'pdf');
    }

}
