<?php

namespace app\modules\organisation\models;

use Yii;
use app\modules\inventory\models\TblDispatchMaster;

/**
 * This is the model class for table "tbl_master_transfer".
 *
 * @property int $master_transfer_code
 * @property string $master_type
 * @property string $transfer_type
 * @property string $invoice_no
 * @property string $old_project_code
 * @property string $new_project_code
 * @property string $old_org_master_code
 * @property string $new_org_master_code
 * @property string $wef_date
 * @property int $status
 * @property int $update_transaction
 * @property string $pick_datetime
 * @property string $response_datetime
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMasterTransfer extends \app\models\ChildModel {

    public $new_company_code, $old_project_name, $old_party_name;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_master_transfer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['status'], 'default', 'value' => 0],
            [['wef_date'], 'default', 'value' => date('Y-m-d H:i:s')],
            [['master_type'], 'default', 'value' => 'Sales Record'],
            [['transfer_type'], 'default', 'value' => 'PARTY'],
            [['invoice_no', 'new_project_code', 'new_org_master_code', 'new_company_code'], 'required'],
            [['master_type', 'transfer_type', 'invoice_no', 'old_project_code', 'new_project_code', 'old_org_master_code', 'new_org_master_code', 'created_by', 'updated_by'], 'safe'],
            [['wef_date', 'pick_datetime', 'response_datetime', 'created_at', 'updated_at'], 'safe'],
            [['status', 'update_transaction'], 'safe'],
            [['invoice_no'], 'exist', 'skipOnError' => true, 'targetClass' => TblDispatchMaster::className(), 'targetAttribute' => ['invoice_no' => 'invoice_no']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'master_transfer_code' => 'Master Transfer Code',
            'master_type' => 'Master Type',
            'transfer_type' => 'Transfer Type',
            'invoice_no' => 'Invoice No.',
            'old_project_code' => 'Old Project',
            'new_project_code' => 'New Project',
            'old_org_master_code' => 'Old Party',
            'new_org_master_code' => 'New Party',
            'wef_date' => 'Transfer Date',
            'status' => 'Status',
            'update_transaction' => 'Is Installation and Complaint Updated',
            'pick_datetime' => 'Pick Datetime',
            'response_datetime' => 'Response Datetime',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'new_company_code' => 'New Company',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMasterTransferQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMasterTransferQuery(get_called_class());
    }

    public function getInvoiceNo() {
        return $this->hasOne(TblDispatchMaster::className(), ['invoice_no' => 'invoice_no']);
    }

    public function getOldProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'old_project_code']);
    }

    public function getNewProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'new_project_code']);
    }

    public function getOldOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'old_org_master_code']);
    }

    public function getNewOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'new_org_master_code']);
    }

}
