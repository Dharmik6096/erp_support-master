<?php

namespace app\modules\usermanagement\controllers;
use Yii;
use app\modules\usermanagement\models\TblUserItemMapping;
use app\modules\usermanagement\models\TblUserItemMappingHistory;
use app\modules\usermanagement\models\TblUserItemMappingSearch;
use yii\web\Response;
use yii\helpers\Json;
use yii\widgets\ActiveForm;

/**
 * TblUserItemMappingController implements the CRUD actions for TblUserItemMapping model.
 */
class TblUserItemMappingController extends \app\controllers\ChildController {

    /**
     * Lists all TblUserItemMapping models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblUserItemMappingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id) {
        $model = new TblUserItemMapping();
        $model = $model->find()->where(['role_name' => $id])->one();
        $searchModel = new TblUserItemMappingSearch();
        $searchModel->role_name = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'model' => $model,
                    'role' => $id,
                    'searchModel'=>$searchModel,
                    'dataProvider'=>$dataProvider,
        ]);
    }

    public function actionCreate() {
        $model = new TblUserItemMapping();
        $master = [];
        $message = '';
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            foreach ($model['product_code'] as $key => $value) {
                $itemModel = new TblUserItemMapping();
                $itemModel->role_name = $model['role_name'];
                $role_name = $model['role_name'];
                $itemModel->product_code = $value;
                if(!$itemModel->validate()) {
                    $array = $itemModel->getErrors();
                    foreach ($array as $key => $value) {
                        $message .= Yii::$app->general->getforeignkey($itemModel->productCode, 'field_value').' '.$array[$key][0].'</br>';
                    }
                }
                else{
                    $master[] = $itemModel;
                }
            }
            if(empty($message)){
                $transaction = $this->generalModel->saveTransaction($master, ['Item mapping', 'create']);
                $itemModel->masterCallUpdate($role_name,'general/master');
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['index']);
                }
            }
            else{
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => Yii::t('app', $message)]);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    public function actionDeleteProduct($id) {
        $model = new TblUserItemMapping();
        $model = $model->findOne($id);
        $role_name = $model->role_name;
        $count = $model->getProductCount($id);
        $history = [];
        if (!empty($model)) {
            $historyModel = new TblUserItemMappingHistory();
            Yii::$app->operation->history($model, $historyModel, 'DELETE');
            $history[] = $historyModel;
        }
        $transaction = $this->generalModel->saveDeleteTransaction([], $history, [$model], ['Product detail', 'delete']);
        if ($transaction == 'customRedirect') {
            $record = ['status' => 'success', 'msg' => Yii::t('app', 'Product deleted successfully.')];
            $model->masterCallUpdate($role_name,'general/master');
        } else {
            $record = ['status' => 'error', 'msg' => Yii::t('app', 'Product not deleted successfully.')];
        }
        Yii::$app->response->format = trim(Response::FORMAT_JSON);
        if($count<=1){
            $record = ['status' => 'success', 'msg' => Yii::t('app', 'Product and role deleted successfully.')];
            return $this->redirect(['index']);
        }
        return Json::encode($record);
    }

    public function actionAddProductDetail() {
        $model = new TblUserItemMapping();
        $data = [];
        $data['status'] = 'error';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $role_name = $model->role_name;
            if ($model->validate()) {
                $transaction = $this->generalModel->saveTransaction([$model], ['Mapping Product Detail', 'create']);
                if ($transaction == 'customRedirect') {
                    $data['status'] = 'success';
                }
                $model->masterCallUpdate($role_name,'general/master');
            } else {
                $data['errors'] = ActiveForm::validate($model);
            }
        }
        return $data;
    }


}
