<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\base\Component;
use yii\helpers\Json;

class Operation extends Component {

    public function defaults($model, $flag) {
        $model->is_delete = 0;
        switch ($flag) {
            case INSERT : $this->insertDefault($model);
                break;
            case UPDATE : $this->updateDefault($model);
                break;
            case DELETE : $this->deleteDefault($model);
                break;
            default:
                break;
        }
    }

    private function insertDefault($model) {
        $model->created_by = \Yii::$app->user->identity->user_code;
        $model->created_at = date('Y-m-d H:i:s');
    }

    private function updateDefault($model) {
        $model->updated_by = \Yii::$app->user->identity->user_code;
        $model->updated_at = date('Y-m-d H:i:s');
    }

    private function deleteDefault($model) {
        $model->is_delete = 1;
    }

    public function history($model, &$historyModel, $operation) {
        $data = $model->attributes;
        $historyModel->setAttributes($data);

        $user = isset(\Yii::$app->user->identity->user_code) ? \Yii::$app->user->identity->user_code : null;
        if (empty($user)) {
            try {
                $json = Json::decode(Yii::$app->request->getRawBody());
                $user = $json['userId'];
            } catch (\Throwable $ex) {
                
            }
        }

        if ($historyModel->hasAttribute('history_created_at'))
            $historyModel->history_created_at = date('Y-m-d H:i:s');

        if ($historyModel->hasAttribute('operation_type'))
            $historyModel->operation_type = $operation;

        if ($historyModel->hasAttribute('history_created_by') && empty($historyModel->history_created_by))
            $historyModel->history_created_by = $user;
    }

}
