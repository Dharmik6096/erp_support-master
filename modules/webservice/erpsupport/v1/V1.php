<?php

namespace app\modules\webservice\erpsupport\v1;

/**
 * v1 module definition class
 */
class V1 extends \yii\base\Module {

    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\webservice\erpsupport\v1\controllers';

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
            'general/master' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_general_master',
                'checkdate' => true,
                'deleted_data' => true,
            ],
            'project/master' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_project_master',
                'checkdate' => true,
                'deleted_data' => true,
            ],
            'organization/master' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_organization_master',
                'checkdate' => true,
                'deleted_data' => true,
            ],
            'product/dispatch-detail' => [
                'param' => 'product_code,sr_no',
                'sp' => 'sp_app_erpsupport_v1_dispatch_detail',
                'checkdate' => false
            ],
            'complaint/master-list' => [
                'param' => 'user_id,complaint_code',
                'sp' => 'sp_app_erpsupport_v1_complaint_master_list',
                'checkdate' => true,
                'call_action' => TRUE,
            ],
            'complaint/details' => [
                'param' => 'user_id,complaint_code',
                'sp' => 'sp_app_erpsupport_v1_complaint_detail',
                'checkdate' => true
            ],
            'complaint/assignment' => [
                'param' => 'user_id,complaint_code',
                'sp' => 'sp_app_erpsupport_v1_complaint_assignment',
                'checkdate' => true
            ],
            'employee/leave-status' => [
                'param' => 'employee_code',
                'sp' => 'sp_app_erpsupport_v1_employee_leave_status',
                'checkdate' => false
            ],
            'project-location/master' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_project_location_master',
                'checkdate' => true,
                'deleted_data' => true,
            ],
            'expense/expense-query' => [
                'param' => 'expense_master_code',
                'sp' => 'sp_app_erpsupport_v1_expense_query',
                'checkdate' => true
            ],
            'user/master' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_user_master',
                'checkdate' => true,
                'deleted_data' => true,
            ],
            'complaint/bi-master-list' => [
                'param' => 'user_id,from_date,to_date',
                'sp' => 'sp_app_erpsupport_v1_bi_complaint_master_list',
                'checkdate' => false,
                'call_action' => TRUE,
            ],
            'employee/bi-leave-detail' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_employee_bi_leave_detail',
                'checkdate' => false
            ],
            'employee/attendance' => [
                'param' => 'attendance_date,user_id',
                'sp' => 'sp_employee_attendance_detail_bi',
                'checkdate' => false
            ],
            'installation/master-list' => [
                'param' => 'user_id,from_date,to_date',
                'sp' => 'sp_app_erpsupport_v1_installation_master',
                'checkdate' => false,
                'call_action' => TRUE,
            ],
            'installation/details' => [
                'param' => 'id',
                'sp' => 'sp_app_erpsupport_v1_installation_details',
                'checkdate' => true
            ],
            'inventory/material-list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_intransit_material',
            ],
            'inventory/stock-list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_stock_list',
            ],
            'inventory/party-list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_party_list',
            ],
            'inventory/party-user' => [
                'param' => 'user_id,org_master_code',
                'sp' => 'sp_app_erpsupport_v1_party_user_list',
            ],
            'employee/self-attendance' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_self_attendance',
            ],
            'trip/request' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_trip_request',
            ],
            'master-data/typewise' => [
                'param' => 'master_type,parent_type,parent_id',
                'sp' => 'sp_app_erpsupport_v1_master_typewise',
            ],
            'trip/list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_trip_list',
            ],
            'region/list' => [
                'param' => '',
                'sp' => 'sp_app_erpsupport_v1_region_list',
            ],
            'user/list' => [
                'param' => '',
                'sp' => 'sp_app_erpsupport_v1_user_list',
            ],
            'trip/details' => [
                'param' => 'trip_code',
                'sp' => 'sp_app_erpsupport_v1_trip_details',
            ],
            'trip/allow' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_allow_trip',
            ],
            'trip/approval-authority' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_approval_authority',
            ],
            'trip/party-list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_trip_party_list',
            ],
            'employee/attendance-status' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_employee_attendance_status',
            ],
            'employee/attendance-list' => [
                'param' => 'user_id,from_date,to_date',
                'sp' => 'sp_app_erpsupport_v1_attendance_list',
            ],
            'installation/sr-no-list' => [
                'param' => 'party_code,product_code',
                'sp' => 'sp_app_erpsupport_v1_pending_installation_serialno',
            ],
            'complaint/machine-sr-no-list' => [
                'param' => 'party_code,product_code',
                'sp' => 'sp_app_erpsupport_v1_complaint_machine_serialno_list',
            ],
            'complaint/spare-sr-no-list' => [
                'param' => 'user_code,product_code',
                'sp' => 'sp_app_erpsupport_v1_complaint_spare_serialno_list',
            ],
            'pms/master-list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_pms_master_list',
                'checkdate' => false,
                'call_action' => TRUE,
            ],
            'pms/details' => [
                'param' => 'pms_master_code',
                'sp' => 'sp_app_erpsupport_v1_pms_detail',
                'checkdate' => false
            ],
            'pms/activity' => [
                'param' => 'pms_master_code,pms_detail_code',
                'sp' => 'sp_app_erpsupport_v1_pms_activity',
                'checkdate' => false
            ],
            'trip-request/list' => [
                'param' => 'user_id',
                'sp' => 'sp_app_erpsupport_v1_trip_list',
                'call_action' => TRUE,
            ],
            'trip-request/subordinates' => [
                'param' => 'trip_code',
                'sp' => 'sp_app_erpsupport_v1_trip_subordinates',
                'call_action' => TRUE,
            ],
            'general/master-second' => [
                'param' => 'role_name,request_url,user_code',
                'sp' => 'sp_app_erpsupport_v1_general_master_second',
            ],
        ];
        return $label;
    }

}
