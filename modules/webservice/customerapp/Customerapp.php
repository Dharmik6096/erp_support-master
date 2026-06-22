<?php

namespace app\modules\webservice\customerapp;

/**
 * supervisor module definition class
 */
class Customerapp extends \yii\base\Module {

    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\webservice\customerapp\controllers';

    /**
     * @inheritdoc
     */
    public function init() {
        parent::init();
        $this->modules = [
            'v1' => [
                'class' => 'app\modules\webservice\customerapp\v1\V1',
            ],
        ];
    }

}
