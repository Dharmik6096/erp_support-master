<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblMaterialDispatch;
use app\modules\inventory\models\TblMaterialDispatchSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use app\modules\inventory\models\TblMaterialDispatchTransaction;
use app\modules\inventory\models\TblMaterialIntransit;
use yii\widgets\ActiveForm;
use app\modules\inventory\models\TblMaterialDispatchTransactionSearch;

/**
 * TblMaterialDispatchController implements the CRUD actions for TblMaterialDispatch model.
 */
class TblMaterialDispatchController extends \app\controllers\ChildController {

    /**
     * Lists all TblMaterialDispatch models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblMaterialDispatchSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, false);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblMaterialDispatch model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $sr_no = '') {
        $model = new TblMaterialDispatch();
        $model = $model->findOne($id);
        $searchModel = new TblMaterialDispatchTransactionSearch();
        $searchModel->material_dispatch_code = $id;
        $searchModel->sr_no = $sr_no;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel, 'dataProvider' => $dataProvider,
                    'flag' => 'branch'
        ]);
    }

    public function actionViewPartyWise($id, $sr_no = '') {
        $model = new TblMaterialDispatch();
        $model = $model->findOne($id);
        $searchModel = new TblMaterialDispatchTransactionSearch();
        $searchModel->material_dispatch_code = $id;
        $searchModel->sr_no = $sr_no;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'flag' => 'party'
        ]);
    }

    /**
     * Creates a new TblMaterialDispatch model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblMaterialDispatch();
        $trModel = new TblMaterialDispatchTransaction();
        if ($model->load(Yii::$app->request->post())) {
            $model->material_dispatch_code = Yii::$app->general->getUniqueKey();
            $model->from_user_code = Yii::$app->session->get('UserCode');
            $model->dispatch_date = !empty($model->dispatch_date) ? date('Y-m-d', strtotime($model->dispatch_date)) : NULL;
            $master = [];
            $master[] = $model;
            $childModel = [];
            $message = '';
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                if ($model->material_type == 0) {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == 1) {
                    $this->manualDispatch($_POST['TblMaterialDispatchTransaction'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';
                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Material Dispatch', 'create']);
                if ($transaction == 'customRedirect') {
                    $importPath = Yii::$app->basePath . '/web/import/';
                    if (!empty($_POST['file_name'])) {
                        unlink($importPath . $_POST['file_name']);
                    }
                    $url = \yii\helpers\Url::to(['index']);
                    return ['status' => $result, 'url' => $url];
                }
            }
        }

        return $this->render('create', [
                    'model' => $model,
                    'trModel' => $trModel,
                    'flag' => 'branch'
        ]);
    }

    private function uploadExcel($fileName, $model, &$childModel, &$message) {
        $importPath = Yii::$app->basePath . '/web/import/';
        $objPHPExcel = \PHPExcel_IOFactory::load($importPath . $fileName);
        $auto_inc = 0;
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            $column_one = $worksheet->getCell('A1')->getValue();
            $column_two = $worksheet->getCell('B1')->getValue();
            $column_three = $worksheet->getCell('C1')->getValue();
            $column_four = $worksheet->getCell('D1')->getValue();
            $column_five = $worksheet->getCell('E1')->getValue();
            $check_sr_no = [];
            if ($column_one == 'Product Code' && $column_two == 'Sr No' && $column_three == 'Qty' && $column_four == 'Grep No' && $column_five == 'Password') {
                for ($row = 2; $row <= $worksheet->getHighestRow(); $row ++) {
                    $trModel = new TblMaterialDispatchTransaction();
                    $trModel->scenario = 'import_disp';
                    $trModel->item_code = $worksheet->getCell('A' . $row)->getValue();
                    //$trModel->product_code = $worksheet->getCell('A' . $row)->getValue();
                    $trModel->qty = 1;
                    $trModel->sr_no = strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                    if (!empty($trModel->sr_no)) {
                        if (!empty($check_sr_no)) {
                            if (in_array($trModel->item_code . '-' . $trModel->sr_no, $check_sr_no)) {
                                $message .= 'Sheet consist of same serial no. "' . $trModel->sr_no . '" for Product "' . $trModel->item_code . '".<br>';
                            }
                        }
                    }
                    $check_sr_no [] = $trModel->item_code . '-' . strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                    $trModel->qty = !empty($trModel->sr_no) ? 1 : (!empty($worksheet->getCell('C' . $row)->getValue()) ? $worksheet->getCell('C' . $row)->getValue() : 1);
                    $trModel->material_dispatch_code = $model->material_dispatch_code;
                    $trModel->grep_no = $worksheet->getCell('D' . $row)->getValue();
                    $trModel->password = $worksheet->getCell('E' . $row)->getValue();
                    $trModel->actual_sr_no = $trModel->sr_no;
                    if ($model->flag == 'party') {
                        $trModel->warranty_month = $worksheet->getCell('F' . $row)->getValue();
                        $tillDate = $trModel->warrantyTillDate($model->dispatch_date, $trModel->warranty_month);
                        $trModel->warranty_till_date = $tillDate;
                        $data = $trModel->getWarrantyPeriod($model->dispatch_date);
                        $trModel->warranty_period = $data;
                        $trModel->is_without_stock = 1;
                    }
                    if ($trModel->validate()) {
                        $trModel->ChangeDuplicateSrNo();
                        $childModel[] = $trModel;
                        if ($model->flag != 'party') {
                            $this->setMaterialIntransit($model, $trModel, $childModel, $auto_inc);
                            $auto_inc++;
                        }
                    } else {
                        foreach ($trModel->getErrors() as $errorkey => $value) {
                            $message .= $value[0] . '<br>';
                        }
                        $message = 'There is error in Record No : ' . ($row - 1) . '<br>' . $message;
                        break;
                    }
                }
            } else {
                $message .= 'Invalid Sheet Format.';
            }
            if ((int) $worksheet->getHighestRow() <= 1) {
                $message .= 'Please Upload Valid Excel Sheet.';
            }
        }
    }

    /**
     * Finds the TblMaterialDispatch model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblMaterialDispatch the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblMaterialDispatch::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionImportMaterialDispatch() {
        $path = Yii::$app->basePath . '/web/import/';
        if (!is_dir($path)) {
            mkdir($path);
            chmod($path, 0777);
        }
        try {
            $file = \yii\web\UploadedFile::getInstanceByName('file');
            $name = 'excel_' . time() . '.' . $file->extension;
            if ($file->saveAs($path . $name)) {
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

    private function manualDispatch($manualDispatchData, $model, &$childModel, &$message) {
        $auto_inc = 0;
        foreach ($manualDispatchData as $manualDispatch) {
            if (is_array($manualDispatch)) {
                $trModel = new TblMaterialDispatchTransaction();
                $trModel->setAttributes($manualDispatch);
                $trModel->material_dispatch_code = $model->material_dispatch_code;
                $trModel->actual_sr_no = $trModel->sr_no;
                $trModel->warranty_till_date = !empty($manualDispatch['warranty_till_date']) ? date('Y-m-d', strtotime($manualDispatch['warranty_till_date'])) : NULL;
                if ($model->flag == 'party') {
                    $data = $trModel->getWarrantyPeriod($model->dispatch_date);
                    $trModel->warranty_period = $data;
                    $trModel->is_without_stock = 1;
                }
                if ($trModel->validate()) {
                    $trModel->ChangeDuplicateSrNo();
                    $childModel[] = $trModel;
                    if ($model->flag != 'party') {
                        $this->setMaterialIntransit($model, $trModel, $childModel, $auto_inc);
                        $auto_inc++;
                    }
                } else {
                    foreach ($trModel->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                    break;
                }
            }
        }
    }

    private function setMaterialIntransit($model, $trModel, &$childModel, $auto_inc) {
        $inTrModel = new TblMaterialIntransit();
        $inTrModel->intransit_code = Yii::$app->general->getUniqueKey($auto_inc);
        $modelData = $model->attributes;
        $trModelData = $trModel->attributes;
        $inTrModel->setAttributes($modelData);
        $inTrModel->setAttributes($trModelData);
        $inTrModel->type = 0;
        $childModel[] = $inTrModel;
    }

    public function actionPartyWiseIndex() {
        $searchModel = new TblMaterialDispatchSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);

        return $this->render('party_wise_grid', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionMaterialDispatchPartyWise() {
        $model = new TblMaterialDispatch();
        $trModel = new TblMaterialDispatchTransaction();
        if ($model->load(Yii::$app->request->post())) {
            $model->material_dispatch_code = Yii::$app->general->getUniqueKey();
            $model->from_user_code = Yii::$app->session->get('UserCode');
            $model->dispatch_date = !empty($model->dispatch_date) ? date('Y-m-d', strtotime($model->dispatch_date)) : NULL;
            $master = [];
            $master[] = $model;
            $childModel = [];
            $message = '';
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                if ($model->material_type == 0) {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == 1) {
                    $this->manualDispatch($_POST['TblMaterialDispatchTransaction'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';
                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Material Dispatch Party Wise', 'create']);
                if ($transaction == 'customRedirect') {
                    $importPath = Yii::$app->basePath . '/web/import/';
                    if (!empty($_POST['file_name'])) {
                        unlink($importPath . $_POST['file_name']);
                    }
                    $url = \yii\helpers\Url::to(['party-wise-index']);
                    return ['status' => $result, 'url' => $url];
                }
            }
        }

        return $this->render('create', [
                    'model' => $model,
                    'trModel' => $trModel,
                    'flag' => 'party'
        ]);
    }

}
