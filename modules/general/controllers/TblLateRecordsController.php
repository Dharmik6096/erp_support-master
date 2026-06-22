<?php

namespace app\modules\general\controllers;

use Yii;
use app\modules\general\models\TblLateRecords;
use app\modules\general\models\TblLateRecordsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ArrayDataProvider;
use app\modules\general\models\TblLateRecordsHistory;
use app\modules\webservice\components\HttpRequest;

/**
 * TblLateRecordsController implements the CRUD actions for TblLateRecords model.
 */
class TblLateRecordsController extends \app\controllers\ChildController {
    /**
     * {@inheritdoc}
     */
//    public function behaviors() {
//        return [
//            'verbs' => [
//                'class' => VerbFilter::className(),
//                'actions' => [
//                    'delete' => ['POST'],
//                ],
//            ],
//        ];
//    }

    /**
     * Lists all TblLateRecords models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblLateRecordsSearch();
        if (Yii::$app->request->post() && !empty(Yii::$app->request->post('selection'))) {
            $data = Yii::$app->request->post();
            $selection = $data['selection'];
            $save = [];
            $history_model = [];
            $delete = [];
            foreach ($selection as $select) {
                $model = new TblLateRecords();
                $model->record_id = $select;
                $modelData = $model->findOne($model->record_id);
                if (!empty($modelData)) {
                    $operation_type = $modelData['operation_type'];
                    $historyModel = new TblLateRecordsHistory();
                    Yii::$app->operation->history($modelData, $historyModel, 'DELETE');
                    $history_model[] = $historyModel;
                    $delete[] = $modelData;
                    $transaction_data = $modelData->attributes;
                    $model_name = str_replace(' ', '', ucwords(str_replace('_', ' ', $transaction_data['table_name'])));
                    $model_name = Yii::$app->path->define($model_name);
                    $data = (array) json_decode($transaction_data['json']);
                    $content = !empty($data['content']) ? (array) $data['content'] : [];
                    foreach ($content as $transactions) {
                        $transaction_data = (array) $transactions;
                        $transaction_data = (array) $transaction_data['json'];
                        $model = new $model_name();
                        $request = new HttpRequest();
                        $request->camelCaseToUnderscore($transaction_data);
                        $model->setAttributes($transaction_data);

                        $existInTime = NULL;
                        $existOutTime = NULL;
                        $newInTime = !empty($transaction_data['in_time']) ? date('H:i:s', strtotime($transaction_data['in_time'])) : NULL;
                        $newOutTime = !empty($transaction_data['out_time']) ? date('H:i:s', strtotime($transaction_data['out_time'])) : NULL;

                        $model_data = $model->getExistRecords();
                        if (!empty($model_data)) {
                            $model = $model_data;
                            $history = $model_name . 'History';
                            $historyModel = new $history();
                            Yii::$app->operation->history($model, $historyModel, 'UPDATE');
                            $history_model[] = $historyModel;
                            $existInTime = !empty($model->in_time) ? date('H:i:s', strtotime($model->in_time)) : NULL;
                            $existOutTime = !empty($model->out_time) ? date('H:i:s', strtotime($model->out_time)) : NULL;
                            $model->setAttributes($transaction_data);
                        }
                        if (!empty($existInTime)) {
                            if (!empty($newInTime)) {
                                $model->in_time = $existInTime < $newInTime ? $existInTime : $newInTime;
                            } else {
                                $model->in_time = $existInTime;
                            }
                        }
                        if (!empty($existOutTime)) {
                            if (!empty($newOutTime)) {
                                $model->out_time = $existOutTime > $newOutTime ? $existOutTime : $newOutTime;
                            } else {
                                $model->out_time = $existOutTime;
                            }
                        }
                        $save[] = $model;
                    }
                }
                $transaction = $this->generalModel->saveDeleteTransaction($save, $history_model, $delete, ['Late Records Process', 'create']);
            }
        }

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
        $dispData = $dataProvider->getModels();
        $getDispArray = [];
        if (!empty($searchModel->table_name)) {
            $getDispArray = $this->getDispArray($searchModel->table_name);
        }
        $record = [];
        foreach ($dispData as $disp) {
            if (!empty($disp->table_name)) {
                $json = !empty($disp->json) ? json_decode($disp->json) : [];
                $content = !empty($json->content) ? $json->content : [];
                foreach ($content as $c) {
                    $data = !empty($c->json) ? $c->json : [];
                    if (!empty($data)) {
                        $data = (array) $data;
                        $bindData = [];
                        $bindData['record_id'] = $disp->record_id;
                        $bindData['user_code'] = Yii::$app->general->getName('[user]', 'user_code', $disp->user_code, 'name');
                        foreach ($getDispArray as $key => $dispVal) {
                            $values = explode(':', $dispVal);
                            if (!empty($values[1]) && $values[1] == 'datetime') {
                                $val = !empty($data[$values[0]]) ? date('d-m-Y H:i:s', strtotime($data[$values[0]])) : '';
                            } else if (!empty($values[1]) && $values[1] == 'date') {
                                $val = !empty($data[$values[0]]) ? date('d-m-Y', strtotime($data[$values[0]])) : '';
                            } else {
                                $val = !empty($data[$values[0]]) ? $data[$values[0]] : '';
                            }
                            $bindData['portal_create'] = !empty($disp->created_at) ? date('d-m-Y H:i:s', strtotime($disp->created_at)) : '';
                            $bindData[$key] = $val;
                        }
                        $record[] = $bindData;
                    }
                }
            }
        }
        $keyArray = [];
        $keyArray[] = 'record_id';
        $keyArray[] = 'user_code';
        foreach ($getDispArray as $key => $dispVal) {
            $keyArray[] = $key;
        }
        $keyArray[] = 'portal_create';
        $dataProvider = new ArrayDataProvider([
            'allModels' => $record,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [],
                'attributes' => $keyArray,
            ],
        ]);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'keyArray' => $keyArray
        ]);
    }

    public function getDispArray($table_name) {
        $data = [
            'tbl_employee_attendance' => [
                'date' => 'date:date',
                'in_time' => 'inTime',
                'out_time' => 'outTime',
                'mobile_create' => 'createdAt:datetime',
            ]
        ];
        return !empty($data[$table_name]) ? $data[$table_name] : [];
    }

}
