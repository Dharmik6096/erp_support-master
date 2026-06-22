<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\GeneralModel;
use app\modules\inventory\models\TblMaterialIntransit;
use app\modules\inventory\models\TblMaterialIntransitSearch;
use app\modules\inventory\models\TblMaterialStock;
use app\modules\inventory\models\TblMaterialStockTransaction;
use app\modules\inventory\models\TblMaterialStockOpeningTransaction;
use app\modules\employee\models\TblEmployeeAttendance;
use app\components\CurlHelper;

//use webvimark\modules\UserManagement\models\User;

class CronJobController extends Controller {

    public $freeAccessActions = ['auto-accept-material', 'opening-stock-scheduler', 'employee-attendance-push'];

    public function behaviors() {

        return [
            'ghost-access' => [
                'class' => 'webvimark\modules\UserManagement\components\GhostAccessControl',
            ],
        ];
    }

    public function actionAutoAcceptMaterial() {
        $model = new TblMaterialIntransit();
        $searchModel = new TblMaterialIntransitSearch();
        // $searchModel->dispatch_date = date('Y-m-d H:i:s');
        $searchModel->dispatch_date = date("Y-m-d", strtotime("-15 days", strtotime(date('Y-m-d H:i:s'))));
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, FALSE, TRUE);
        $data = $dataProvider->getModels();
        $PostData = [];
        foreach ($data as $key => $value) {
            $transist_data['intransit_code'] = $value->intransit_code;
            $transist_data['qty'] = $value->qty;
            $PostData[] = $transist_data;
        }
        if (!empty($PostData)) {
            $message = $model->ProcessMaterial('received', $PostData, $api_data = NULL, 'Auto Accepted', true);
        } else {
            $message = 'Not found any material';
        }
        echo $message ? 'Material Accepted' : $message;
    }

    public function actionOpeningStockScheduler() {
        $openingStockTransaction = new TblMaterialStockOpeningTransaction();
        $openingStockMaterial = $openingStockTransaction->getMaterial(0, 100);
        // $history = [];
        $saveModel = [];
        if (!empty($openingStockMaterial)) {
            $ids = array_map(function ($e) {
                return $e->stock_opening_transaction_code;
            }, $openingStockMaterial);
        }
        if (!empty($ids)) {
            $openingStockTransaction->updateFileStatus($ids);
        }

        $inc = 0;
        $count = 0;
        foreach ($openingStockMaterial as $key => $record) {
            $model = [];
            $openingModel = [];
            $stock = new TblMaterialStock();
            $stock->attributes = $record->attributes;
            $stock->type = $record->type;
            $stock->sr_no = $record->sr_no;
            $checkstock = '';
            $checkstock = $stock->getMaterialStock();
            if (empty($checkstock) && !empty($record->sr_no)) {
                $intransistStock = new TblMaterialIntransit();
                $intransistStock->attributes = $record->attributes;
                $intransistStock = $intransistStock->getIntransistStock();
            }
            $new_stock = (int) $record->qty;
            $old_stock = 0;
            $transactionFlag = 0;
            if (!empty($checkstock)) {
                $stock = $checkstock;
                $old_stock = $stock->qty;
                $stock->grep_no = $record->grep_no;
                $stock->dispatch_date = $record->opening_date;
                if (!empty($stock->sr_no)) {
                    if ($stock->qty != 0 && !empty($stock->qty)) {
                        $record->status = 3;
                        $record->stock_remarks = 'Stock already exists for user ' . $stock->user_code . '-' . Yii::$app->general->getforeignkey($stock->userCode, 'name');
                        $transactionFlag = 1;
                    } elseif ($stock->qty == 0 && empty($stock->qty)) {
                        $intransist = new TblMaterialIntransit();
                        $intransist->attributes = $record->attributes;
                        $intransist = $intransist->getIntransistStock();
                        if (!empty($intransist)) {
                            $transactionFlag = 1;
                            $record->status = 3;
                            $record->stock_remarks = 'Stock already in Intransist from user ' . $intransist->from_user_code . '-' . Yii::$app->general->getforeignkey($intransist->userCode, 'name') . ' To ' . $intransist->to_user_code . '-' . Yii::$app->general->getforeignkey($intransist->toUserCode, 'name');
                            ;
                        } else {
                            $materialStockTran = new TblMaterialStockTransaction();
                            $materialStockTran->attributes = $record->attributes;
                            $materialStockTran = $materialStockTran->getTransactionStock();
                            if (!empty($materialStockTran)) {
                                $transactionFlag = 1;
                                $record->status = 3;
                                $record->stock_remarks = 'Stock in ' . $materialStockTran->transaction_type . ' ' . $materialStockTran->remarks . ' From ' . $materialStockTran->from_user_code . '-' . Yii::$app->general->getforeignkey($materialStockTran->userCode, 'name') . ' To ' . $materialStockTran->to_user_code . '-' . Yii::$app->general->getforeignkey($materialStockTran->toUserCode, 'name');
                            }
                        }
                    }
                } else {
                    $stock->qty = $old_stock + $new_stock;
                    $record->status = 2;
                    $record->stock_remarks = 'Stock Updated in Material Stock';
                }
            } elseif (!empty($intransistStock)) {
                $transactionFlag = 1;
                $record->status = 3;
                $record->stock_remarks = 'Stock already in Intransist from user ' . $intransistStock->from_user_code . '-' . Yii::$app->general->getforeignkey($intransistStock->userCode, 'name') . ' To ' . $intransistStock->to_user_code . '-' . Yii::$app->general->getforeignkey($intransistStock->toUserCode, 'name');
                ;
            } else {
                $stock->material_stock_code = Yii::$app->general->getUniqueKey($inc);
                $stock->qty = $new_stock;
                $stock->created_by = $record->created_by;
                $inc++;
                $record->status = 2;
                $record->stock_remarks = 'Stock Updated in Material Stock';
            }
            $record->status_datetime = date('Y-m-d H:i:s');
            if ($transactionFlag == 0) {
                $model[] = $stock;
                $stocktrn = new TblMaterialStockTransaction();
                $stocktrn->material_stock_code = $stock->material_stock_code;
                $stocktrn->attributes = $record->attributes;
                $stocktrn->old_qty = $old_stock;
                $stocktrn->from_user_code = '1076';
                $stocktrn->from_org_master_code = '4129';
                $stocktrn->to_org_master_code = $record->org_master_code;
                $stocktrn->to_user_code = $record->user_code;
                $stocktrn->new_qty = $new_stock;
                $stocktrn->qty = $old_stock + $new_stock;
                $stocktrn->transaction_date = $record->opening_date;
                $stocktrn->transaction_type = 'opening';
                $stocktrn->remarks = $record->stock_opening_transaction_code . '-' . $record->opening_date . '-bycron';
                $stocktrn->created_by = $record->created_by;
                $model[] = $stocktrn;
            }
            $openingModel[] = $record;
            $generalModel = new GeneralModel();
            $transaction = $generalModel->saveTransaction($model, $openingModel, [], ['Material Stock', 'edit']);
            if ($transaction == 'customRedirect') {
                $count++;
            }
        }
        return $count . ' updated';
    }

    public function actionEmployeeAttendancePush() {
        try {
            $model = new TblEmployeeAttendance();
            $data = $model->getAttendanceData();
            if (!empty($data)) {
                $ids = array_map(function ($e) {
                    return $e->employee_attendance_code;
                }, $data);
                $model->updateAttendanceStatus($ids);

                $inSwipeData = [];
                $outSwipeData = [];
                foreach ($data as $attendance) {
                    $inTime = date('H:i:s', strtotime($attendance->in_time));
                    $inSwipeData[] = [
                        'EmpIdentification' => $attendance->userCode->employeeCode->ref_code_hr,
                        'SwipeDateTime' => $attendance->date . ' ' . $inTime,
                        'TerminalId' => '1111',
                        'SwipeReceivedOnClientSideDateTime' => $attendance->date . ' ' . $inTime,
                        'RowDataId' => $attendance->employee_attendance_code . '0',
                        'SwipeLocation' => !empty($attendance->in_desc) ? preg_replace('/[^a-zA-Z0-9 ]/', '', $attendance->in_desc) : '',
                        'InOutFlag' => 'In',
                    ];

                    $outTime = date('H:i:s', strtotime($attendance->out_time));
                    $outSwipeData[] = [
                        'EmpIdentification' => $attendance->userCode->employeeCode->ref_code_hr,
                        'SwipeDateTime' => $attendance->date . ' ' . $outTime,
                        'TerminalId' => '1111',
                        'SwipeReceivedOnClientSideDateTime' => $attendance->date . ' ' . $outTime,
                        'RowDataId' => $attendance->employee_attendance_code . '1',
                        'SwipeLocation' => !empty($attendance->out_desc) ? preg_replace('/[^a-zA-Z0-9 ]/', '', $attendance->out_desc) : '',
                        'InOutFlag' => 'Out',
                    ];
                }
                $swipeData = array_merge($inSwipeData, $outSwipeData);
                $api = new CurlHelper();
                $api->body = $swipeData;
                $response = $api->sendRequest();
                $msg = $response['Message'];
                if (!empty($response['Code'])) {
                    $code = $response['Code'];
                    if ($code == 1) {
                        $model->updateSuccessStatus($msg, $ids);
                    } else {
                        $model->updateErrorStatus($msg, $ids);
                    }
                } else {
                    $model->updateErrorStatus($msg, $ids);
                }
            }
        } catch (\Exception $e) {
            Yii::error('Error in Employee Attendance: ' . $e->getMessage());
        }
    }

}
