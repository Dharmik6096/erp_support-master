<?php

namespace app\modules\general\controllers;

use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\general\models\TblGeneralMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;

/**
 * TblGeneralMasterController implements the CRUD actions for TblGeneralMaster model.
 */
class TblGeneralMasterController extends \app\controllers\ChildController {

    public $freeAccessActions = ['get-machine-spare-list', 'get-parent-id', 'depend-data-key', 'get-sub-type-list','get-parent-spare-list'];

    /**
     * Lists all TblGeneralMaster models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblGeneralMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Finds the TblGeneralMaster model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return TblGeneralMaster the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblGeneralMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionGetMachineSpareList() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $model = new TblGeneralMaster();
                $type_1 = $value[0];
                $type_2 = isset($value[1]) ? $value[1] : '';
                $is_mapped = isset($value[2]) ? $value[2] : true;
                $pre_selected_code = isset($value[3]) ? $value[3] : '';
                $list = $model->getMachineSpare($type_1,$type_2,$is_mapped,$pre_selected_code);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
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

    public function actionCreate() {
        $model = new TblGeneralMaster();
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            if ($model->master_type == 'machine_type') {
                $model->scenario = 'machine';
            } elseif ($model->master_type == 'spare_type') {
                $model->scenario = 'spare';
            }
            $model->master_code = Yii::$app->general->getCodeAutoIncrement($model);
            $transaction = $this->generalModel->saveTransaction([$model], ['General Master', 'create']);
            if ($transaction == 'customRedirect') {
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    public function actionDependDataKey() {
        $type = Yii::$app->request->post('master_type');
        $data = Yii::$app->general->getDependKey($type);
        if (!empty($data)) {
            return Json::encode(['status' => 'success', 'data' => $data]);
        } else {
            return Json::encode(['status' => 'error']);
        }
    }

    public function actionGetParentId() {
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $model = new TblGeneralMaster();
                $list = $model->getMasterTypeData($value[0]);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionGetParentSpareList(){
        $out = NULL;
        if (isset($_POST['depdrop_parents'])) {
            $value = $_POST['depdrop_parents'];
            $list = [];
            if (!empty($value[0])) {
                $model = new TblGeneralMaster();
                $parent_id = $value[0];
                $is_mapped = isset($value[1]) ? $value[1] : true;
                $pre_selected_code = isset($value[2]) ? $value[2] : '';
                $list = $model->getParentSpare($parent_id,$is_mapped,$pre_selected_code);
            }
            foreach ($list as $key => $r) {
                $out[] = array('id' => $key,
                    'name' => $r);
            }
            return Json::encode(['output' => $out, 'selected' => '']);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

}
