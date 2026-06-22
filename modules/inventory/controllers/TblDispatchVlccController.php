<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblDispatchVlcc;
use app\modules\inventory\models\TblDispatchVlccHistory;
use app\modules\inventory\models\TblDispatchDetailVlcc;
use app\modules\inventory\models\TblDispatchDetailVlccTempHistory;
use app\modules\inventory\models\TblDispatchVlccSearch;
use app\modules\inventory\models\TblDispatchDetailVlccSearch;
use app\modules\inventory\models\TblDispatchDetail;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\helpers\Html;
use yii\base\Model;
use yii\data\ArrayDataProvider;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\helpers\Json;
use app\modules\inventory\models\TblDispatchDetailVlccHistory;

class TblDispatchVlccController extends \app\controllers\ChildController {

    public function actionIndex() {
        $searchModel = new TblDispatchVlccSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id) {
        $dsearchModel = new TblDispatchDetailVlccSearch();
        $dsearchModel->dispatch_vlcc_code = $id;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
        ]);
    }

    public function actionCreate() {
        $model = new TblDispatchVlcc();
        $model->scenario = 'create';
        $detail_model = new TblDispatchDetailVlcc();
        $detail_model->scenario = 'create';
        $master_model = [];
        $detail_data = [];
        if (Yii::$app->request->post()) {
            $message = '';
            $model->setAttributes(Yii::$app->request->post()['TblDispatchVlcc']);
            $model->dispatch_vlcc_code = (string) Yii::$app->general->getUniqueKey();
            $company_code = $model->company_code;
            $party_code = $model->party_code;
            $plant_code = $model->plant_code;
            $mcc_code = $model->mcc_code;
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }
            $model->state_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'state_code') : NULL;
            $model->district_code = (Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') != 'N/A') ? Yii::$app->general->getforeignkey($model->orgMasterCode, 'district_code') : NULL;
            $model->dispatch_datetime = !empty($model->dispatch_datetime) ? date('Y-m-d', strtotime($model->dispatch_datetime)) : $model->dispatch_datetime;
            $master_model[] = $model;

            $detail_data = Yii::$app->request->post()['TblDispatchDetailVlcc'];
            unset($detail_data[0]);
            $i = 0;
            foreach ($detail_data as $key => $details) {
                $comp_detail_model = new TblDispatchDetailVlcc();
                $comp_detail_model->setAttributes($details);
                $comp_detail_model->dispatch_vlcc_code = $model->dispatch_vlcc_code;
                $comp_detail_model->dispatch_detail_vlcc_code = Yii::$app->general->getUniqueKey($i);
                if (empty($comp_detail_model->machine_sr_no)) {
                    $message .= Yii::$app->general->getforeignkey($comp_detail_model->machineType, 'field_value') . ' serial no. should not be blank. </br>';
                }
                if ($comp_detail_model->validate()) {
                    $master_model[] = $comp_detail_model;
                } else {
                    foreach ($comp_detail_model->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                }
                //  $key = $comp_detail_model->machine_code . '_' . $comp_detail_model->machine_sr_no;
                $detail_data[$key] = $details;
                $i++;
            }

            if (empty($message)) {
                $transaction = $this->generalModel->saveTransaction($master_model, ['Dispatch VLCC', 'create']);
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['index']);
                } else {
                    $model->company_code = $company_code;
                    $model->party_code = $party_code;
                    $model->plant_code = $plant_code;
                    $model->mcc_code = $mcc_code;
                    $model->org_master_code = $mcc_code;
                }
            } else {
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => Yii::t('app', $message)]);
            }
        }

        return $this->render('create', [
                    'model' => $model, 'detail_model' => $detail_model, 'detail_data' => $detail_data,
        ]);
    }

    public function actionUpdate($id) {
        $editable = true;
        $model = $this->findModel($id);
        $instDetailModel = new TblDispatchDetailVlcc();
        $instDetailModel->dispatch_vlcc_code = $id;
        $detailModel = TblDispatchDetailVlcc::find()->where(['dispatch_vlcc_code' => $id])->all();
        $org_model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($model->orgMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $model->org_master_code;
        $data = $org_model->getOrgData($child_type, $child_code);
        $model->company_code = !empty($data['COMPANY']) ? $data['COMPANY'] : NULL;
        $model->party_code = !empty($data['PARTY']) ? $data['PARTY'] : NULL;
        $model->plant_code = !empty($data['PLANT']) ? $data['PLANT'] : NULL;
        $model->mcc_code = !empty($data['MCC']) ? $data['MCC'] : NULL;
        if (Yii::$app->request->post()) {

            $childModel = [];
            $historyModel = new TblDispatchVlccHistory();
            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
            $childModel[] = $historyModel;

            foreach ($detailModel as $detailData) {
                $historyModel = new TblDispatchDetailVlccTempHistory();
                Yii::$app->operation->history($detailData, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $detailData->scenario = 'portalupdate';
            }
            $postdata = Yii::$app->request->post()['TblDispatchVlcc'];
            $model->mcc_code = !empty($postData['mcc_code']) ? $postData['mcc_code'] : NULL;
            $model->plant_code = !empty($postData['plant_code']) ? $postData['plant_code'] : NULL;
            $model->load(Yii::$app->request->post());
            if (!empty($model->mcc_code)) {
                $model->org_master_code = $model->mcc_code;
            } else if (!empty($model->plant_code)) {
                $model->org_master_code = $model->plant_code;
            } else if (!empty($model->party_code)) {
                $model->org_master_code = $model->party_code;
            }

            Model::loadMultiple($detailModel, Yii::$app->request->post());
            if ($model->validate() && Model::validateMultiple($detailModel)) {
                $model->dispatch_datetime = date('Y-m-d', strtotime($model->dispatch_datetime));
                $modelData = [];
                $model->scenario = 'portalupdate';
                $modelData[] = $model;
                foreach ($detailModel as $detailData) {
                    $modelData[] = $detailData;
                }
                $err = '';
                if (empty($err)) {
                    $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['Dispatch', 'edit']);
                    if ($transaction == 'customRedirect') {
                        return $this->redirect(['index']);
                    }
                }
            }
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);

        return $this->render('update', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'detailModel' => $detailModel,
                    'editable' => $editable,
                    'instDetailModel' => $instDetailModel,
        ]);
    }

    protected function findModel($id) {
        if (($model = TblDispatchVlcc::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionGetUnitDetail() {
        if (Yii::$app->request->post()) {
            $post = Yii::$app->request->post();
            $project_code = $post['project_code'];
            $party_code = $post['party_code'];
            $model = new TblDispatchDetail();
            $detail_data = $model->dispatchUnit($project_code, $party_code);
            $body = '';
            $response = [];
            $response['status'] = 'error';
            if (!empty($detail_data)) {
                $response['status'] = 'success';
                foreach ($detail_data as $key => $detail) {
                    $detail_model = new TblDispatchDetailVlcc();
                    $detail_model->machine_code = $detail['product_code'];
                    $machine_name = Yii::$app->general->getforeignkey($detail_model->machineType, 'field_value');
                    $class = $detail_model->machine_code . '_' . ($key + 1);
                    $body .= '<tr class=' . $class . '>';
                    $body .= '<td>' . $machine_name . Html::activeHiddenInput($detail_model, '[' . $class . ']machine_code') . '</td>';
                    $body .= '<td>' . Html::activeTextInput($detail_model, '[' . $class . ']machine_sr_no', ['class' => 'form-control']) . '</td>';
                    $body .= '</tr>';
                }
            }
            $response['data'] = $body;
            Yii::$app->response->format = trim(Response::FORMAT_JSON);
            return $response;
        }
    }

    public function actionAddProductDetailVlcc() {
        $model = new TblDispatchDetailVlcc();
        $model->scenario = 'portalupdate';
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $model->dispatch_detail_vlcc_code = Yii::$app->general->getUniqueKey();

            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], ['Machine Detail', 'create']);
                if ($transaction == 'customRedirect') {
                    $data['status'] = 'success';
                }
            } else {
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($model);
            }
        }
        return $data;
    }

    public function actionDeleteDispatchDetail($id) {
        $record = $this->DeleteDispatchProducts($id);
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        return Json::encode($record);
    }

    public function DeleteDispatchProducts($id) {
        $model = new TblDispatchDetailVlcc();
        $delete_model = [];
        $insert_model = [];
        $model = $model->findOne($id);
        $detail_model = $model->find()->where(['dispatch_vlcc_code' => $model->dispatch_vlcc_code])->count();
        $history = [];
        if (!empty($model)) {
            $historyModel = new TblDispatchDetailVlccHistory();
            Yii::$app->operation->history($model, $historyModel, 'DELETE');
            $history[] = $historyModel;
            $delete_model[] = $model;
        }
        if ($detail_model > 1) {
            $transaction = $this->generalModel->saveDeleteTransaction($insert_model, $history, $delete_model, ['Machine detail', 'delete']);
            if ($transaction == 'customRedirect') {
                $record = ['status' => 'success', 'msg' => Yii::t('app', 'Machine detail deleted successfully.')];
            } else {
                $record = ['status' => 'error', 'msg' => Yii::t('app', 'Machine detail not deleted successfully.')];
            }
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'At least one machine require in Dispatch VLCC.')];
        }
        return $record;
    }

}
