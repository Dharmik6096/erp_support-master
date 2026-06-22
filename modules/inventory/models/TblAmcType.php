<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblProject;
use yii\helpers\ArrayHelper;
use app\modules\organisation\models\TblLocations;
use app\modules\installation\models\TblInstallation;
use app\modules\installation\models\TblInstallationDetail;
use app\modules\general\models\TblGeneralMaster;

/**
 * This is the model class for table "tbl_amc_type".
 *
 * @property string $amc_type_code
 * @property string $amc_type
 * @property string $project_code
 * @property string $org_master_code
 * @property string $location_detail
 * @property string $amc_datetime
 * @property string $vehicle_no
 * @property string $mode_of_transport
 * @property string $arriving_detail
 * @property string $driver_detail
 * @property string $received_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $invoice_no
 * @property string $location_code
 * @property string $remarks
 */
class TblAmcType extends \app\models\ChildModel {

    public $company_code, $sr_no, $material_type;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_amc_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['amc_type_code'], 'required'],
                [['project_code', 'org_master_code', 'location_detail', 'amc_datetime', 'amc_type', 'invoice_no'], 'required', 'on' => ['create_master']],
                [['amc_type_code', 'amc_type', 'project_code', 'org_master_code', 'location_detail', 'vehicle_no', 'mode_of_transport', 'arriving_detail', 'driver_detail', 'received_detail', 'created_by', 'updated_by', 'invoice_no', 'location_code', 'remarks'], 'string'],
                [['amc_datetime', 'created_at', 'updated_at', 'material_type', 'sr_no', 'company_code'], 'safe'],
                [['amc_type_code'], 'unique'],
//            [['invoice_no'], 'unique', 'on' => ['create_master']],
            [['invoice_no'], 'validateInvoice', 'skipOnError' => false, 'on' => ['create_master']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'amc_type_code' => Yii::t('app', 'Code'),
            'amc_type' => Yii::t('app', 'AMC Type'),
            'project_code' => Yii::t('app', 'Project Name'),
            'org_master_code' => Yii::t('app', 'Party Name'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'amc_datetime' => Yii::t('app', 'Date'),
            'vehicle_no' => Yii::t('app', 'Vehicle No.'),
            'mode_of_transport' => Yii::t('app', 'Transportation Mode'),
            'arriving_detail' => Yii::t('app', 'Arriving Detail'),
            'driver_detail' => Yii::t('app', 'Driver Detail'),
            'received_detail' => Yii::t('app', 'Received Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'location_code' => Yii::t('app', 'Location'),
            'remarks' => Yii::t('app', 'Remarks'),
        ];
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getProjectCode() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getDetailCode() {
        return $this->hasMany(TblAmcTypeDetail::className(), ['amc_type_code' => 'amc_type_code']);
    }

    public function getLocationCode() {
        return $this->hasOne(TblLocations::className(), ['location_code' => 'location_code']);
    }

    public function getAmcType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'amc_type'])->onCondition(['tbl_general_master.master_type' => 'amc_type']);
    }

    public function validateInvoice($attribute, $params) {
        $count = $this->find()
                ->where(['invoice_no' => $this->invoice_no])
                ->all();
        if (!empty($count)) {
            foreach ($count as $data) {
                $lowerDate = date('Y-m-d', strtotime($data->amc_datetime));
                $higherDate = date('Y-m-d', strtotime($this->amc_datetime));
                if ($higherDate < $lowerDate) {
                    $this->addError($attribute, Yii::t('app', 'Invoice No is already available.'));
                }
            }
        }
    }

    public function getSerialNo($product_code, $party_code) {
        $installedSrNo = TblInstallationDetail::find()
                ->select(['tbl_installation_detail.product_code', 'tbl_installation_detail.sr_no'])
                ->innerJoin('tbl_installation', 'tbl_installation.installation_code=tbl_installation_detail.installation_code')
                ->where(['tbl_installation.status' => 1, 'tbl_installation_detail.product_code' => $product_code]);
        $data = $this->find()
                ->select(['tbl_dispatch_detail.sr_no'])
                ->innerJoin('tbl_dispatch_detail', 'tbl_dispatch_detail.dispatch_code=tbl_dispatch_master.dispatch_code')
                ->leftJoin(['inst' => $installedSrNo], 'inst.product_code=tbl_dispatch_detail.product_code and inst.sr_no = tbl_dispatch_detail.sr_no ')
                ->where(['tbl_dispatch_master.org_master_code' => $party_code, 'tbl_dispatch_detail.product_code' => $product_code, 'inst.sr_no' => NULL])
                ->orderBy('tbl_dispatch_detail.sr_no')
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'sr_no', 'sr_no');
        }

        return $value;
    }

}
