<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblProject;

/**
 * This is the model class for table "tbl_dispatch_import".
 *
 * @property int $dispatch_import_code
 * @property string $invoice_no
 * @property string $party_code
 * @property string $item_code
 * @property string $serial_no
 * @property string $location
 * @property string $sale_datetime
 * @property string $warranty_period
 * @property string $warranty_till_date
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblDispatchImport extends \app\models\ChildModel {

    public $erp_item_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_import';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['invoice_no', 'party_code', 'item_code', 'serial_no', 'location', 'created_by', 'updated_by'], 'string'],
            [['sale_datetime', 'warranty_till_date', 'created_at', 'updated_at', 'project_code', 'erp_item_code'], 'safe'],
            [['warranty_period'], 'number'],
            [['invoice_no', 'party_code', 'serial_no', 'location', 'sale_datetime', 'warranty_period', 'warranty_till_date', 'project_code'], 'required'],
            [['party_code'], 'exist', 'skipOnError' => true, 'targetClass' => TblOrganisationMaster::className(), 'targetAttribute' => ['party_code' => 'org_master_code']],
            [['item_code'], 'exist', 'skipOnError' => true, 'targetClass' => TblGeneralMaster::className(), 'targetAttribute' => ['item_code' => 'master_code']],
            [['party_code'], 'partyCodeValidate'],
            [['invoice_no'], 'itemCodeValidate'],
            [['item_code'], 'required'],
            [['sale_datetime', 'warranty_till_date'], 'convertDateDot'],
            [['sale_datetime', 'warranty_till_date'], 'date', 'format' => 'php:d.m.Y', 'message' => Yii::t('app/validation', 'The format of {attribute} is invalid. eg. 01.12.2018')],
            [['sale_datetime', 'warranty_till_date'], 'convertDate'],
            [['project_code'], 'exist', 'skipOnError' => true, 'targetClass' => TblProject::className(), 'targetAttribute' => ['project_code' => 'project_code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_import_code' => Yii::t('app', 'Dispatch Import Code'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'party_code' => Yii::t('app', 'Party Code'),
            'item_code' => Yii::t('app', 'Item Code'),
            'serial_no' => Yii::t('app', 'Serial No'),
            'location' => Yii::t('app', 'Location'),
            'sale_datetime' => Yii::t('app', 'Sale Datetime'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'warranty_till_date' => Yii::t('app', 'Warranty Till Date'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchIQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblDispatchIQuery(get_called_class());
    }

    public function getOrganisationCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'party_code']);
    }

    public function getMachineType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'item_code']);
    }

    public function getProject() {
        return $this->hasOne(TblProject::className(), ['project_code' => 'project_code']);
    }

    public function getErpItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['item_code' => 'item_code'])->andWhere(['tbl_general_master.master_type' => ['machine_type']]);
    }

    public function partyCodeValidate($attribute, $params) {
        $party_code = $this->organisationCode;
        $error = true;
        if (!empty($party_code->org_master_type)) {
            $type = Yii::$app->general->getGeneralMasterName($party_code->org_master_type);
            if (strtolower($type) == 'party') {
                $error = false;
            }
        }
        if ($error)
            $this->addError($attribute, Yii::t('app', 'Party Code is invalid.'));
    }

    public function itemCodeValidate($attribute, $params) {
        $this->item_code = $this->erp_item_code;
        $data = $this->erpItemCode;
        if (!empty($data)) {
            $this->item_code = $data->master_code;
        } else {
            $this->item_code = NULL;
        }
        $master_code = $this->machineType;
        $error = true;
        if (!empty($master_code->master_type)) {
            if (strtolower($master_code->master_type) == 'machine_type') {
                $error = false;
            }
        }
        if ($error)
            $this->addError($attribute, Yii::t('app', 'Item Code is invalid.'));
    }

    public function convertDateDot() {
        try {
            $this->sale_datetime = Yii::$app->controls->view_date($this->sale_datetime, 'php:d.m.Y');
        } catch (\Exception $e) {
            $this->sale_datetime = '-';
        }
        try {
            $this->warranty_till_date = Yii::$app->controls->view_date($this->warranty_till_date, 'php:d.m.Y');
        } catch (\Exception $e) {
            $this->warranty_till_date = '-';
        }
    }

    public function convertDate() {
        if (empty($this->getErrors())) {
            $this->sale_datetime = !empty($this->sale_datetime) ? Yii::$app->controls->view_date($this->sale_datetime, 'php:Y-m-d') : NULL;
            $this->warranty_till_date = !empty($this->warranty_till_date) ? Yii::$app->controls->view_date($this->sale_datetime, 'php:Y-m-d') : NULL;
        }
    }

}
