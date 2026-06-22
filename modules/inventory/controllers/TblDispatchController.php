<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblDispatchMaster;
use app\modules\inventory\models\TblDispatchMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\inventory\models\TblDispatchDetailSearch;
use app\modules\inventory\models\TblDispatchDetail;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\helpers\Json;
use app\modules\installation\models\TblInstallationDetail;
use yii\data\ArrayDataProvider;
use app\modules\inventory\models\TblDispatchDetailHistory;
use app\modules\webservice\customerapp\v1\V1;
use yii\base\Model;

/**
 * TblDispatchController implements the CRUD actions for TblDispatchMaster model.
 */
class TblDispatchController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-serial-no', 'get-instal-pending-serial-no', 'machine-list', 'get-serial-no-warranty'];

    /**
     * Lists all TblDispatchMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblDispatchMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblDispatchMaster model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $sr_no = '', $product_code = '') {
        $dsearchModel = new TblDispatchDetailSearch();
        $dsearchModel->dispatch_code = $id;
        $dsearchModel->sr_no = $sr_no;
        $dsearchModel->product_code = $product_code;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Creates a new TblDispatchMaster model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblDispatchMaster();
        $model->scenario = 'create_master';
        $trModel = new TblDispatchDetail();

        if ($model->load(Yii::$app->request->post())) {
            $master = [];
            $childModel = [];
            $message = '';
            $existData = TblDispatchMaster::find()->where(['invoice_no' => $model->invoice_no])->one();
            if (empty($existData)) {
                $model->dispatch_code = Yii::$app->general->getUniqueKey();
                $master[] = $model;
            } else {
                $existData->scenario = $model->scenario;
                $model = $existData;
                $model->load(Yii::$app->request->post());
            }
            $model->dispatch_datetime = !empty($model->dispatch_datetime) ? date('Y-m-d', strtotime($model->dispatch_datetime)) : NULL;

            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                if ($model->material_type == '0') {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == '1') {

                    $this->manualDispatch($_POST['TblDispatchDetail'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';

                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Dispatch Master', 'create']);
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
     * Updates an existing TblDispatchMaster model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $dsearchModel = new TblDispatchDetailSearch();
        $dsearchModel->dispatch_code = $id;
        $updatedRecord = false;
        $detailModel = [];
        $dataProvider = [];
        $detailModel = TblDispatchDetail::find()->where(['dispatch_code' => $id])->all();

        if (Yii::$app->request->post()) {
            $updatedRecord = true;
            $childModel = [];
            foreach ($detailModel as $key => $dh) {
                $historyModel = new TblDispatchDetailHistory();
                Yii::$app->operation->history($dh, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $dh->scenario = 'portalupdate';
            }
            Model::loadMultiple($detailModel, Yii::$app->request->post());
            if (Model::validateMultiple($detailModel)) {
                $modelData = [];
                foreach ($detailModel as $dh) {
                    $data = $dh->getWarrantyPeriod(Yii::$app->general->getforeignkey($dh->detailCode, 'dispatch_datetime'));
                    $dh->warranty_period = $data;
                    $dh->warranty_till_date = !empty($dh->warranty_till_date) ? date('Y-m-d', strtotime($dh->warranty_till_date)) : NULL;
                    $modelData[] = $dh;
                }
                $transaction = $this->generalModel->saveTransaction($modelData, [], $childModel, ['Sales Record', 'edit']);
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
     * Deletes an existing TblDispatchMaster model.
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
     * Finds the TblDispatchMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblDispatchMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblDispatchMaster::findOne($id)) !== null) {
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
                    $trModel = new TblDispatchDetail();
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
//                    $trModel->warranty_till_date = $worksheet->getCell('C' . $row)->getValue();
                    $trModel->password = $worksheet->getCell('C' . $row)->getValue();
                    $trModel->warranty_month = $worksheet->getCell('D' . $row)->getValue();
                    $tillDate = $trModel->warrantyTillDate($model->dispatch_datetime, $trModel->warranty_month);
                    $trModel->warranty_till_date = $tillDate;
                    $data = $trModel->getWarrantyPeriod($model->dispatch_datetime);
                    $trModel->warranty_period = $data;
                    $trModel->org_master_code = $model->org_master_code;
//                    $trModel->dispatch_detail_code = Yii::$app->general->getUniqueKey($autoInc);
//                     $autoInc++;
                    $trModel->dispatch_code = $model->dispatch_code;
                    $trModel->invoice_no = $model->invoice_no;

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

    private function manualDispatch($manualDispatchData, $model, &$childModel, &$message) {

        foreach ($manualDispatchData as $manualDispatch) {

            if (is_array($manualDispatch)) {

                $trModel = new TblDispatchDetail();
                $trModel->scenario = 'create_disp';
                $trModel->product_code = $manualDispatch['product_code'];
                $trModel->sr_no = $manualDispatch['sr_no'];
                $trModel->password = $manualDispatch['password'];
                $trModel->dispatch_code = $model->dispatch_code;
                $trModel->warranty_till_date = !empty($manualDispatch['warranty_till_date']) ? date('Y-m-d', strtotime($manualDispatch['warranty_till_date'])) : NULL;
                $data = $trModel->getWarrantyPeriod($model->dispatch_datetime);
                $trModel->warranty_period = $data;
                $trModel->org_master_code = $model->org_master_code;
                $trModel->invoice_no = $model->invoice_no;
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
                if (!empty($value[3]) && ($value[3] != 'INSTALLATION')) {
                    $dateTime = new \DateTime($value[4]);
                    $date = $dateTime->format('Y-m-d H:i:s');
                    $sp_name = 'sp_app_erpsupport_v1_pending_installation_serialno';
                    $param = [];
                    $param[] = $value[1];
                    $param[] = $value[0];
                    $param[] = $date;
// var_dump($param);die;
                    $output = \Yii::$app->general->getSpData($sp_name, $param);
                    if (!empty($output)) {
                        foreach ($output as $att => $sr_value) {
                            $list[$sr_value['sr_no']] = $sr_value['sr_no'];
                        }
                    }
                    if ($value[3] != 'CREATEINSTALLATION') {
                        $inst_model = new TblInstallationDetail();
                        $installed_list = $inst_model->getinstalledSpare($value[0], $value[3]);
                        if (!empty($installed_list->sr_no)) {
                            $list[$installed_list->sr_no] = $installed_list->sr_no;
                        }
                    }
                } else {
                    $model = new TblDispatchDetail();
                    $list = $model->getSerialNo($value[0], $value[1], $value[2]);
                    $install_srno = [];
                    if (!empty($value[3]) && ($value[3] == 'INSTALLATION')) {
                        $model = new TblInstallationDetail();
                        $install_srno = $model->getSerialNo($value[0], $value[1], $value[2]);
                        $list = $list + $install_srno;
                    }
                    $complModel = new TblInstallationDetail();
                    $complaint_sr_list = $complModel->getComplaintPendingSerialNo($value[0]);
                }
            }
            foreach ($list as $key => $r) {
                if (isset($complaint_sr_list)) {
                    if (!in_array($r, $complaint_sr_list)) {
                        $out[] = array('id' => $key, 'name' => $r);
                    }
                } else {
                    $out[] = array('id' => $key, 'name' => $r);
                }
            }
            if (isset($complaint_sr_list)) {
                if (isset($value[4]) && !empty($value[4])) {
                    if (in_array($value[4], $complaint_sr_list)) {
                        $out[] = array('id' => $value[4], 'name' => $value[4]);
                    }
                }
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
                $model = new TblDispatchMaster();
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

    public function actionMachineList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $model = new TblDispatchDetail();
                $list = $model->getMachine($value[0]);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetSerialNoWarranty() {
        $out = NULL;
        if (!empty(Yii::$app->request->post())) {
            $value = Yii::$app->request->post();
            $list = [];
            $old_list = [];
            if (!empty($value['product_code']) && !empty($value['party_code']) && !empty($value['project_code'])) {
                if (!empty($value['inst_detail_code']) && ($value['inst_detail_code'] != 'INSTALLATION')) {
                    $Installation_Date = date('Y-m-d H:i:s', strtotime($value['installation_datetime']));

                    $sp_name = 'sp_app_erpsupport_v1_serialno_warranty';
                    $param = [];
                    $param[] = $value['party_code'];
                    $param[] = $value['product_code'];
                    $param[] = $Installation_Date;
                    $param[] = $value['inst_detail_code'];

                    $output = \Yii::$app->general->getSpData($sp_name, $param);

                    if (!empty($output)) {
                        $list = $output;
                    }
                }
            }
            $html = '<option>Select Serial</option>';
            foreach ($list as $key => $r) {
                $selected = '';
                if ($r['is_selected'] == 1) {
                    $selected = 'selected';
                }
                $html = $html . "<option value='" . $r['sr_no'] . "' data-date='" . Yii::$app->controls->view_date($r['warranty_till_date']) . "' data-period='" . $r['warranty_period'] . "' $selected>" . $r['sr_no'] . "</option>";
            }

            $out = $html;
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
