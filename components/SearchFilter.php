<?php

namespace app\components;

use yii;

class SearchFilter {

    public function getRecord($l) {
        $label = [
            'TblExpenseMasterSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'user_code'],
            ],
            'TblOrganisationMasterSearch' => [
                'filter' => ['org_master_type', 'organisation_name'],
            ],
            'TblEmployeeAttendanceSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'org_master_code', 'user_code:org_master_code:user_filter'],
            ],
            'TblInstallationSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'f_company_code', 'f_party_code', 'org_master_code', 'user_code:org_master_code:user_filter', 'installation_code', 'approval_status:general:trip_status'],
            ],
            'TblComplaintSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'f_company_code', 'f_party_code', 'org_master_code', 'user_code:org_master_code:user_filter', 'complaint_code', 'complaint_at:general:complaint_at', 'complaint_status:general:complaint_status', 'approval_status:general:trip_status', 'update_status'],
            ],
            'TblDispatchMasterSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'f_company_code', 'f_party_code', 'invoice_no', 'sr_no', 'master_types'],
            ],
            'TblTravelSearch' => [
                'filter' => ['user_code', 'f_from_date', 'f_to_date', 'travel_code'],
            ],
            'TblEmployeeMasterSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'department_code:general:department', 'designation_code:general:designation', 'org_master_code', 'user_code', 'contact_no_one', 'ref_code_hr', 'active_status'],
            ],
            'UserSearch' => [
                'filter' => ['vendor_type', 'org_master_code', 'username', 'mobile_no'],
            ],
            'TblProjectSearch' => [
                'filter' => ['f_company_code', 'project_name'],
            ],
            'TblLocationsSearch' => [
                'filter' => ['state_code', 'district_code', 'location_name', 'region_code'],
            ],
            'TblRegionsSearch' => [
                'filter' => ['state_code', 'district_code', 'region_name', 'org_master_code'],
            ],
            'TblAppActivationSearch' => [
                'filter' => ['org_master_code', 'user_code:org_master_code:user_filter', 'mobile_no'],
            ],
            'TblEmployeeLeaveDetailSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'org_master_code', 'user_code'],
            ],
            'TblDispatchVlccSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'f_company_code', 'f_party_code', 'contact_person_no'],
            ],
            'TblInquirySearch' => [
                'filter' => ['device_type:general:inquiry_type'],
            ],
            'TblMaterialDispatchSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'to_org_master_code', 'to_user_code', 'invoice_no', 'sr_no'],
                'action' => ['index', 'party-wise-index']
            ],
            'TblMaterialStockSearch' => [
                'filter' => ['spare_code###fa fa-cogs fa-1halfx text-muted:dropdown:product_code', 'sr_no', 'org_master_code', 'user_code'],
            ],
            'TblGeneralMasterSearch' => [
                'filter' => ['master_type', 'field_value', 'item_code'],
            ],
            'TblTripRequestSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'user_code', 'status'],
            ],
            'TblLateRecordsSearch' => [
                'filter' => ['table_name', 'org_master_code', 'user_code', 'f_from_date', 'f_to_date'],
            ],
            'TblMasterTransferSearch' => [
                'filter' => ['f_from_date', 'f_to_date'],
            ],
            'TblBulkNotificationSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'app_type', 'user_type'],
            ],
            'TblAmcTypeSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'f_company_code', 'f_party_code', 'invoice_no', 'sr_no'],
            ],
            'TblPmsMasterSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'f_project_code', 'user_code'],
            ],
            'TblDispatchVlccTempSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'contact_person_no', 'sr_no'],
            ],
            'TblBranchSaleSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'to_org_master_code', 'to_user_code'],
            ],
            'TblComplaintLogSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'org_master_code', 'product_code:general:inquiry_type', 'ticket_no'],
            ],
            'TblMaterialStockOpeningTransactionSearch' => [
                'filter' => ['f_from_date', 'f_to_date', 'org_master_code', 'user_code:org_master_code:user_filter', 'product_type'],
            ],
            'TblServiceFeedbackSearch' => [
                'filter' => ['f_from_date', 'f_to_date'],
            ],
        ];
        return isset($label[$l]) ? $label[$l] : NULL;
    }

}
