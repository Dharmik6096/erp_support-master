<?php

namespace app\modules\inventory\controllers;

use app\modules\employee\models\TblEmployeeMaster;
use app\modules\general\models\TblGeneralMaster;
use app\modules\inventory\models\TblMaterialStockOpening;
use app\modules\inventory\models\TblMaterialStockOpeningSearch;
use app\modules\inventory\models\TblMaterialStockOpeningTransaction;
use app\modules\inventory\models\TblMaterialStockOpeningTransactionSearch;
use app\modules\usermanagement\models\User;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use yii\widgets\ActiveForm;

class TblMaterialStockOpeningController extends \app\controllers\ChildController {

    public function actionIndex() {
        $searchModel = new TblMaterialStockOpeningTransactionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate() {
        $model = new TblMaterialStockOpening();
        $trModel = new TblMaterialStockOpeningTransaction();
        if ($model->load(Yii::$app->request->post())) {
            $master = [];
            $childModel = [];
            $message = '';
            $model->stock_opening_code = Yii::$app->general->getUniqueKey();
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                if ($model->material_type == 0) {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $master, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == 1) {
                    $this->manualEntry($_POST['TblMaterialStockOpeningTransaction'], $model, $childModel, $master, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            foreach ($master as $m) {
                if (!$m->validate()) {
                    // var_dump($m);
                    var_dump($m->getErrors());
                }
            }
            foreach ($childModel as $m) {
                if (!$m->validate()) {
                    var_dump($m->getErrors());
                }
            }
            // var_dump($childModel);
            // die;
            if ($message == '') {
                $result = 'success';
                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Material Stock Opening', 'create']);
                if ($transaction == 'customRedirect') {
                    $importPath = Yii::$app->basePath . '/web/import/';
                    if (!empty($_POST['file_name'])) {
                        unlink($importPath . $_POST['file_name']);
                    }
                    $url = \yii\helpers\Url::to(['index']);
                    return ['status' => $result, 'url' => $url];
                } else {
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

    private function manualEntry($manualSaleData, $model, &$childModel, &$master, &$message) {
        $auto_inc = 0;
        $product_array = [];
        $openingTransaction = new TblMaterialStockOpeningTransaction();
        foreach ($manualSaleData as $product) {
            if (is_array($product)) {
                $product_array [] = (string) $product['product_code'];
            }
        }
        $vals = array_count_values($product_array);
        $array_check = [];
        $check_sr_no = [];
        $check_grep_no = [];
        $stock_model_array = [];
        foreach ($manualSaleData as $manualSale) {
            if (is_array($manualSale)) {
                $trModel = new TblMaterialStockOpeningTransaction();
                $trModel->setAttributes($manualSale);
                // $trModel->ChangeDuplicateSrNo();
                $trModel->product_code = (string) $manualSale['product_code'];
                if ($array_check == null || !in_array($trModel->product_code, $array_check)) {
                    $stockmodel = new TblMaterialStockOpening();
                    $stockmodel->load(Yii::$app->request->post());
                    $stockmodel->stock_opening_code = Yii::$app->general->getUniqueKey();
                    $stockmodel->transaction_date = date('Y-m-d');
                    $stockmodel->opening_date = !empty($model->opening_date) ? date('Y-m-d', strtotime($model->opening_date)) : NULL;
                    $stock_model_array[$trModel->product_code] = $stockmodel->stock_opening_code;
                    $stockmodel->product_code = $trModel->product_code;
                    if ($trModel->sr_no != '' && $trModel->sr_no != null) {
                        $stockmodel->qty = $vals[$stockmodel->product_code];
                        $array_check [] = $stockmodel->product_code;
                    } else {
                        $stockmodel->qty = $trModel->qty;
                    }
                }
                if (!empty($trModel->sr_no) && !empty($check_sr_no) && isset($check_sr_no[$trModel->product_code])) {
                    if ($trModel->sr_no == $check_sr_no[$trModel->product_code]) {
                        $message .= 'SR no. must be unique "' . $trModel->sr_no . '".<br>';
                    }
                } else {
                    $check_sr_no [$trModel->product_code] = $trModel->sr_no;
                }

                if (!empty($trModel->grep_no) && !empty($check_grep_no) && isset($check_grep_no[$trModel->product_code])) {
                    if ($trModel->grep_no == $check_grep_no[$trModel->product_code]) {
                        $message .= 'GREP no. must be unique "' . $trModel->grep_no . '".<br>';
                    }
                } else {
                    $check_grep_no [$trModel->product_code] = $trModel->grep_no;
                }
                $trModel->stock_opening_code = $stock_model_array[$trModel->product_code];
                // $trModel->stock_opening_code = $stockmodel->stock_opening_code;
                $trModel->transaction_date = $stockmodel->transaction_date;
                $trModel->opening_date = $stockmodel->opening_date;
                $trModel->type = $stockmodel->type;
                $trModel->org_master_code = $stockmodel->org_master_code;
                $trModel->user_code = $stockmodel->user_code;
                $duplication_array [$auto_inc] = $trModel->product_code;
                if ($stockmodel->validate()) {
                    $master[] = $stockmodel;
                } else {
                    foreach ($stockmodel->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                    break;
                }
                if ($trModel->validate()) {
                    $childModel[] = $trModel;
                } else {
                    foreach ($trModel->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                    break;
                }
                $auto_inc ++;
            }
        }
    }

    public function actionImportMaterialStockOpening() {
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

    private function uploadExcel($fileName, $model, &$childModel, &$master, &$message) {
        $importPath = Yii::$app->basePath . '/web/import/';
        $objPHPExcel = \PHPExcel_IOFactory::load($importPath . $fileName);
        $auto_inc = 0;
        $ai = 0;
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            $column_one = $worksheet->getCell('A1')->getValue();
            $column_two = $worksheet->getCell('B1')->getValue();
            $column_three = $worksheet->getCell('C1')->getValue();
            $column_four = $worksheet->getCell('D1')->getValue();
            $column_five = $worksheet->getCell('E1')->getValue();
            $column_six = $worksheet->getCell('F1')->getValue();
            if ($column_one == 'Product Code' && $column_two == 'Sr No' && $column_three == 'Qty' && $column_four == 'Grep No' && $column_five == 'Password' && $column_six == 'Employee Code') {
                $product_array = [];
                $openingTransaction = new TblMaterialStockOpeningTransaction();
                for ($row = 2; $row <= $worksheet->getHighestRow(); $row ++) {
                    $product_array [] = (string) $openingTransaction->validateProduct($worksheet->getCell('A' . $row)->getValue());
                }
                $vals = array_count_values($product_array);
                $array_check = [];
                $stock_model_array = [];
                $product_check_array = [];
                $check_sr_no = [];
                $check_grep_no = [];
                for ($row = 2; $row <= $worksheet->getHighestRow(); $row ++) {
                    $trModel = new TblMaterialStockOpeningTransaction();
                    $item_code = (string) $worksheet->getCell('A' . $row)->getValue();
                    $trModel->product_code = (string) $openingTransaction->validateProduct($worksheet->getCell('A' . $row)->getValue());
                    $trModel->qty = 1;
                    $trModel->sr_no = strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                    // $trModel->ChangeDuplicateSrNo();
                    $emp_code = $worksheet->getCell('F' . $row)->getValue();
                    $check_emp_product = $trModel->product_code . '#' . $emp_code;
                    if (empty($trModel->sr_no)) {
                        if (in_array($check_emp_product, $product_check_array)) {
                            $message .= 'Can\'t add same product twice. Product code "' . $item_code . '" occurs twice with same User "' . $emp_code . '".<br>';
                        } else {
                            $product_check_array[] = $check_emp_product;
                        }
                    } else {
                        if (!empty($check_sr_no) && isset($check_sr_no[$trModel->product_code])) {
                            if ($trModel->sr_no == $check_sr_no[$trModel->product_code]) {
                                $message .= 'Excel sheet consist of same serial no. "' . $trModel->sr_no . '".<br>';
                            }
                        } else {
                            $check_sr_no [$trModel->product_code] = strtoupper(trim($worksheet->getCell('B' . $row)->getValue(), " "));
                        }
                    }
                    $trModel->qty = !empty($trModel->sr_no) ? 1 : (!empty($worksheet->getCell('C' . $row)->getValue()) ? $worksheet->getCell('C' . $row)->getValue() : 1);
                    if (!is_numeric($trModel->qty)) {
                        $message .= 'Quantity must be numeric of product "' . $item_code . '"<br>';
                    }
                    if ($trModel->qty < 0) {
                        $message .= 'Quantity must be positive of product "' . $item_code . '"<br>';
                    }
                    $trModel->grep_no = $worksheet->getCell('D' . $row)->getValue();
                    if (!empty($trModel->grep_no) && !empty($check_grep_no) && isset($check_grep_no[$trModel->product_code])) {
                        if ($trModel->grep_no == $check_grep_no[$trModel->product_code]) {
                            $message .= 'Excel sheet consist of same GREP no. "' . $trModel->grep_no . '".<br>';
                        }
                    } else {
                        $check_grep_no [$trModel->product_code] = $worksheet->getCell('D' . $row)->getValue();
                    }
                    $trModel->password = $worksheet->getCell('E' . $row)->getValue();
                    $post_user_code = $worksheet->getCell('F' . $row)->getValue();
                    // var_dump($post_user_code);die;
                    if (!empty($post_user_code)) {
                        // $user_model = new User();
                        // $user_model->user_code = $post_user_code;
                        // if(!empty(Yii::$app->general->getforeignkey($user_model->empRefferenceCode, 'refference_code'))){
                        //     $employee_code = Yii::$app->general->getforeignkey($user_model->empRefferenceCode, 'refference_code');
                        // }
                        // else{
                        //     $message .= 'User Code  "'.$post_user_code.'" is invalid.<br>';
                        // }
                        $employee_model = new TblEmployeeMaster();
                        $employee_model->employee_code = $post_user_code;
                        $org_master_code = Yii::$app->request->post()['TblMaterialStockOpening']['org_master_code'];

                        if (Yii::$app->general->getforeignkey($employee_model->employeeDetail, 'org_master_code') == $org_master_code) {
                            $user_model = new User();
                            $user_model->refference_code = $post_user_code;
                            $user_model->refference_type = 'tbl_employee_master';
                            $user_model = $user_model->getExistUser();
                            if (!empty($user_model)) {
                                $trModel->user_code = $user_model->user_code;
                            }
                        } else {
                            $message .= 'Employee Code  "' . $post_user_code . '" is not mapped with selected branch.<br>';
                        }
                    } else {
                        $message .= 'Employee Code must not be blank.<br>';
                    }
                    if ($array_check == null || !in_array($trModel->product_code, $array_check)) {
                        $stockmodel = new TblMaterialStockOpening();
                        $stockmodel->load(Yii::$app->request->post());
                        $stockmodel->stock_opening_code = Yii::$app->general->getUniqueKey($ai);
                        $stockmodel->transaction_date = date('Y-m-d');
                        $stockmodel->opening_date = !empty($model->opening_date) ? date('Y-m-d', strtotime($model->opening_date)) : NULL;
                        $stock_model_array[$trModel->product_code] = $stockmodel->stock_opening_code;
                        $stockmodel->product_code = $trModel->product_code;
                        $stockmodel->user_code = !empty($trModel->user_code) ? $trModel->user_code : Null;
                        if ($trModel->sr_no != '' && $trModel->sr_no != null) {
                            $stockmodel->qty = $vals[$stockmodel->product_code];
                            $array_check [] = $stockmodel->product_code;
                        } else {
                            $stockmodel->qty = $trModel->qty;
                        }
                    }
                    $trModel->stock_opening_code = $stock_model_array[$trModel->product_code];
                    $trModel->transaction_date = $stockmodel->transaction_date;
                    $trModel->opening_date = $stockmodel->opening_date;
                    $trModel->type = $stockmodel->type;
                    $trModel->org_master_code = $stockmodel->org_master_code;
                    $productName = Yii::$app->general->getforeignkey($stockmodel->productCode, 'field_value');

                    if ($productName == "N/A") {
                        $message .= 'Spare not found with given product code "' . $item_code . '"<br>';
                    }

                    $gneralModel = new TblGeneralMaster();
                    $data = $gneralModel->getIsSerialNo($trModel->product_code);
                    $srNo = !empty($data) && $data != 'N/A' ? $data : 0;
                    if (empty($trModel->sr_no) && $srNo != 0) {
                        $message .= 'Serial No. is require for "' . $item_code . '"<br>';
                    }
                    if (!empty($trModel->sr_no) && $srNo == 0) {
                        $message .= 'Serial No. is not require for "' . $item_code . '"<br>';
                    }

                    if ($stockmodel->validate()) {
                        $master[] = $stockmodel;
                    } else {
                        foreach ($stockmodel->getErrors() as $errorkey => $value) {
                            $message .= $value[0] . '<br>';
                        }
                        break;
                    }
                    if ($trModel->validate()) {
                        $childModel[] = $trModel;
                    } else {
                        foreach ($trModel->getErrors() as $errorkey => $value) {
                            $message .= $value[0] . '<br>';
                        }
                        $message = 'There is error in Record No : ' . ($row - 1) . '<br>' . $message;
                        break;
                    }
                    $ai++;
                }
                // die;
            } else {
                $message .= 'Invalid Sheet Format.';
            }
            if ((int) $worksheet->getHighestRow() <= 1) {
                $message .= 'Please Upload Valid Excel Sheet.';
            }
        }
    }

}
