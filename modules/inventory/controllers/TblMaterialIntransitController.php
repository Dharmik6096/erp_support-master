<?php

namespace app\modules\inventory\controllers;

use Yii;
use app\modules\inventory\models\TblMaterialIntransit;
use app\modules\inventory\models\TblMaterialIntransitSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TblMaterialIntransitController implements the CRUD actions for TblMaterialIntransit model.
 */
class TblMaterialIntransitController extends \app\controllers\ChildController {

    /**
     * Lists all TblMaterialIntransit models.
     * @return mixed
     */
    public function actionAcceptMaterial() {
        $model = new TblMaterialIntransit();
        $searchModel = new TblMaterialIntransitSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if (Yii::$app->request->post()) {
            $PostData = Yii::$app->request->post('TblMaterialIntransit');
            $data = $model->ProcessMaterial('received', $PostData, $api_data = NULL, Null, true);
            // $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Material Accept', 'create']);
            // if ($transaction == 'customRedirect') {
            //     return $this->redirect(['/inventory/tbl-material-stock/index']);
            // }
            if ($data) {
                return $this->redirect(['/inventory/tbl-material-stock/index']);
            }
        }

        return $this->render('accept_material', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAcceptMaterialUserWise() {
        $model = new TblMaterialIntransit();
        $searchModel = new TblMaterialIntransitSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, FALSE);
        if (Yii::$app->request->post()) {
            $PostData = Yii::$app->request->post('TblMaterialIntransit');
            if (!empty(Yii::$app->request->post()['status'] == 'reject')) {
                $data = $model->RejectMaterial('received', $PostData, $api_data = NULL, Null, true);
            } else {
                $data = $model->ProcessMaterial('received', $PostData, $api_data = NULL, Null, true);
            }
            // $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Material Accept', 'create']);
            // if ($transaction == 'customRedirect') {
            //     return $this->redirect(['/inventory/tbl-material-intransit/accept-material-user-wise']);
            // }
            if ($data) {
                return $this->redirect(['/inventory/tbl-material-intransit/accept-material-user-wise']);
            }
        }

        return $this->render('accept_material', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'userwise' => TRUE
        ]);
    }

}
