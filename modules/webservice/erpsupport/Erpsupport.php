<?php

namespace app\modules\webservice\erpsupport;

/**
 * supervisor module definition class
 */
class Erpsupport extends \yii\base\Module {

    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\webservice\erpsupport\controllers';

    /**
     * @inheritdoc
     */
    public function init() {
        parent::init();
        $this->modules = [
            'v1' => [
                'class' => 'app\modules\webservice\erpsupport\v1\V1',
            ],
        ];
    }

}
