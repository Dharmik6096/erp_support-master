<?php

namespace app\modules\organisation\models;

use Yii;

/**
 * This is the model class for table "tbl_organisation_master_history".
 *
 * @property int $id
 * @property string $org_master_code
 * @property string $org_master_type
 * @property string $organisation_name
 * @property string $parent_code_1
 * @property string $parent_code_2
 * @property string $description
 * @property string $email
 * @property string $mobile_no
 * @property string $contact_person
 * @property string $valid_from
 * @property int $status
 * @property string $capacity
 * @property string $state_code
 * @property string $district_code
 * @property string $sub_district_code
 * @property string $village_code
 * @property string $hamlet_code
 * @property string $bank_code
 * @property string $branch_code
 * @property string $account_no
 * @property string $nearest_branch
 * @property string $location_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $ref_code
 * @property string $branding_1
 * @property string $branding_2
 * @property string $logo
 * @property string $region_code
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblOrganisationMasterHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_organisation_master_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['org_master_code', 'org_master_type', 'organisation_name', 'parent_code_1', 'parent_code_2', 'description', 'email', 'mobile_no', 'contact_person', 'state_code', 'district_code', 'sub_district_code', 'village_code', 'hamlet_code', 'bank_code', 'branch_code', 'account_no', 'nearest_branch', 'location_code', 'created_by', 'updated_by', 'ref_code', 'branding_1', 'branding_2', 'logo', 'region_code', 'operation_type', 'history_created_by'], 'safe'],
            [['valid_from', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
            [['status', 'is_active'], 'safe'],
            [['capacity'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'org_master_code' => 'Org Master Code',
            'org_master_type' => 'Org Master Type',
            'organisation_name' => 'Organization Name',
            'parent_code_1' => 'Parent Code 1',
            'parent_code_2' => 'Parent Code 2',
            'description' => 'Description',
            'email' => 'Email',
            'mobile_no' => 'Mobile No',
            'contact_person' => 'Contact Person',
            'valid_from' => 'Valid From',
            'status' => 'Status',
            'capacity' => 'Capacity',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'sub_district_code' => 'Sub District Code',
            'village_code' => 'Village Code',
            'hamlet_code' => 'Hamlet Code',
            'bank_code' => 'Bank Code',
            'branch_code' => 'Branch Code',
            'account_no' => 'Account No',
            'nearest_branch' => 'Nearest Branch',
            'location_code' => 'Location Code',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'ref_code' => 'Ref Code',
            'branding_1' => 'Branding 1',
            'branding_2' => 'Branding 2',
            'logo' => 'Logo',
            'region_code' => 'Region Code',
            'history_created_at' => 'History Created At',
            'operation_type' => 'Operation Type',
            'history_created_by' => 'History Created By',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblOrganisationMasterHistoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblOrganisationMasterHistoryQuery(get_called_class());
    }
}
