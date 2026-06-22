<?php

/*
 *
 */

namespace app\components;

use yii\base\Component;

class Path extends Component {

    private $config = [
        '\\app\modules\complaint\models\\' => ['TblAttachment', 'TblComplaint', 'TblComplaintActivity', 'TblComplaintDetail', 'TblComplaintAssignment', 'TblComplaintTransaction', 'TblComplaintHistory', 'TblComplaintActivityHistory', 'TblComplaintAssignmentHistory', 'TblComplaintDetailHistory', 'TblComplaintTransactionHistory', 'TblMobileComplaint'],
        '\\app\modules\employee\models\\' => ['TblEmployeeAttendance', 'TblEmployeeDesignation', 'TblEmployeeExperince', 'TblEmployeeFamilyDetail', 'TblEmployeeLeaveBalance', 'TblEmployeeLeaveDetail', 'TblEmployeeMaster', 'TblEmployeeQualification', 'TblEmployeeSalary', 'TblEmployeeSalaryHead', 'TblEmployeeSalaryTransaction', 'TblEmployeeAttendanceHistory', 'TblEmployeeLeaveDetailHistory', 'TblEmployeeMasterHistory',
            'TblUserBranchMapping', 'TblUserBranchMappingHistory'],
        '\\app\modules\general\models\\' => ['TblGeneralConfig', 'TblGeneralMaster', 'TblFeedback', 'TblInquiry', 'TblLateRecords', 'TblServiceFeedback'],
        '\\app\modules\geo\models\\' => ['TblDistricts', 'TblStates', 'TblSubDistricts', 'TblVillages'],
        '\\app\modules\installation\models\\' => ['TblInstallation', 'TblInstallationDetail', 'TblInstallationMisc', 'TblInstallationHistory', 'TblInstallationDetailHistory', 'TblInstallationMiscHistory', 'TblInstallationRequest'],
        '\\app\modules\inventory\models\\' => ['TblDispatchDetail', 'TblDispatchMaster', 'TblDispatchMasterHistory', 'TblDispatchDetailHistory', 'TblDispatchImport', 'TblMaterialDispatch', 'TblMaterialDispatchTransaction', 'TblMaterialIntransit', 'TblMaterialIntransitHistory', 'TblMaterialStock', 'TblMaterialStockHistory', 'TblMaterialStockTransaction', 'TblDispatchVlccHistory',
            'TblDispatchVlccTemp', 'TblDispatchDetailVlccTemp', 'TblDispatchVlccTempHistory', 'TblDispatchDetailVlccTempHistory'],
        '\\app\modules\organisation\models\\' => ['TblLocations', 'TblMcc', 'TblOrganisationMaster', 'TblPlant', 'TblProject', 'TblProjectGroup', 'TblProjectLocations', 'TblProjectState', 'TblRegions', 'TblProjectHistory', 'TblLocationsHistory', 'TblRegionsHistory', 'TblBranchMaster'],
        '\\app\modules\sms\models\\' => ['TblAlertNotification', 'TblBulkNotification', 'TblBulkNotificationHistory', 'TblApiMaster'],
        '\\app\modules\usermanagement\models\\' => ['TblTravelRoute', 'TblUserLocations', 'TblUserOrganizationMapping', 'TblUserTypes', 'User', 'UserHistory', 'AuthItemGroup', 'TblUserOrganizationMappingHistory', 'Role', 'TblUserHirarchyLevel', 'TblUserItemMapping'],
        '\\app\modules\expense\models\\' => ['TblExpenseDetail', 'TblExpenseFor', 'TblExpenseMaster', 'TblExpenseDetailHistory', 'TblExpenseForHistory', 'TblExpenseMasterHistory', 'TblExpenseQuery', 'TblUserExpenseApprovalDetail'],
        '\\app\modules\travel\models\\' => ['TblTravel', 'TblTravelDetails', 'TblTravelHistory'],
        '\\app\modules\webservice\erpsupport\\' => ['v1'],
        '\\app\modules\trip\models\\' => ['TblTripRequest', 'TblTripDetail', 'TblTripTransaction', 'TblTripTransactionDetail', 'TblTripSubordinates', 'TblTripSubordinatesHistory'],
        '\\app\modules\pms\models\\' => ['TblPmsMaster', 'TblPmsDetail', 'TblPmsActivity', 'TblPmsMasterDetailHistory', 'TblPmsMasterHistory'],
    ];

    public function get($model) {
        foreach ($this->config as $key => $value) {
            if (in_array($model, $value))
                return $key;
        }
        return FALSE;
    }

    public function getModel($model) {
        $model_name = $this->get($model);
        if ($model_name) {
            $model_name = $model_name . $model;
            return new $model_name();
        }
        return FALSE;
    }

    public function define($model) {
        $namespace = $this->get($model);
        return ltrim($namespace, '\\') . $model;
    }

}
