<?php

namespace app\modules\inventory\controllers;

use app\modules\complaint\models\TblComplaintDetail;
use app\modules\general\models\TblGeneralMaster;
use Yii;
use app\modules\inventory\models\TblBranchSale;
use app\modules\inventory\models\TblBranchSaleSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use app\modules\inventory\models\TblBranchSaleTransaction;
use app\modules\inventory\models\TblBranchSaleTransactionSearch;
use app\modules\inventory\models\TblMaterialIntransit;
use app\modules\inventory\models\TblMaterialStock;
use app\modules\inventory\models\TblMaterialStockTransaction;
use app\modules\inventory\models\TblBranchSaleTransactionHistory;
use app\modules\inventory\models\TblBranchSaleHistory;
use yii\widgets\ActiveForm;

// use app\modules\inventory\models\TblBranchSaleSearch;

/**
 * TblBranchSaleController implements the CRUD actions for TblBranchSale model.
 */
class TblBranchSaleController extends \app\controllers\ChildController {

    /**
     * Lists all TblBranchSale models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblBranchSaleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblBranchSale model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $model = new TblBranchSale();
        $model = $model->findOne($id);
        $searchModel = new TblBranchSaleTransactionSearch();
        $searchModel->branch_sale_code = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('view', [
                    'model' => $model,
                    'searchModel' => $searchModel, 'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate() {
        $model = new TblBranchSale();
        $trModel = new TblBranchSaleTransaction();
        if ($model->load(Yii::$app->request->post())) {
            $model->branch_sale_code = Yii::$app->general->getUniqueKey();
            // $model->from_user_code = Yii::$app->session->get('UserCode');
            $model->sale_date = !empty($model->sale_date) ? date('Y-m-d', strtotime($model->sale_date)) : NULL;
            $records = ($model->getTotalRecords()) + 1;
            $model->challan_no = $model->from_org_master_code . '/' . $records;
            $model->total_qty = 0;
            $model->total_amount = 0;
            $model->payment_status = 'PENDING';
            $model->material_type = $model->material_type;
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
                    // var_dump($_POST['TblBranchSaleTransaction']);
                    // die();
                    $this->manualSale($_POST['TblBranchSaleTransaction'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';
                // var_dump($childModel);
                // die();
                // $branchSaleHistory = new TblBranchSaleHistory();
                // $branchSaleHistory->branch_sale_code =  $model->branch_sale_code;
                // Yii::$app->operation->history($model, $branchSaleHistory, 'INSERT');
                // $childModel[] = $branchSaleHistory;
                $transaction = $this->generalModel->saveTransaction($master, [], $childModel, ['Branch Sale', 'create']);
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

    public function actionUpdate($id) {
        $model = new TblBranchSale();
        $model = $model->findOne($id);
        $history_material_type = $model->material_type;
        $model->material_type = 1;
        $SearchModel = new TblBranchSaleTransaction();
        $SearchModel = $SearchModel->getBranchSaleTransaction($model->branch_sale_code);
        $trModel = new TblBranchSaleTransaction();

        // $dataProvider = $trModel->search(Yii::$app->request->queryParams);

        if (Yii::$app->request->post()) {

            $master = [];
            $master[] = $model;
            $childModel = [];
            $deleteModel = [];
            // var_dump($history_material_type);
            // die;
            $branchSaleHistory = new TblBranchSaleHistory();
            $branchSaleHistory->branch_sale_code = $id;
            Yii::$app->operation->history($model, $branchSaleHistory, 'UPDATE');
            $branchSaleHistory->material_type = $history_material_type;
            $childModel[] = $branchSaleHistory;

            $model->load(Yii::$app->request->post());
            $model->branch_sale_code = $id;

            // $model->to_org_master_code = $model->to_org_master_code;
            $model->sale_date = !empty($model->sale_date) ? date('Y-m-d', strtotime($model->sale_date)) : NULL;
            // $model->total_qty = 0;
            // $model->total_amount = 0;
            $model->material_type = $model->material_type;
            $message = '';
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->validate()) {
                if ($model->material_type == 0) {
                    $this->uploadExcel($_POST['file_name'], $model, $childModel, $message);
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                } else if ($model->material_type == 1) {
                    if (isset($_POST['TblBranchSaleTransactionDelete'])) {
                        $this->stockAddition($_POST['TblBranchSaleTransactionDelete'], $model, $childModel, $message, $deleteModel);
                    }
                    if (isset($_POST['TblBranchSaleTransactionUpdate'])) {
                        $this->manualSale($_POST['TblBranchSaleTransactionUpdate'], $model, $childModel, $message);
                    }
                    if (isset($_POST['TblBranchSaleTransactionUpdateDelete'])) {
                        // $this->manualSale($_POST['TblBranchSaleTransactionUpdateDelete'], $model, $childModel, $message);
                        $this->stockUpdate($_POST['TblBranchSaleTransactionUpdateDelete'], $model, $childModel, $message, $deleteModel);
                    }
                    if ($message != '') {
                        return ['status' => 'error', 'message' => $message];
                    }
                }
            } else {
                return ActiveForm::validate($model);
            }
            if ($message == '') {
                $result = 'success';
                foreach ($master as $m) {
                    if (!$m->validate()) {
                        // var_dump($m);
                        var_dump($m->getErrors());
                    }
                }

                foreach ($childModel as $m) {
                    if (!$m->validate()) {
                        // var_dump($m);
                        var_dump($m->getErrors());
                    }
                }

                foreach ($deleteModel as $m) {
                    if (!$m->validate()) {
                        // var_dump($m);
                        var_dump($m->getErrors());
                    }
                }
                // var_dump($childModel);
                // var_dump($deleteModel);
                // var_dump($master);
                // die;

                $transaction = $this->generalModel->saveDeleteTransaction($master, $childModel, $deleteModel, ['Branch Sale', 'edit']);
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


        return $this->render('update', [
                    'model' => $model,
                    'SearchModel' => $SearchModel,
                    'type' => 'update',
                    'trModel' => $trModel,
                        // 'dataProvider' => $dataProvider,
        ]);
    }

    private function manualSale($manualSaleData, $model, &$childModel, &$message) {
        $auto_inc = 0;
        foreach ($manualSaleData as $manualSale) {
            if (is_array($manualSale)) {

                $trModel = new TblBranchSaleTransaction();
                $trModel->setAttributes($manualSale);
                $trModel->branch_sale_code = $model->branch_sale_code;
                $model->total_qty = $model->total_qty + $trModel->qty;
                $model->total_amount = $model->total_amount + $trModel->amount;
                $tblmaterialStock = new TblMaterialStock();
                $record = $tblmaterialStock->getGrepNoAndPassword($trModel->product_code, $model->from_user_code, $trModel->sr_no, false);
                $trModel->grep_no = !empty($record->grep_no) ? $record->grep_no : Null;
                $trModel->password = !empty($record->password) ? $record->password : Null;
                if ($trModel->validate()) {
                    $childModel[] = $trModel;
                    $saveModel = $this->stockDeduction($trModel, $model, NULL, $message);
                    foreach ($saveModel[0] as $value) {
                        $childModel[] = $value;
                    }
                    $auto_inc++;
                } else {
                    foreach ($trModel->getErrors() as $errorkey => $value) {
                        $message .= $value[0] . '<br>';
                    }
                    break;
                }
                // var_dump($childModel);
            }
        }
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
            if ($column_one == 'Product Code' && $column_two == 'Sr No' && $column_three == 'Qty' && $column_four == 'Rate' && $column_five == 'Amount') {
                for ($row = 2; $row <= $worksheet->getHighestRow(); $row ++) {
                    $trModel = new TblBranchSaleTransaction();
                    $trModel->item_code = $worksheet->getCell('A' . $row)->getValue();
                    // $trModel->product_code = $worksheet->getCell('A' . $row)->getValue();
                    $productCodes = TblGeneralMaster::find()->select('master_code')->where(['item_code' => $trModel->item_code])->all();
                    $trModel->qty = 1;
                    $trModel->sr_no = $worksheet->getCell('B' . $row)->getValue();
                    $tblmaterialStock = new TblMaterialStock();
                    $record = $tblmaterialStock->getGrepNoAndPassword($productCodes, $model->from_user_code, $trModel->sr_no);
                    if (!empty($record)) {
                        $trModel->product_code = $record->product_code;
                        $trModel->grep_no = !empty($record->grep_no) ? $record->grep_no : Null;
                        $trModel->password = !empty($record->password) ? $record->password : Null;

                        $trModel->qty = !empty($trModel->sr_no) ? 1 : (!empty($worksheet->getCell('C' . $row)->getValue()) ? $worksheet->getCell('C' . $row)->getValue() : 1);
                        if (!is_numeric($trModel->qty)) {
                            $message .= 'Quantity must be numeric of product "' . $trModel->item_code . '"<br>';
                        }
                        if ($trModel->qty < 0) {
                            $message .= 'Quantity must be positive of product "' . $trModel->item_code . '"<br>';
                        }
                        $trModel->branch_sale_code = $model->branch_sale_code;
                        $trModel->rate = $worksheet->getCell('D' . $row)->getValue();
                        if (!is_numeric($trModel->rate)) {
                            $message .= 'Rate must be numeric of product "' . $trModel->item_code . '"<br>';
                        } else if ($trModel->rate < 0) {
                            $message .= 'Rate must be positive of product "' . $trModel->item_code . '"<br>';
                        } else {
                            $trModel->amount = $trModel->qty * $trModel->rate;
                            $model->total_qty = $model->total_qty + $trModel->qty;
                            $model->total_amount = $model->total_amount + $trModel->amount;
                        }
                        $tbl_material_stock = new TblMaterialStock();
                        $totalProductQty = (int) $tbl_material_stock->getUserStock($trModel->product_code, $model->from_user_code);
                        $serialNos = [];

                        if ($totalProductQty != Null) {
                            if ($totalProductQty < $trModel->qty) {
                                $message .= 'Invalid quantity of product "' . $trModel->item_code . '"<br>';
                            }
                        } else {
                            $message .= 'Product code is invalid. <br>';
                        }
                        if (empty($trModel->sr_no)) {
                            $complaintModel = new TblComplaintDetail();
                            $complaintModel->machine_code = $trModel->product_code;
                            $data = Yii::$app->general->getforeignkey($complaintModel->machineType, 'is_serial_no');
                            $srNo = !empty($data) && $data != 'N/A' ? $data : 0;
                            if ($srNo != 0) {
                                $message .= 'Serial No. is require for "' . $trModel->item_code . '"<br>';
                            }
                        } else {
                            $serial_no = $tbl_material_stock->getSpareSerial($trModel->product_code, $model->from_user_code, false);
                            foreach ($serial_no as $value_sr) {
                                $serialNos[] = $value_sr['sr_no'];
                            }
                            $sr[] = $trModel->sr_no;
                            $filterSerialNo = array_intersect($serialNos, $sr);
                            if ($filterSerialNo == null || $filterSerialNo == '') {
                                $message .= 'Please provide corrent Serial No. for "' . $trModel->item_code . '"<br>';
                            }
                        }
                    } else {
                        $message .= 'Product code is invalid. <br>';
                    }

                    if ($trModel->validate()) {
                        $childModel[] = $trModel;
                        $saveModel = $this->stockDeduction($trModel, $model, NULL, $message);
                        foreach ($saveModel[0] as $value) {
                            $childModel[] = $value;
                        }
                        $auto_inc++;
                    } else {
                        // foreach ($trModel->getErrors() as $errorkey => $value) {
                        //     $message.=$value[0] . '<br>';
                        // }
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

    public function actionImportBranchSale() {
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

    public function stockDeduction($spares, $model, $api_data = NULL, &$message) {
        $saveModel = [];
        $deleteModel = [];
        $inc = 0;
        $record[0] = new TblMaterialStock();
        $new_qty = (int) $spares->qty;
        if ($spares->sr_no != '' || $spares->sr_no != null) {
            $old_qty = $record[0]->getUserStock($spares->product_code, $model->from_user_code, $spares->sr_no);
            $record[0] = TblMaterialStock::find()->where(['product_code' => $spares->product_code, 'user_code' => $model->from_user_code, 'type' => 0, 'sr_no' => $spares->sr_no])->one();
        } else {
            $old_qty = $record[0]->getUserStock($spares->product_code, $model->from_user_code);
            $record[0] = TblMaterialStock::find()->andWhere(['sr_no' => ''])->orWhere(['sr_no' => NULL])->andWhere(['product_code' => $spares->product_code])->andWhere(['user_code' => $model->from_user_code])->andWhere(['type' => 0])->one();
        }
        if (!empty($record[0]) && $old_qty > 0 && $new_qty <= $old_qty) {

            // $branchSaleTransactionHistory = new TblBranchSaleTransactionHistory();
            // Yii::$app->operation->history($record, $branchSaleTransactionHistory, 'INSERT');
            // $saveModel[] = $branchSaleTransactionHistory;
            $stockOldQty = $record[0]->qty;
            $record[0]->qty = (int) $record[0]->qty - $new_qty;
            !empty($api_data['remarks']) ? $record[0]->remarks = $api_data['remarks'] : NULL;
            $saveModel[] = $record[0];
            if ($record[0]->qty < 0) {
                $remainingQty = abs($record[0]->qty);
                $record[0]->qty = 0;
                $material_stock_code = [];
                $material_stock_code [] = $record[0]->material_stock_code;
                $where = ['NOT IN', 'material_stock_code', implode(',', $material_stock_code)];
                for ($i = 1; $i <= $remainingQty; $i++) {

                    $record[$i] = TblMaterialStock::find()->where(['product_code' => $spares->product_code, 'user_code' => $model->from_user_code, 'type' => 0])->andWhere($where)->one();
                    $stockOldQty = $record[$i]->qty;
                    $record[$i]->qty = $record[$i]->qty - $new_qty;
                    if ($record[$i]->qty < 0) {
                        $remainingQty = abs($record[$i]->qty);
                        $record[$i]->qty = 0;
                        $material_stock_code [] = $record[$i]->material_stock_code;
                        $where = ['NOT IN', 'material_stock_code', implode(',', $material_stock_code)];
                    } else {
                        $remainingQty = 0;
                    }
                    !empty($api_data['remarks']) ? $record[$i]->remarks = $api_data['remarks'] : NULL;
                    $saveModel[] = $record[$i];

                    $stocktrn = new TblMaterialStockTransaction();
                    $stocktrn->scenario = 'BranchSale';
                    $stocktrn->material_stock_code = $record[$i]->material_stock_code;
                    $stocktrn->attributes = $api_data;
                    // $stocktrn->attributes = $stock->attributes;
                    $stocktrn->old_qty = $stockOldQty;
                    $stocktrn->new_qty = $new_qty;
                    $stocktrn->qty = ($stockOldQty - $new_qty) < 0 ? 0 : ($stockOldQty - $new_qty);

                    $stocktrn->type = 0;
                    $stocktrn->refference_code = !empty($spares->branch_sale_transaction_code) ? $spares->branch_sale_transaction_code : Null;
                    $stocktrn->grep_no = !empty($record[$i]->grep_no) ? $record[$i]->grep_no : Null;
                    $stocktrn->password = !empty($record[$i]->password) ? $record[$i]->password : Null;
                    $stocktrn->product_code = $spares->product_code;
                    $stocktrn->sr_no = $spares->sr_no;
                    $stocktrn->from_org_master_code = $model->from_org_master_code;
                    $stocktrn->to_org_master_code = $model->to_org_master_code;
                    $stocktrn->from_user_code = $model->from_user_code;
                    $stocktrn->to_user_code = !empty($model->to_user_code) ? $model->to_user_code : NULL;
                    $stocktrn->transaction_date = $model->sale_date;
                    $stocktrn->transaction_type = 'branchsale';
                    $saveModel[] = $stocktrn;
                }
            } else {
                $stocktrn = new TblMaterialStockTransaction();
                $stocktrn->scenario = 'BranchSale';
                $stocktrn->material_stock_code = $record[0]->material_stock_code;
                $stocktrn->attributes = $api_data;
                // $stocktrn->attributes = $stock->attributes;
                $stocktrn->old_qty = $stockOldQty;
                $stocktrn->new_qty = $new_qty;
                $stocktrn->qty = ($stockOldQty - $new_qty) < 0 ? 0 : ($stockOldQty - $new_qty);

                $stocktrn->type = 0;
                $stocktrn->refference_code = !empty($spares->branch_sale_transaction_code) ? $spares->branch_sale_transaction_code : Null;
                $stocktrn->grep_no = !empty($record[0]->grep_no) ? $record[0]->grep_no : Null;
                $stocktrn->password = !empty($record[0]->password) ? $record[0]->password : Null;
                $stocktrn->product_code = $spares->product_code;
                $stocktrn->sr_no = $spares->sr_no;
                $stocktrn->from_org_master_code = $model->from_org_master_code;
                $stocktrn->to_org_master_code = $model->to_org_master_code;
                $stocktrn->from_user_code = $model->from_user_code;
                $stocktrn->to_user_code = !empty($model->to_user_code) ? $model->to_user_code : NULL;
                $stocktrn->transaction_date = $model->sale_date;
                $stocktrn->transaction_type = 'branchsale';
                $saveModel[] = $stocktrn;
            }
        } else {
            $message .= 'Invalid Product Quantity.';
        }
        return [$saveModel];
    }

    public function stockAddition($spares, $model, &$childModel, &$message, &$deleteModel, $api_data = null) {
        foreach ($spares as $spare) {
            if (is_array($spare)) {

                $transaction = TblBranchSaleTransaction::find()->where(['branch_sale_code' => $model->branch_sale_code, 'product_code' => $spare['product_code']])->one();
                if (!empty($transaction)) {
                    $deleteModel[] = $transaction;
                }

                $branchSaleTransactionHistory = new TblBranchSaleTransactionHistory();
                Yii::$app->operation->history($transaction, $branchSaleTransactionHistory, 'DELETE');
                $childModel[] = $branchSaleTransactionHistory;

                if ($spare['sr_no'] != '' || $spare['sr_no'] != null) {
                    $new_qty = (int) $spare['qty'];
                    $record = TblMaterialStock::find()->where(['product_code' => $spare['product_code'], 'user_code' => $model->from_user_code, 'type' => 0, 'sr_no' => $spare['sr_no']])->one();
                } else {
                    $new_qty = (int) $spare['qty'];
                    $record = TblMaterialStock::find()->where(['product_code' => $spare['product_code'], 'user_code' => $model->from_user_code, 'type' => 0])->one();
                }
                if (!empty($record)) {

                    $old_qty = $record->qty;
                    $record->qty = $old_qty + $new_qty;
                    !empty($api_data['remarks']) ? $record->remarks = $api_data['remarks'] : NULL;

                    $model->total_qty = $model->total_qty - $new_qty;
                    $model->total_amount = $model->total_amount - $spare['amount'];

                    $stocktrn = new TblMaterialStockTransaction();
                    $stocktrn->scenario = 'BranchSale';
                    $stocktrn->material_stock_code = $record->material_stock_code;
                    $stocktrn->remarks = 'against-branchsale';
                    // $stocktrn->attributes = $stock->attributes;
                    $stocktrn->old_qty = $old_qty;
                    $stocktrn->new_qty = $new_qty;
                    $stocktrn->qty = $old_qty + $new_qty;

                    $stocktrn->type = 0;
                    $stocktrn->product_code = $spare['product_code'];
                    $stocktrn->refference_code = !empty($transaction->branch_sale_transaction_code) ? $transaction->branch_sale_transaction_code : Null;
                    $stocktrn->grep_no = !empty($record->grep_no) ? $record->grep_no : Null;
                    $stocktrn->password = !empty($record->password) ? $record->password : Null;
                    $stocktrn->sr_no = $spare['sr_no'];
                    $stocktrn->from_org_master_code = $model->to_org_master_code;
                    $stocktrn->to_org_master_code = $model->from_org_master_code;
                    $stocktrn->from_user_code = !empty($model->to_user_code) ? $model->to_user_code : Null;
                    $stocktrn->to_user_code = $model->from_user_code;
                    $stocktrn->transaction_date = $model->sale_date;
                    $stocktrn->transaction_type = 'received';
                    // $childModel[]=$stocktrn;

                    if (!empty($record)) {
                        $childModel[] = $record;
                    }
                    if (!empty($stocktrn)) {
                        $childModel[] = $stocktrn;
                    }
                } else {
                    $message .= 'Invalid Product Quantity.';
                }
            }
        }
    }

    public function stockUpdate($spares, $model, &$childModel, &$message, &$deleteModel, $api_data = null) {
        foreach ($spares as $spare) {
            if (is_array($spare)) {

                $transaction = TblBranchSaleTransaction::find()->where(['branch_sale_transaction_code' => $spare['branch_sale_transaction_code'], 'product_code' => $spare['product_code']])->one();
                if ($transaction->qty != $spare['qty']) {
                    if ($spare['sr_no'] != '' || $spare['sr_no'] != null) {
                        $new_qty = (int) $spare['qty'];
                        $record = TblMaterialStock::find()->where(['product_code' => $spare['product_code'], 'user_code' => $model->from_user_code, 'type' => 0, 'sr_no' => $spare['sr_no']])->one();
                    } else {
                        $new_qty = (int) $spare['qty'];
                        $record = TblMaterialStock::find()->where(['product_code' => $spare['product_code'], 'user_code' => $model->from_user_code, 'type' => 0])->one();
                    }
                    if (!empty($record)) {

                        $branchSaleTransactionHistory = new TblBranchSaleTransactionHistory();
                        Yii::$app->operation->history($transaction, $branchSaleTransactionHistory, 'UPDATE');

                        if ($transaction->qty != $spare['qty']) {
                            $model->total_qty = $model->total_qty - $transaction->qty + $spare['qty'];
                        }

                        if ($transaction->amount != $spare['amount']) {
                            $model->total_amount = $model->total_amount - $transaction->amount + $spare['amount'];
                        }

                        $stock_qty = $record->qty;
                        $transaction_qty = $transaction->qty;
                        if (($stock_qty + $transaction_qty) < $spare['qty']) {
                            $message .= 'Invalid quantity of product ' . $spare['product_code'];
                        } else {
                            $record->qty = ($stock_qty + $transaction_qty) - $spare['qty'];
                        }
                        !empty($api_data['remarks']) ? $record->remarks = $api_data['remarks'] : NULL;

                        $transaction->qty = $spare['qty'];
                        $transaction->rate = $spare['rate'];
                        $transaction->amount = $spare['amount'];

                        $stocktrn = new TblMaterialStockTransaction();
                        $stocktrn->scenario = 'BranchSale';
                        $stocktrn->material_stock_code = $record->material_stock_code;
                        $stocktrn->remarks = 'against-branchsale';
                        // $stocktrn->attributes = $stock->attributes;
                        $stocktrn->old_qty = $stock_qty;
                        $stocktrn->new_qty = $transaction_qty - $spare['qty'];
                        $stocktrn->qty = ($stock_qty + $transaction_qty) - $spare['qty'];
                        $stocktrn->type = 0;
                        $stocktrn->product_code = $spare['product_code'];
                        $stocktrn->refference_code = !empty($spare['branch_sale_transaction_code']) ? $spare['branch_sale_transaction_code'] : Null;
                        $stocktrn->grep_no = !empty($record->grep_no) ? $record->grep_no : Null;
                        $stocktrn->password = !empty($record->password) ? $record->password : Null;
                        $stocktrn->sr_no = $spare['sr_no'];
                        $stocktrn->from_org_master_code = $model->to_org_master_code;
                        $stocktrn->to_org_master_code = $model->from_org_master_code;
                        $stocktrn->from_user_code = !empty($model->to_user_code) ? $model->to_user_code : Null;
                        $stocktrn->to_user_code = $model->from_user_code;
                        $stocktrn->transaction_date = $model->sale_date;
                        $stocktrn->transaction_type = 'received';
                        // $childModel[]=$stocktrn;

                        if (!empty($record)) {
                            $childModel[] = $record;
                        }
                        if (!empty($transaction)) {
                            $childModel[] = $transaction;
                        }
                        if (!empty($stocktrn)) {
                            $childModel[] = $stocktrn;
                        }
                        if (!empty($branchSaleTransactionHistory)) {
                            $childModel[] = $branchSaleTransactionHistory;
                        }
                    } else {
                        $message .= 'Invalid Product Quantity.';
                    }
                }
            }
        }
    }

    public function actionCheckProduct() {
        $product_code = Yii::$app->request->post('product_code');
        $user_code = Yii::$app->request->post('user_code');
        $branch_sale_code = Yii::$app->request->post('branch_sale_code');
        $model = new TblBranchSaleTransaction();
        $data = $model->checkProduct($product_code, $user_code, $branch_sale_code);
        // var_dump($data);
        if ($data != null) {
            $status = 'success';
        } else {
            $status = 'fail';
        }
        return Json::encode(['status' => $status]);
    }

}
