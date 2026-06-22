<?php

namespace app\modules\webservice;

/**
 * webservice module definition class
 */
class webservice extends \yii\base\Module {

    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\webservice\controllers';

    /**
     * {@inheritdoc}
     */
    public function init() {
        parent::init();
        $this->modules = [
            'erpsupport' => [
                'class' => 'app\modules\webservice\erpsupport\Erpsupport',
            ],
            'customerapp' => [
                'class' => 'app\modules\webservice\customerapp\Customerapp',
            ],
        ];
        // custom initialization code goes here
    }

}
