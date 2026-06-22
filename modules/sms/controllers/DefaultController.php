<?php

namespace app\modules\sms\controllers;

use yii\web\Controller;
use app\modules\webservice\models\TblAppActivation;
use app\modules\sms\models\TblAlertNotification;
use app\modules\sms\models\TblBulkNotification;
use app\models\GeneralModel;

/**
 * Default controller for the `sms` module
 */
class DefaultController extends Controller {

    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex() {
        return $this->render('index');
    }

    public function actionBulkNotification() {
        $model = new TblBulkNotification();
        $model->status = 0;
        $modelData = $model->getPickRecords();

        if (!empty($modelData)) {
            $ids = array_map(function($e) {
                return $e->bulk_notification_id;
            }, $modelData);
            $update = $model->updateFileStatus($ids);
            foreach ($modelData as $row) {

                try {
                    $loginModel = new TblAppActivation();
                    $loginModelData = $loginModel->getLoginData($row);

                    $row->response_datetime = date('Y-m-d H:i:s');
                    $row->status = 2;
                    if (!empty($loginModelData)) {
                        $saveModel = [];
                        foreach ($loginModelData as $detail) {
                            $alertModel = new TblAlertNotification();
                            $alertModel->attributes = $row->attributes;
                            $alertModel->header_info = $row->title;
                            $alertModel->module_type = $row->campaign_name;
                            $alertModel->receiver_detail = !empty($detail->fcm_token) ? $detail->fcm_token : $detail->device_id;
                            $alertModel->refecence_code = $detail->code;
                            $alertModel->entry_datetime = date('Y-m-d H:i:s');
                            $alertModel->activity_type = 'BULK';
                            $saveModel[] = $alertModel;
                        }

                        $generalModel = new GeneralModel();
                        $transaction = $generalModel->saveTransaction($saveModel, ['Bulk Notification', 'create']);
                        if ($transaction == 'customRedirect') {
                            $row->response_datetime = date('Y-m-d H:i:s');
                            $row->status = 2;
                        } else {
                            $row->response_datetime = date('Y-m-d H:i:s');
                            $row->status = 3;
                        }
                    }
                    $row->save();
                } catch (\Throwable $e) {
                    var_dump($e);
                    $row->response_datetime = date('Y-m-d H:i:s');
                    $row->status = 3;
                    $row->save();
                } catch (\yii\db\Exception $e) {
                    var_dump($e);
                    $row->response_datetime = date('Y-m-d H:i:s');
                    $row->status = 3;
                    $row->save();
                }
            }
        }
    }

}
