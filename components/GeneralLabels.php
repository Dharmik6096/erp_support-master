<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\base\Component;
use yii\helpers\Html;
use yii\web\NotFoundHttpException;
use yii\helpers\Json;

class GeneralLabels extends Component {

    private function labelList($type1, $type2) {
        $label = array(
            'title' => array(
                'create' => 'Add New',
                'edit' => 'Update',
                'list' => 'List',
                'view' => ' Detail View'
            ),
            'button' => array(
                'create' => 'save',
                'edit' => 'update'
            ),
            'message' => array(
                'create' => 'Successfully Created',
                'edit' => 'Successfully Updated',
                'delete' => 'Successfully Deleted',
                'info' => '',
            ),
        );
        return $label[$type1][$type2];
    }

    public function title($type, $param = '') {
        if ($type == 'list' || $type == 'view')
            return trim(Yii::t('app', ucwords($param)) . ' ' . Yii::t('app', $this->labelList('title', $type)));
        else
            return trim(Yii::t('app', $this->labelList('title', $type)) . ' ' . Yii::t('app', ucwords($param)));
    }

    public function button($type, $param = '') {
        return trim((Yii::t('app', $this->labelList('button', $type)) . ' ' . Yii::t('app', $param)));
    }

    public function message($type, $param = '') {
        return trim(Yii::t('app', ucwords($param)) . ' ' . Yii::t('app', $this->labelList('message', $type)));
    }

}
