<?php

namespace app\modules\employee\controllers;

use Yii;
use app\modules\employee\models\TblEmployeeAttendance;
use app\modules\employee\models\TblEmployeeAttendanceSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ArrayDataProvider;
use yii\web\Response;
use yii\widgets\ActiveForm;

/**
 * TblEmployeeAttendanceController implements the CRUD actions for TblEmployeeAttendance model.
 */
class TblEmployeeAttendanceController extends \app\controllers\ChildController {

    public $freeAccessActions = ['employee-attendance-detail', 'update-status'];

    /**
     * Lists all TblEmployeeAttendance models.
     * @return mixed
     */
    public function actionIndex() {
        $model = new TblEmployeeAttendanceSearch();
        $request = Yii::$app->request->queryParams;
        $f_from_date = $f_to_date = date('Y-m-d');
        $branch = $user = '';
        if (!empty($request) && !empty($request['TblEmployeeAttendanceSearch'])) {
            $requestData = $request['TblEmployeeAttendanceSearch'];
            $f_from_date = !empty($requestData['f_from_date']) ? date('Y-m-d', strtotime($requestData['f_from_date'])) : date('Y-m-d');
            $f_to_date = !empty($requestData['f_to_date']) ? date('Y-m-d', strtotime($requestData['f_to_date'])) : date('Y-m-d');
            $branch = !empty($requestData['org_master_code']) ? $requestData['org_master_code'] : NULL;
            $user = !empty($requestData['user_code']) ? $requestData['user_code'] : NULL;
        }
        $model->f_from_date = date('d-m-Y', strtotime($f_from_date));
        $model->f_to_date = date('d-m-Y', strtotime($f_to_date));
        $result = Yii::t('app', 'No Data Available.');
        $dataProvider = [];
        $notInArray = ['employee_attendance_code', 'employee_code', 'attendance_status'];
        $model->org_master_code = $branch;
        $model->user_code = $user;
        if ($model->validate()) {
            $sp_name = 'sp_employee_attendance_detail_new';
            $param = [];
            $param[] = Yii::$app->session->get('UserCode');
            $param[] = $f_from_date;
            $param[] = $f_to_date;
            $param[] = $branch;
            $param[] = $user;
            $output = \Yii::$app->general->getSpData($sp_name, $param);
            if (!empty($output)) {
                $result = $output;
                $attr = '';
                foreach ($output[0] as $att => $value) {
                    $attr .= "'" . $att . "',";
                }
                $dataProvider = new ArrayDataProvider([
                    'allModels' => $output,
                    'pagination' => false,
                    'sort' => [
                        'defaultOrder' => [],
                        'attributes' => [
                            $attr
                        ],
                    ],
                ]);
            }
        }
        return $this->render('index', [
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                    'result' => $result,
                    'notInArray' => $notInArray
        ]);
    }

    /**
     * Displays a single TblEmployeeAttendance model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($employee_code) {
        $dsearchModel = new TblEmployeeAttendanceSearch();
        $dsearchModel->employee_code = $employee_code;
        $ddataProvider = $dsearchModel->employeeattendancesearch(Yii::$app->request->queryParams);

        return $this->render('view', [
                    'ddataProvider' => $ddataProvider,
                    'dsearchModel' => $dsearchModel,
        ]);
    }

    /**
     * Creates a new TblEmployeeAttendance model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblEmployeeAttendance();
        $model->scenario = 'create';
        $model->set_status = FALSE;
        $model->date = date('d.m.Y', strtotime("-1 days"));
        if ($model->load(Yii::$app->request->post())) {
            $model->employee_attendance_code = (string) Yii::$app->general->getUniqueKey();
            $model->in_desc = 'Mannual At Portal';
            $model->out_desc = 'Mannual At Portal';
            $model->date = !empty($model->date) ? date('Y-m-d', strtotime($model->date)) : $model->date;
            $model->entry_type = 'PORTAL';
            $model->status = Yii::$app->general->getGeneralMasterCode('leave_status', 'Approved');
            $transaction = $this->generalModel->saveTransaction([$model], ['Employee Attendance', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing TblEmployeeAttendance model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->employee_attendance_code]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TblEmployeeAttendance model.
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
     * Finds the TblEmployeeAttendance model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblEmployeeAttendance the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblEmployeeAttendance::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionEmployeeAttendanceDetail() {
        $model = new TblEmployeeAttendance();
        $model->employee_attendance_code = $_POST['employee_attendance_code'];
        $model = $model->findOne($model->employee_attendance_code);
        return $this->renderAjax('employee_attendance_approve', [
                    'model' => $model
        ]);
    }

    public function actionUpdateStatus() {
        $model = new TblEmployeeAttendance();
        $model->scenario = 'update_status';
        Yii::$app->response->format = Response::FORMAT_JSON;
        if ($model->load(Yii::$app->request->post())) {
            $modelData = $model->findOne($model->employee_attendance_code);
            $child_model = [];
            if (!empty($modelData)) {
                $historyModel = new \app\modules\employee\models\TblEmployeeAttendanceHistory();
                Yii::$app->operation->history($modelData, $historyModel, 'UPDATE');
                $child_model[] = $historyModel;
                $model = $modelData;
                $model->load(Yii::$app->request->post());
                $model->scenario = 'update_status';
                $model->out_time = !empty($model->out_time) ? $model->out_time : '18:30';
            }
            $transaction = $this->generalModel->saveTransaction([$model], [], $child_model, ['Employee Attendance', 'edit']);
            if ($transaction == 'customRedirect') {
                $msg = '';
                if (Yii::$app->session->hasFlash('success')) {
                    $msg = Yii::$app->session->getFlash('success');
                    $msg = $msg['message'];
                    return ['status' => 'success', 'message' => $msg, 'emp_att_code' => $model->employee_attendance_code];
                }
            } else {
                $data = [];
                $data['status'] = 'error';
                $data['errors'] = ActiveForm::validate($model);
                return $data;
            }
        } else {
            $data = [];
            $data['status'] = 'error';
            $data['errors'] = ActiveForm::validate($model);
            return $data;
        }
    }

}
