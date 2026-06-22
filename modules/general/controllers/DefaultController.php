<?php

namespace app\modules\general\controllers;

use Yii;
use yii\web\Controller;
use app\modules\inventory\models\TblDispatchDetailSearch;
use app\modules\inventory\models\TblDispatchDetailVlccSearch;
use app\modules\installation\models\TblInstallationDetailSearch;
use app\modules\complaint\models\TblComplaintDetailSearch;
use app\modules\installation\models\TblInstallationRequestSearch;
use app\modules\inventory\models\TblMaterialStockTransactionSearch;
use app\modules\inventory\models\TblMaterialIntransitSearch;
use app\modules\inventory\models\TblMaterialDispatchTransactionSearch;
/**
 * Default controller for the `general` module
 */
class DefaultController extends Controller {

    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex() {
        return $this->render('index');
    }

    public function actionHelpManual($type = '') {
        $this->layout = "@app/themes/eipl\layouts\webView.php";
        return $this->render('help_manual', ['type' => $type]);
    }

    public function actionSerialNoData() {
        $dispatchModel = new TblDispatchDetailSearch();
        $dispatchData = $dispatchModel->serialnosearch(Yii::$app->request->queryParams);
        $dispVlccModel = new TblDispatchDetailVlccSearch();
        $dispVlccModel->machine_sr_no = $dispatchModel->sr_no;
        $dispVlccData = $dispVlccModel->serialnosearch(Yii::$app->request->queryParams);
        $instalModel = new TblInstallationDetailSearch();
        $instalModel->sr_no = $dispatchModel->sr_no;
        $instalData = $instalModel->serialnosearch(Yii::$app->request->queryParams);
        $complaintModel = new TblComplaintDetailSearch();
        $complaintModel->machine_sr_no = $dispatchModel->sr_no;
        $complaintData = $complaintModel->serialnosearch(Yii::$app->request->queryParams);
        $instalreqModel = new TblInstallationRequestSearch();
        $instalreqModel->machine_sr_no = $dispatchModel->sr_no;
        $instalreqData = $instalreqModel->search(Yii::$app->request->queryParams);
        $stockModel = new TblMaterialStockTransactionSearch();
        $stockModel->sr_no = $dispatchModel->sr_no;
        $stockData = $stockModel->serialnosearch(Yii::$app->request->queryParams);
        $materialDispModel = new TblMaterialDispatchTransactionSearch();
        $materialDispModel->sr_no = $dispatchModel->sr_no;
        $materialDispData = $materialDispModel->serialnosearch(Yii::$app->request->queryParams);

        return $this->render('serial_no_detail', [
                    'dispatchModel' => $dispatchModel, 'dispatchData' => $dispatchData,
                    'dispVlccModel' => $dispVlccModel, 'dispVlccData' => $dispVlccData,
                    'instalModel' => $instalModel, 'instalData' => $instalData,
                    'complaintModel' => $complaintModel, 'complaintData' => $complaintData,
                    'instalreqModel' => $instalreqModel, 'instalreqData' => $instalreqData,
                    'stockModel' => $stockModel, 'stockData' => $stockData,
                    'materialDispModel' => $materialDispModel, 'materialDispData' => $materialDispData,
        ]);
    }

}
