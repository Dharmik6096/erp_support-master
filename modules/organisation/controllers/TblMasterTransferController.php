<?php

namespace app\modules\organisation\controllers;

use Yii;
use app\modules\organisation\models\TblMasterTransfer;
use app\modules\organisation\models\TblMasterTransferSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\modules\inventory\models\TblDispatchMaster;
use yii\helpers\Json;

/**
 * TblMasterTransferController implements the CRUD actions for TblMasterTransfer model.
 */
class TblMasterTransferController extends \app\controllers\ChildController {

    public $freeAccessActions = ['current-org-detail'];

    /**
     * Lists all TblMasterTransfer models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new TblMasterTransferSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new TblMasterTransfer model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate() {
        $model = new TblMasterTransfer();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $master[] = $model->save();

                if ($model->update_transaction == '1') {
                    $location = $model->newProjectCode->locationCode;
                    $location_code = !empty($location) ? $location[0]->location_code : NULL;
                    /* update complaint data */
                    Yii::$app->db->createCommand("update c set c.project_code=:new_project_code,c.org_master_code=:new_org_master_code,c.location_code=:location_code from tbl_complaint c
                                              inner join tbl_complaint_detail cd on cd.complaint_code=c.complaint_code
                                              inner join tbl_dispatch_detail dd on dd.product_code=cd.machine_code and dd.sr_no=cd.machine_sr_no
                                              and dd.invoice_no=:invoice_no")
                            ->bindValue(':new_project_code', $model->new_project_code)
                            ->bindValue(':new_org_master_code', $model->new_org_master_code)
                            ->bindValue(':location_code', $location_code)
                            ->bindValue(':invoice_no', $model->invoice_no)
                            ->execute();
                    /* update complaint data */

                    /* update installation data */
                    Yii::$app->db->createCommand("update i set i.project_code=:new_project_code,i.org_master_code=:new_org_master_code,i.location_code=:location_code from tbl_installation i
                                              inner join tbl_installation_detail id on id.installation_code=i.installation_code
                                              inner join tbl_dispatch_detail dd on dd.product_code=id.product_code and dd.sr_no=id.sr_no
                                              and dd.invoice_no=:invoice_no")
                            ->bindValue(':new_project_code', $model->new_project_code)
                            ->bindValue(':new_org_master_code', $model->new_org_master_code)
                            ->bindValue(':location_code', $location_code)
                            ->bindValue(':invoice_no', $model->invoice_no)
                            ->execute();
                    /* update installation data */
                }
                /* update sales data */
                Yii::$app->db->createCommand("UPDATE tbl_dispatch_master SET project_code=:new_project_code,org_master_code=:new_org_master_code WHERE invoice_no=:invoice_no")
                        ->bindValue(':new_project_code', $model->new_project_code)
                        ->bindValue(':new_org_master_code', $model->new_org_master_code)
                        ->bindValue(':invoice_no', $model->invoice_no)
                        ->execute();

                Yii::$app->db->createCommand("UPDATE tbl_dispatch_detail SET org_master_code=:new_org_master_code WHERE invoice_no=:invoice_no")
                        ->bindValue(':new_org_master_code', $model->new_org_master_code)
                        ->bindValue(':invoice_no', $model->invoice_no)
                        ->execute();
                /* update sales data */

                if ($transaction->isActive && !in_array(FALSE, $master)) {
                    $transaction->commit();
                    Yii::$app->display->message(true, 'Party Transfer', 'create');
                    return $this->redirect(['index']);
                } else {
                    Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                        'message' => Yii::t('app', 'Your transaction is not saved successfully')]);
                    return 'customRender';
                }
            } catch (Exception $e) {
                $transaction->rollback();
                Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                    'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Finds the TblMasterTransfer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblMasterTransfer the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = TblMasterTransfer::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionCurrentOrgDetail() {
        $tr_code = Yii::$app->request->post('invoice_no');
        $model = new TblMasterTransfer();
        $model->invoice_no = $tr_code;
        if (!empty($model->invoiceNo)) {
            $project_name = Yii::$app->general->getforeignkey($model->invoiceNo->projectCode, 'project_name');
            $party_name = Yii::$app->general->getforeignkey($model->invoiceNo->orgMasterCode, 'organisation_name');
            return Json::encode(['status' => 'success', 'project_name' => $project_name, 'party_name' => $party_name, 'project_code' => $model->invoiceNo->project_code, 'party_code' => $model->invoiceNo->org_master_code]);
        } else {
            return Json::encode(['status' => 'error']);
        }
    }

}
