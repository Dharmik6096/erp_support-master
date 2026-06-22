<?php

namespace app\modules\webservice\customerapp\v1;

/**
 * v1 module definition class
 */
class V1 extends \yii\base\Module {

    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\webservice\customerapp\v1\controllers';

    /**
     * @inheritdoc
     */
    public function init() {
        parent::init();
    }

    public static function getLabels($l) {
        $label = V1::ServiceArray();
        return isset($label[$l]) ? $label[$l] : NULL;
    }

    public static function ServiceArray() {
        $label = [
            'device/list' => [
                'param' => 'mobile_no',
                'sp' => 'sp_app_customer_v1_device_list',
                'checkdate' => false
            ],
            'complaint' => [
                'param' => 'mobile_no',
                'sp' => 'sp_app_customer_v1_complaint',
                'checkdate' => false
            ],
            'installation' => [
                'param' => 'mobile_no',
                'sp' => 'sp_app_customer_v1_installation',
                'checkdate' => false
            ],
            'device-inquiry/master' => [
                'param' => 'master_type',
                'sp' => 'sp_app_customer_v1_device_inquiry_master',
                'checkdate' => false
            ],
            'complaint-sub-type/list' => [
                'param' => 'machine_code',
                'sp' => 'sp_app_customer_v1_device_complaint_sub_type_list',
                'checkdate' => false
            ],
            'machine/list' => [
                'param' => '',
                'sp' => 'sp_app_customer_v1_machine_list',
                'checkdate' => false
            ],
            'feedback/list' => [
                'param' => '',
                'sp' => 'sp_app_customer_v1_feedback_list',
                'checkdate' => false
            ],
            'complaint-history/list' => [
                'param' => 'mobile_no,machine_code,sr_no',
                'sp' => 'sp_app_customer_v1_compliant_history_list',
                'checkdate' => false
            ],
            'complaint-feedback/list' => [
                'param' => 'mobile_no',
                'sp' => 'sp_app_customer_v1_complaint_feedback_list',
                'checkdate' => false
            ],
            'alert-notification/list' => [
                'param' => 'mobile_no',
                'sp' => 'sp_app_customer_v1_alert_notification_list',
                'checkdate' => false
            ],
        ];
        return $label;
    }

}
