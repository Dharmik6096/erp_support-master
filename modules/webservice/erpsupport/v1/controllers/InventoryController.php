<?php

namespace app\modules\webservice\erpsupport\v1\controllers;

use Yii;
use app\modules\webservice\controllers\ChildController;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\inventory\models\TblMaterialIntransit;
use app\modules\inventory\models\TblMaterialStock;

class InventoryController extends ChildController {

    public function actionMaterialSave() {
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']);
        $req_data = array_merge($req_content, $this->post_data);
        $model = new TblMaterialIntransit();
        $data = $model->ProcessMaterial($req_data['action_type'], $req_data['material'], $req_data);
        $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Material Accept', 'create']);
        if ($transaction == 'customRedirect') {
            $message = 'Successfully Saved!';
        } else {
            $message = 'Unable to Saved!';
            $this->response['status'] = 501;
        }
        $this->response['data'] = ['success_id' => [], 'error_id' => []];
        $this->response['message'] = $message;
        return $this->response;
    }

    public function actionMaterialTransfer() {
        $req_content = $this->post_data['content'];
        unset($this->post_data['content']);
        $req_data = array_merge($req_content, $this->post_data);
        $model = new TblMaterialStock();
        $data = $model->ProcessTransfer($req_data['material'], $req_data);
        $transaction = $this->generalModel->saveDelete4($data[0], [], $data[1], ['Stock Transfer', 'create']);
        if ($transaction == 'customRedirect') {
            $message = 'Successfully Saved!';
        } else {
            $message = 'Unable to Saved!';
            $this->response['status'] = 501;
        }
        $this->response['data'] = ['success_id' => [], 'error_id' => []];
        $this->response['message'] = $message;
        return $this->response;
    }

}
