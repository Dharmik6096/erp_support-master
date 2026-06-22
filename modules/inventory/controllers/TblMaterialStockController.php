<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblMaterialStock;
use app\modules\inventory\models\TblMaterialStockSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\inventory\models\TblMaterialStockTransactionSearch;
use app\modules\inventory\models\TblMaterialStockTransaction;
use yii\helpers\Json;
use yii\base\Model;
use app\modules\inventory\models\TblMaterialStockHistory;
use app\modules\complaint\models\TblComplaintTransaction;

/**
 * TblMaterialStockController implements the CRUD actions for TblMaterialStock model.
 */
class TblMaterialStockController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-serial-no', 'user-spares', 'spare-serialno'];

    /**
     * Lists all TblMaterialStock models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblMaterialStockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionProductDetail($id, $user_code) {
        $searchModel = new TblMaterialStockSearch();
        $searchModel->product_code = $id;
        $searchModel->user_code = $user_code;
        $dataProvider = $searchModel->detailsearch(Yii::$app->request->queryParams);

        return $this->render('_prod_detail', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblMaterialStock model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $dsearchModel = new TblMaterialStockTransactionSearch();
        $dsearchModel->material_stock_code = $id;
        $ddataProvider = $dsearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $this->findModel($id),
                    'ddataProvider' => $ddataProvider, 'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Finds the TblMaterialStock model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblMaterialStock the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblMaterialStock::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionTransfferStock() {
        $model = new TblMaterialStock();
        $txnModel = new TblMaterialStockTransaction();
        $searchModel = new TblMaterialStockSearch();

        $dataProvider = $searchModel->stocktranssearch(Yii::$app->request->queryParams);
        if (Yii::$app->request->post()) {
            $PostData = Yii::$app->request->post('TblMaterialStock');
            $transData = Yii::$app->request->post('TblMaterialStockTransaction');
            $transData['transaction_date'] = date('Y-m-d');
            $data = $model->ProcessTransfer($PostData, $transData);
            $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Transfer Stock', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['/inventory/tbl-material-stock/index']);
            }
        }

        return $this->render('stock_transaction', [
                    'model' => $model,
                    'txnModel' => $txnModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionTransfferStockUserWise() {
        $model = new TblMaterialStock();
        $txnModel = new TblMaterialStockTransaction();
        $searchModel = new TblMaterialStockSearch();
        $dataProvider = $searchModel->stocktransuserwisesearch(Yii::$app->request->queryParams);
        if (Yii::$app->request->post()) {
            $PostData = Yii::$app->request->post('TblMaterialStock');
            $transData = Yii::$app->request->post('TblMaterialStockTransaction');
            $transData['transaction_date'] = date('Y-m-d');
            $data = $model->ProcessTransfer($PostData, $transData);
            $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Transfer Stock', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['/inventory/tbl-material-stock/transffer-stock-user-wise']);
            }
        }

        return $this->render('stock_trans_userwise_detail', [
                    'model' => $model,
                    'txnModel' => $txnModel,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'userwise' => TRUE
        ]);
    }

    public function actionGetSerialNo() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0]) && !empty($value[1])) {
                $model = new TblMaterialStock();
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

    public function actionUpdateOldSpareSrno() {
        $searchModel = new TblMaterialStockSearch();
        $searchModel->scenario = 'tagsrnosearch';
        $serachparam = !empty(Yii::$app->request->post()) ? Yii::$app->request->post() : Yii::$app->request->queryParams;
        $dataProvider = $searchModel->tagsrnosearch($serachparam);
        if (Yii::$app->request->post()) {
            $PostData = Yii::$app->request->post('TblMaterialStock');
            $modelData = $dataProvider->getModels();
            Model::loadMultiple($modelData, Yii::$app->request->post());
            $sr_no = [];
            $grep_no = [];
            $valid = [];
            $saveModel = [];
            foreach ($modelData as $model) {
                $model->sr_no = trim($model->sr_no);
                $model->grep_no = trim($model->grep_no);
                if (!empty($model->sr_no)) {
                    $model->scenario = 'tagsrnoupdate';
                    if (in_array($model->sr_no, $sr_no)) {
                        $valid[] = false;
                        $model->addError('sr_no', Yii::t('app/validation', 'Duplicate Sr.No. found.'));
                    } else if (!empty($model->grep_no) && in_array($model->grep_no, $grep_no)) {
                        $valid[] = false;
                        $model->addError('sr_no', Yii::t('app/validation', 'Duplicate GREP No. found.'));
                    } else {
                        $valid[] = $model->validate();
                    }
                    $sr_no[] = $model->sr_no;
                    $grep_no[] = $model->grep_no;
                }
            }
            if (!in_array(FALSE, $valid)) {
                $cnt = 0;
                foreach ($modelData as $model) {
                    if (!empty($model->sr_no)) {
                        $historyModel = new TblMaterialStockHistory();
                        Yii::$app->operation->history($model, $historyModel, 'UPDATE');
                        $historyModel->attributes = $model->oldAttributes;
                        $historyModel->remarks .= '-tagupdate';
                        $saveModel[] = $historyModel;
                        $comptrn = TblComplaintTransaction::find()->where(['product_code' => $model->product_code, 'old_sr_no' => $model->spare_tag_no, 'entry_type' => 'APPLICATION'])->all();
                        foreach ($comptrn as $complaintmodel) {
                            $complaintmodel->old_sr_no = $model->sr_no;
                            $complaintmodel->old_grep_no = $model->grep_no;
                            $saveModel[] = $complaintmodel;
                        }
                        $stocktrn = TblMaterialStockTransaction::find()->where(['material_stock_code' => $model->material_stock_code, 'product_code' => $model->product_code, 'sr_no' => $model->spare_tag_no])->all();
                        foreach ($stocktrn as $stockmodel) {
                            $stockmodel->sr_no = $model->sr_no;
                            $stockmodel->spare_tag_no = $model->spare_tag_no;
                            $stockmodel->grep_no = $model->grep_no;
                            $saveModel[] = $stockmodel;
                        }
                        $model->scenario = 'default';
                        $saveModel[] = $model;
                        $cnt++;
                    }
                }
                $transaction = $this->generalModel->saveTransaction($saveModel, [$cnt . ' Old Spare SR.NO.', 'edit']);
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['update-old-spare-srno']);
                }
            }
        }

        return $this->render('update_tag_srno', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUserSpares() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $userCode = explode(',', $value[0]);
                $product_type = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
// $checkRls = isset($value[2]) ? $value[2] : true;
                $model = new TblMaterialStock();
                $list = $model->getUserSpare($userCode, $product_type);
            }
// var_dump($value);
// die();   
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetUserSpareQty() {
        $product_code = Yii::$app->request->post('product_code');
        $user_code = Yii::$app->request->post('user_code');
        $model = new TblMaterialStock();
        $data = $model->getUserStock($product_code, $user_code);
// var_dump($data);
        return Json::encode(['status' => 'success', 'qty' => $data]);
    }

    public function actionSpareSerialno() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $product_code = explode(',', $value[0]);
                $user_code = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
// $checkRls = isset($value[2]) ? $value[2] : true;
                $model = new TblMaterialStock();
                $list = $model->getSpareSerial($product_code, $user_code);
            }
// var_dump($value);
// die();   
            foreach ($list as $key => $r) {
                if ($key != '') {
                    $out[] = array('id' => $key,
                        'name' => $r);
                }
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
