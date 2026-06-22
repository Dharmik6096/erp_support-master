<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostMenu;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Url;

$action = Yii::$app->controller->action->id;
$cntrl = Yii::$app->controller->id;
$module = Yii::$app->controller->module->id;
$param = Yii::$app->request->get('l');
?>
<!--sidebar starts-->

<?php
echo GhostMenu::widget([
    'encodeLabels' => false,
    'activateParents' => true,
    'linkTemplate' => '<a href="{url}">{label}</a>',
    'options' => ['class' => 'sidebar-nav'],
    'submenuTemplate' => "\n<ul class='sub-menu'>\n{items}\n</ul>\n",
    'items' => [
//        [
//            'label' => '<span class="hidden-xs" >Admin</span>',
//            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="hi hi-tasks sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Admin') . '</span></a>',
//            'items' => [
//                ['label' => '<a href=\'#\'>' . Yii::t('app', 'New Employee') . '</a>', 'active' => ($cntrl == 'pendrive-sync' || ($module == 'syncutility'))],
//                ['label' => '<a href=\'#\'>' . Yii::t('app', 'User List') . '</a>', 'active' => ($cntrl == 'tbl-inbox' || ($module == 'syncutility'))],
//            ],
//        ],
            [
            'label' => '<span class="hidden-xs">Masters</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+g" ><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="gi gi-compass sidebar-nav-icon "></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Masters') . '</span></a>',
            'items' => [
                    ['label' => 'General Master', 'url' => ['/general/tbl-general-master/index']],
                    ['label' => 'Project', 'url' => ['/organisation/tbl-project/index']],
                    ['label' => 'Region', 'url' => ['/organisation/tbl-regions/index']],
                    ['label' => 'Location', 'url' => ['/organisation/tbl-locations/index']],
                    ['label' => 'Organization Master', 'url' => ['/organisation/tbl-organisation-master/index']],
                    ['label' => 'Employee', 'url' => ['/employee/tbl-employee-master/index']],
                    ['label' => 'Application Installation', 'url' => ['/general/tbl-app-activation/index']],
                    ['label' => 'Transfer Party', 'url' => ['/organisation/tbl-master-transfer/index']],
                    ['label' => 'Allow Without Serial No.', 'url' => ['/organisation/tbl-organisation-master/party-permission-list']],
            ],
        ],
//        [
//            'label' => '<span class="hidden-xs" >Organisation</span>',
//            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-group sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Organisation') . '</span></a>',
//            'items' => [
//                ['label' => 'Project', 'url' => ['/organisation/tbl-project/index']],
//                ['label' => 'Location', 'url' => ['/organisation/tbl-locations/index']],
//                ['label' => 'Organisation Master', 'url' => ['/organisation/tbl-organisation-master/index']],
//            ],
//        ],
        [
            'label' => '<span class="hidden-xs" >Operations</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="hi hi-tasks sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Operations') . '</span></a>',
            'items' => [
                    ['label' => 'Inquiry', 'url' => ['/general/tbl-inquiry/index']],
                    ['label' => 'Sales Record', 'url' => ['/inventory/tbl-dispatch/index']],
                    ['label' => 'AMC Record', 'url' => ['/inventory/tbl-amc-type/index']],
                    ['label' => 'Dispatch - VLCC', 'url' => ['/inventory/tbl-dispatch-vlcc/index']],
                    ['label' => 'Installation', 'url' => ['/installation/tbl-installation/index']],
                    ['label' => 'Complaint', 'url' => ['/complaint/tbl-complaint/index']],
                    ['label' => 'Trip Request', 'url' => ['/trip/tbl-trip-request/index']],
                //  ['label' => 'Expense', 'url' => ['/expense/tbl-expense-master/index']],
                ['label' => 'Employee Attendance', 'url' => ['/employee/tbl-employee-attendance/index']],
                    ['label' => 'Employee Leave Detail', 'url' => ['/employee/tbl-employee-leave-detail/index']],
                    ['label' => 'Expense-New', 'url' => ['/misreports/default/expense-summary']],
//                    ['label' => 'Feedback', 'url' => ['/general/tbl-feedback/index']],
                ['label' => 'Feedback', 'url' => ['/general/tbl-service-feedback/index']],
                    ['label' => 'Find Products', 'url' => ['/general/default/serial-no-data']],
                    ['label' => 'PMS', 'url' => ['/pms/tbl-pms-master/index']],
//                ['label' => 'Complaint Activity', 'url' => ['/complaint/tbl-complaint-activity/index']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >Inventory</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-cubes sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Inventory') . '</span></a>',
            'items' => [
                    ['label' => 'Material Dispatch', 'url' => ['/inventory/tbl-material-dispatch/index']],
                    ['label' => 'Material Dispatch To Party', 'url' => ['/inventory/tbl-material-dispatch/party-wise-index']],
                    ['label' => 'Material Stock', 'url' => ['/inventory/tbl-material-stock/index']],
                    ['label' => 'Accept Material Userwise', 'url' => ['/inventory/tbl-material-intransit/accept-material-user-wise']],
                    ['label' => 'Transfer Material Userwise', 'url' => ['/inventory/tbl-material-stock/transffer-stock-user-wise']],
                    ['label' => 'Update Old Spare SR.NO.', 'url' => ['/inventory/tbl-material-stock/update-old-spare-srno']],
                    ['label' => 'Branch Sale', 'url' => ['/inventory/tbl-branch-sale/index']],
                    ['label' => 'Complaint Log', 'url' => ['/complaint/tbl-complaint-log/index']],
                    ['label' => 'Material Stock Opening', 'url' => ['/inventory/tbl-material-stock-opening/index']],
                    ['label' => 'Invoice Update/OW', 'url' => ['/complaint/tbl-complaint/update-complaint-invoice']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >Reports</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="hi hi-list sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Reports') . '</span></a>',
            'items' => [
                    ['label' => 'Sales Data', 'url' => ['/misreports/default/sales-data']],
                    ['label' => 'Party Wise Sale', 'url' => ['/misreports/default/party-wise-sale']],
                    ['label' => 'AMC Details', 'url' => ['/misreports/default/amc-details']],
                    ['label' => 'Trip Minutes of Meeting', 'url' => ['/jasperreports/default/trip-meeting-minutes']],
                    ['label' => 'Installation', 'url' => ['/misreports/default/installation']],
                //  ['label' => 'Complaint', 'url' => ['/misreports/default/complaint']],
                ['label' => 'Complaint-New', 'url' => ['/misreports/default/complaint-new']],
                    ['label' => 'Complaint-New-Second', 'url' => ['/misreports/default/complaint-new-second']],
                    ['label' => 'Service Expense', 'url' => ['/jasperreports/default/service-expense']],
                    ['label' => 'Travel Details', 'url' => ['/misreports/default/travel-details']],
                    ['label' => 'App Installation', 'url' => ['/misreports/default/app-installation']],
                    ['label' => 'Employee Attendance', 'url' => ['/misreports/default/employee-attendance']],
                    ['label' => 'Leave Detail', 'url' => ['/misreports/default/leave-detail']],
                    ['label' => 'Expense Detail', 'url' => ['/misreports/default/expense-detail']],
                    ['label' => 'Attendance Summary', 'url' => ['/misreports/default/employee-attendance-summary']],
                    ['label' => 'App Insta. Analysis', 'url' => ['/misreports/default/app-insta-analysis']],
//                ['label' => 'Branch Performance', 'url' => ['/misreports/default/branch-performance']],
                ['label' => 'Branch Performance-New', 'url' => ['/jasperreports/default/branch-performance']],
                    ['label' => 'Material Stock', 'url' => ['/misreports/default/current-material-stock']],
                    ['label' => 'Expense For', 'url' => ['/misreports/default/expense-for']],
                    ['label' => 'Stock Summary', 'url' => ['/jasperreports/default/stock-summary']],
                    ['label' => 'Branch Wise Spare', 'url' => ['/misreports/default/branch-wise-spare']],
                    ['label' => 'User Wise Spare', 'url' => ['/misreports/default/user-wise-spare']],
                    ['label' => 'User Wise Spare Summary', 'url' => ['/misreports/default/user-wise-spare-summary']],
                    ['label' => 'Employee Attendance-2', 'url' => ['/misreports/default/employee-attendance-new']],
                    ['label' => 'Print Installation', 'url' => ['/jasperreports/default/print-installation']],
                    ['label' => 'Print Service', 'url' => ['/jasperreports/default/print-service']],
                    ['label' => 'Attendance Verification', 'url' => ['/misreports/default/attendance-verification']],
                    ['label' => 'Branch Wise Comp. Count', 'url' => ['/misreports/default/branch-day-wise-complaint-status-count']],
                    ['label' => 'Party Wise Comp. Count', 'url' => ['/misreports/default/party-day-wise-complaint-status-count']],
                    ['label' => 'Branch Spare Transfer', 'url' => ['/misreports/default/branch-spare-transfer-serial-number-wise']],
                    ['label' => 'Engineer Wise Stock', 'url' => ['/misreports/default/engineer-wise-stock']],
                    ['label' => 'Branch Wise Stock', 'url' => ['/misreports/default/branch-wise-stock']],
                    ['label' => 'Employee Spare', 'url' => ['/misreports/default/employee-spare']],
                    ['label' => 'Branch Spare', 'url' => ['/misreports/default/branch-spare']],
                    ['label' => 'Application Reinstallation', 'url' => ['/misreports/default/application-reinstallation']],
                    ['label' => 'Total Dispatch Spare', 'url' => ['/misreports/default/total-dispatch-spare-serial-no-wise']],
                    ['label' => 'Stock Report', 'url' => ['/misreports/default/stock-report']],
                    ['label' => 'PMS Details', 'url' => ['/misreports/default/pms-details']],
                    ['label' => 'Print PMS', 'url' => ['/jasperreports/default/print-preventive-calibration']],
                    ['label' => 'Branch Performance User Wise', 'url' => ['/misreports/default/branch-performance-user-wise']],
                    ['label' => 'Payment Request', 'url' => ['/misreports/default/payment-request']],
                    ['label' => 'Dispatch VLCC', 'url' => ['/misreports/default/dispatch-vlcc']],
                    ['label' => 'Employee Wise Serial No Wise Stock', 'url' => ['/misreports/default/sr-wise-stock']],
                    ['label' => 'UW System Summary', 'url' => ['/misreports/default/uw-system-summary']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >Statistics</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-area-chart sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Statistics') . '</span></a>',
            'items' => [
                    ['label' => 'Total/Approval/Updated', 'url' => ['/misreports/default/total-approv-update']],
                    ['label' => 'Complaint/Machine', 'url' => ['/misreports/default/complaint-machine']],
                    ['label' => 'Complaint/Spare Changed', 'url' => ['/misreports/default/complaint-vs-spare-change']],
                    ['label' => 'Comp./Machine Mismatch', 'url' => ['/misreports/default/complaint-vs-machine-mis-match']],
                    ['label' => 'Inst./Machine Mismatch', 'url' => ['/misreports/default/inst-vs-machine-mis-match']],
                    ['label' => 'Complaint/Spare Mismatch', 'url' => ['/misreports/default/compl-vs-spare-mis-match']],
                    ['label' => 'Travel Km Info', 'url' => ['/misreports/default/travel-km-info']],
                    ['label' => 'Expense Analysis', 'url' => ['/misreports/default/expense-analysis']],
                    ['label' => 'Late Records Detail', 'url' => ['/misreports/default/late-records-detail']],
                    ['label' => 'Complaint Wise Expense', 'url' => ['/misreports/default/complaint-wise-expense']],
                    ['label' => 'Spare Consumption', 'url' => ['/misreports/default/spare-consumption']],
                    ['label' => 'Supply Vs Installation', 'url' => ['/misreports/default/supply-vs-installation']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >Miscellaneous</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-info-circle sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Miscellaneous') . '</span></a>',
            'items' => [
                    ['label' => 'Process Late Records', 'url' => ['/general/tbl-late-records/index']],
                    ['label' => Yii::t('app', 'Bulk Notification'), 'url' => ['/sms/tbl-bulk-notification/index']],
                    ['label' => Yii::t('app', 'CRON- Master Data'), 'url' => ['/site/set-app-master-update-call']],
            // ['label' => Yii::t('app', 'Auto Accept'), 'url' => ['/cron-job/auto-accept-material']],
            // ['label' => Yii::t('app', 'Stock Scheduler'), 'url' => ['/cron-job/opening-stock-scheduler']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >User Management</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-user sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'User Management') . '</span></a>',
            'items' => [
                    ['label' => 'User', 'url' => ['/usermanagement/user/index']],
                    ['label' => 'User Item Mapping', 'url' => ['/usermanagement/tbl-user-item-mapping/index']],
            //    ['label' => 'Permission Group', 'url' => ['/usermanagement/auth-item-group/index']],
            //    ['label' => 'Permission', 'url' => ['/usermanagement/permission/index']],
            //    ['label' => 'Role', 'url' => ['/usermanagement/role/index']],
            ],
        ],
            [
            'label' => '<span class="hidden-xs" >Customer App</span>',
            'template' => '<a href="#" class="sidebar-nav-menu" shortcut_key="shift+alt+b" ><span class="sidebar-nav-ripple animate" style="height: 220px; width: 220px; top: -88px; left: -23px;"></span><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-mobile sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Customer App') . '</span></a>',
            'items' => [
                    ['label' => 'Registrations', 'url' => ['/inventory/tbl-dispatch-vlcc-temp/index']],
            ],
        ],
            [
            'label' => '<i class="gi gi-lock fa-fw sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Change Password') . '</span>',
            'url' => ['/usermanagement/auth/change-own-password']
        ],
            [
            'label' => '<i class="gi gi-power fa-fw sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">' . Yii::t('app', 'Logout') . '</span>',
            'url' => ['/user-management/auth/logout']
        ],
    ],
]);
?>


<!--sidebar ends-->