<?php

namespace app\modules\complaint\controllers;

use Yii;
use app\modules\complaint\models\TblComplaintLog;
use app\modules\complaint\models\TblComplaintLogSearch;
use yii\filters\AccessControl;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use app\models\GeneralModel;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\helpers\Json;

/**
 * TblComplaintController implements the CRUD actions for TblComplaint model.
 */
class TblComplaintLogController extends Controller {

    public $freeAccessActions = ['create','get-sub-type-list','fetch-branch','check-sr-no'];

    /**
     * Lists all TblComplaint models.
     * @return mixed
     */
    public function behaviors()
    {
       return [
            'access' => [
                'class' => AccessControl::className(),
                 'only'=>[''],
                 'rules' => [
                     [
                        'actions' => ['captcha'],
                        'allow' => true,
                     ],
                ],
             ]
            ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions() {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'app\controllers\CaptchaController',
                'maxLength' => 4,
                'minLength' => 4,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }
    public function actionIndex() {
        $searchModel = new TblComplaintLogSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TblComplaint model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $ajax = false) {
        $model = new TblComplaintLog();
        $model = $model->findOne($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new TblComplaint model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */


    public function actionCreate() {
        $this->layout = "@app/themes/eipl\layouts/freeAccessLayout.php";
        $model = new TblComplaintLog();
        $generalModel = new GeneralModel;
        $model->scenario = 'create';
        $master_model = [];
        $childModel = [];
        if ($model->load(Yii::$app->request->post())) {
            $model->status = '0';
            $model->ticket_no = date('dmY').mt_rand(100000, 999999);
            $model->problem_type == '' || $model->problem_type == Null ? NULL : $model->problem_type;
            $master_model[] = $model;
            $message = '';
            $transaction = $generalModel->saveTransaction($master_model, [], $childModel, ['complaint log', 'create']);
            if ($transaction == 'customRedirect') {
                Yii::$app->getSession()->setFlash('success', ['type' => 'success',
                'message' => Yii::t('app', 'Thank you for contacting us, your ticket is generated and our support team will contact you within 24 hour.<br>Please note Ticket No. <b>'.$model->ticket_no.'</b> for future reference')]);
                return $this->redirect(['create']);
            }
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    public function actionUpdate($id) {
        $model = new TblComplaintLog();
        $generalModel = new GeneralModel;
        $model = $model->findOne($id);
        $master_model = [];
        $childModel = [];
        if ($model->load(Yii::$app->request->post())) {
            $master_model[] = $model;
            foreach ($master_model as $m) {
                if(!$m->validate()) {
                    // var_dump($m);
                    var_dump($m->getErrors());
                }
            }
            
            $message = '';
                $transaction = $generalModel->saveTransaction($master_model, [], $childModel, ['complaint log', 'edit']);
                if ($transaction == 'customRedirect') {
                    return $this->redirect(['index']);
                }
        }

        return $this->render('update', [
                    'model' => $model
        ]);
    }

    public function actionGetSubTypeList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0] && !empty($value[1]))) {
                $model = new TblGeneralMaster();
                $list = $model->getTypeWiseList($value[0], $value[1]);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionFetchBranch(){
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {

            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $parent_code = explode(',', $value[0]);
                // $employee = isset($value[1]) && !empty($value[1]) ? $value[1] : false;
                // $checkRls = isset($value[2]) ? $value[2] : true;
                $model = new TblComplaintLog();
                $list = $model->getOrganizations($parent_code);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }


    public function actionCheckSrNo() {
        $machine = Yii::$app->request->post('machine_code');
        $model = new TblComplaintDetail();
        $model->machine_code = $machine;
        $data = Yii::$app->general->getforeignkey($model->machineType, 'is_serial_no');
        $complaint_type = Yii::$app->general->getforeignkey($model->machineType, 'parent_id');
        $complaint_type = !empty($complaint_type) && $complaint_type != 'N/A' ? $complaint_type : '';
        $srNo = !empty($data) && $data != 'N/A' ? $data : 0;
        return Json::encode(['status' => 'success', 'sr_no' => $srNo, 'complaint_type' => $complaint_type]);
    }

}
