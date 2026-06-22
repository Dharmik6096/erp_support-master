<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblAmcType;
use app\modules\inventory\models\TblAmcTypeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\inventory\models\TblAmcTypeDetailSearch;
use app\modules\inventory\models\TblAmcTypeDetail;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\helpers\Json;
use app\modules\installation\models\TblInstallationDetail;
use yii\data\ArrayDataProvider;
use app\modules\inventory\models\TblAmcTypeDetailHistory;
use yii\base\Model;

/**
 * TblAmcTypeController implements the CRUD actions for TblAmcType model.
 */
class TblAmcTypeController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-serial-no', 'get-instal-pending-serial-no'];

    /**
     * Lists all TblAmcType models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblAmcTypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblAmcType model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $sr_no = '') {
        $dsearchModel = new TblAmcTypeDetailSearch();
        $dsearchModel->amc_type_code = $id;
        $dsearchModel->sr_no = $sr_no;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Creates a new TblAmcType model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblAmcType();
        $model->scenario = 'create_master';
        $trModel = new TblAmcTypeDetail();

        if ($model->load(Yii::$app->request->post())) {
            $master = [];
            $childModel = [];
            $message = '';
            $existData = TblAmcType::find()->where(['invoice_no' => $model->invoice_no])->one();
            if (empty($existData)) {
                $model->amc_type_code = Yii::$app->general->getUniqueKey();
                $master[] = $model;
            } else {
                $existData->scenario = $model->scenario;
                $model = $existData;
                $model->load(Yii::$app->request->post());
            }
            $model->amc_datetime = !empty($model->amc_datetime) ? date('Y-m-d', strtotime($model->amc_datetime)) : NULL;

            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {

                if ($model->material_type == '0') {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == '1') {

                    $this->manualAmc($_POST['TblAmcTypeDetail'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';

                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['AMC Record', 'create']);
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
                    'trModel' => $trModel
        ]);
    }

    /**
     * Updates an existing TblAmcType model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $dsearchModel = new TblAmcTypeDetailSearch();
        $dsearchModel->amc_type_code = $id;
        $updatedRecord = false;

        $detailModel = [];
        $dataProvider = [];
        $detailModel = TblAmcTypeDetail::find()->where(['amc_type_code' => $id])->all();

        if (Yii::$app->request->post()) {
            $updatedRecord = true;
            $childModel = [];
            foreach ($detailModel as $key => $dh) {
                $historyModel = new TblAmcTypeDetailHistory();
                Yii::$app->operation->history($dh, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $dh->scenario = 'portalupdate';
            }
            Model::loadMultiple($detailModel, Yii::$app->request->post());
            if (Model::validateMultiple($detailModel)) {
                $modelData = [];
                foreach ($detailModel as $dh) {
                    if ($dh->sr_no != $dh->oldAttributes['sr_no']) {
                        $modelData[] = $dh;
                    }
                }
                $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['AMC Record', 'edit']);
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['index']);
                }
            }
        }


        $ddataProvider = new ArrayDataProvider([
            'allModels' => $detailModel,
            'pagination' => FALSE,
        ]);
        return $this->render('update', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
                    'updatedRecord' => $updatedRecord
        ]);
    }

    /**
     * Deletes an existing TblAmcType model.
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
     * Finds the TblAmcType model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblAmcType the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblAmcType::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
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
//            $autoInc = 0;
            $check_sr_no = [];
            if ($column_one == 'Product Code' && $column_two == 'Sr No' && $column_three == 'Password' && $column_four == 'Warranty Month') {
                for ($row = 2; $row <= $worksheet->getHighestRow(); $row ++) {
                    $trModel = new TblAmcTypeDetail();
                    $trModel->scenario = 'import_disp';
                    $trModel->item_code = $worksheet->getCell('A' . $row)->getValue();
                    $trModel->sr_no = strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                    if (!empty($trModel->sr_no)) {
                        if (!empty($check_sr_no)) {
                            if (in_array($trModel->item_code . '-' . $trModel->sr_no, $check_sr_no)) {
                                $message .= 'Sheet consist of same serial no. "' . $trModel->sr_no . '" for Product "' . $trModel->item_code . '".<br>';
                            }
                        }
                    }
                    $check_sr_no [] = $trModel->item_code . '-' . strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                    $trModel->password = $worksheet->getCell('C' . $row)->getValue();
                    $trModel->warranty_month = $worksheet->getCell('D' . $row)->getValue();
                    $tillDate = $trModel->warrantyTillDate($model->amc_datetime, $trModel->warranty_month);
                    $trModel->warranty_till_date = $tillDate;
                    $data = $trModel->getWarrantyPeriod($model->amc_datetime);
                    $trModel->warranty_period = $data;
                    $trModel->org_master_code = $model->org_master_code;
                    $trModel->amc_type_code = $model->amc_type_code;
                    $trModel->invoice_no = $model->invoice_no;
                    $trModel->amc_datetime = $model->amc_datetime;

                    if ($trModel->validate()) {
                        $childModel[] = $trModel;
                        $auto_inc++;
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

    private function manualAmc($manualDispatchData, $model, &$childModel, &$message) {

        foreach ($manualDispatchData as $manualDispatch) {

            if (is_array($manualDispatch)) {

                $trModel = new TblAmcTypeDetail();
                $trModel->scenario = 'create_disp';
                $trModel->product_code = $manualDispatch['product_code'];
                $trModel->sr_no = $manualDispatch['sr_no'];
                $trModel->password = $manualDispatch['password'];
                $trModel->amc_type_code = $model->amc_type_code;
                $trModel->amc_date = $model->amc_datetime;
                $trModel->warranty_till_date = !empty($manualDispatch['warranty_till_date']) ? date('Y-m-d', strtotime($manualDispatch['warranty_till_date'])) : NULL;
                $data = $trModel->getWarrantyPeriod($model->amc_datetime);
                $trModel->warranty_period = $data;
                $trModel->org_master_code = $model->org_master_code;
                $trModel->invoice_no = $model->invoice_no;
                $trModel->amc_datetime = $model->amc_datetime;
                if ($trModel->validate()) {
                    $childModel[] = $trModel;
                } else {
                    foreach ($trModel->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                    break;
                }
            }
        }
    }

    public function actionGetSerialNo() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0]) && !empty($value[1]) && !empty($value[2])) {
                $model = new TblAmcTypeDetail();
                $list = $model->getSerialNo($value[0], $value[1], $value[2]);
                $install_srno = [];
                if (!empty($value[3]) && ($value[3] == 'INSTALLATION')) {
                    $model = new TblInstallationDetail();
                    $install_srno = $model->getSerialNo($value[0], $value[1], $value[2]);
                    $list = $list + $install_srno;
                }
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetInstalPendingSerialNo() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0]) && !empty($value[1])) {
                $model = new TblAmcType();
                $list = $model->getSerialNo($value[0], $value[1]);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
