<?php

namespace app\modules\webservice\controllers;

use Yii;
use app\models\GeneralModel;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\webservice\erpsupport\v1\V1;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;

/**
 * Default controller for the `restservices` module
 */
class CustomerChildController extends CustomerRestController {

    protected $generalModel;

    public function init() {
        parent::init();
        $this->generalModel = new GeneralModel();
    }


}
