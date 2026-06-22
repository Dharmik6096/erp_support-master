<?php

namespace app\modules\inventory\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\installation\models\TblInstallationDetail;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\TblUserItemMapping;
use DateInterval;

/**
 * This is the model class for table "tbl_amc_type_detail".
 *
 * @property int $amc_type_detail_code
 * @property string $amc_type_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $password
 * @property string $invoice_no
 * @property string $org_master_code
 * @property string $item_name
 * @property string $erp_item_code
 * @property string $warranty_till_date
 */
class TblAmcTypeDetail extends \app\models\ChildModel {

    public $expense_master_code, $item_code, $product_type, $warranty_month, $amc_date;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_amc_type_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['warranty_till_date'], 'date', 'format' => 'php:Y-m-d', 'message' => Yii::t('app/validation', 'The format of Warranty Till Date is invalid. eg. 2019-12-01'), 'on' => ['create_disp', 'import_disp']],
                [['amc_type_code', 'sr_no', 'warranty_period', 'warranty_till_date'], 'required', 'on' => ['create_disp', 'import_disp', 'portalupdate']],
                [['amc_type_detail_code', 'amc_type_code', 'product_code', 'created_by', 'updated_by'], 'string', 'except' => ['portalupdate']],
                [['amc_type_code', 'product_code', 'sr_no', 'created_by', 'updated_by', 'password', 'invoice_no', 'org_master_code', 'item_name', 'erp_item_code', 'item_code', 'amc_date', 'amc_datetime'], 'safe'],
                [['warranty_period'], 'safe'],
                [['item_code'], 'validateProduct', 'skipOnError' => false, 'on' => ['create_disp', 'import_disp']],
//            ['sr_no', 'unique', 'targetAttribute' => ['sr_no', 'product_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['create_disp', 'import_disp', 'portalupdate']],
            [['created_at', 'updated_at', 'warranty_till_date'], 'safe'],
                [['warranty_month'], 'number', 'min' => 0, 'max' => 1200],
                [['password'], function ($attribute, $params) {
                    Yii::$app->general->validatePassword($this, $attribute, $params);
                }, 'skipOnEmpty' => false],
                [['warranty_month'], 'required', 'on' => ['import_disp']],
                [['sr_no'], 'validateSrNo', 'skipOnError' => false, 'on' => ['create_disp', 'import_disp']],
                [['item_code'], 'validateProductMapping', 'skipOnError' => false, 'on' => ['import_disp']]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'amc_type_detail_code' => Yii::t('app', 'AMC Detail'),
            'amc_type_code' => Yii::t('app', 'Amc Type Code'),
            'product_code' => Yii::t('app', 'Product Name'),
            'sr_no' => Yii::t('app', 'Sr. No.'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'password' => Yii::t('app', 'Password'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'item_name' => Yii::t('app', 'Item Name'),
            'erp_item_code' => Yii::t('app', 'Erp Item Code'),
            'warranty_till_date' => Yii::t('app', 'Warranty Till Date'),
            'warranty_month' => Yii::t('app', 'Warranty (Month)'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getDetailCode() {
        return $this->hasOne(TblAmcType::className(), ['amc_type_code' => 'amc_type_code']);
    }

    public function getAmcTypeCode() {
        return $this->hasMany(TblAmcType::className(), ['amc_type_code' => 'amc_type_code']);
    }

    public function dispatchUnit($project_code, $party_code) {

        return $this->find()
                        ->select(['product_code'])
                        ->distinct()
                        ->joinWith(['amcTypeCode'])
                        ->where(['tbl_amc_type.project_code' => $project_code, 'tbl_amc_type.org_master_code' => $party_code])
                        ->groupBy(['product_code'])
                        ->all();
    }

    public function getErpItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['item_code' => 'product_code'])->andWhere(['is_active' => 1]);
    }

    public function validateProduct($attribute, $params) {
        $this->product_code = $this->item_code;
        $data = $this->erpItemCode;
        if (!empty($data)) {
            $this->product_code = $data->master_code;
        } else {
            $this->addError($attribute, Yii::t('app', 'Please enter valid Product Code.'));
        }
    }

    public function getWarrantyPeriod($DispDate, $return_format = 'days') {
        if (!empty($this->warranty_till_date)) {
            $tillDate = date_create(date('Y-m-d', strtotime($this->warranty_till_date)));
            $Date = date_create(date('Y-m-d', strtotime($DispDate)));
            $diff = date_diff($tillDate, $Date);
            if ($return_format == 'month') {
                $difference = $diff->m + ($diff->y * 12);
                if ($diff->d >= 28) {
                    $difference = $difference + round($diff->d / 30);
                }
            } else {
                $difference = $diff->days;
            }
            return $difference;
        } else {
            return 'N\A';
        }
    }

    public function getAmcTypeDetailData($productCode, $sr_no) {
        return $this->find()
                        ->select(['warranty_till_date'])
                        ->where(['product_code' => $productCode, 'sr_no' => $sr_no])
                        ->one();
    }

    public function getSerialNo($product_code, $party_code, $project_code) {
        $data = $this->find()
                ->select(['sr_no'])
                ->joinWith(['amcTypeCode'])
                ->where(['tbl_amc_type.project_code' => $project_code, 'tbl_amc_type.org_master_code' => $party_code, 'tbl_amc_type_detail.product_code' => $product_code])
                ->andWhere(['!=', 'tbl_amc_type_detail.sr_no', ''])
                ->andWhere(['IS NOT', 'tbl_amc_type_detail.sr_no', NULL])
                ->distinct()
                ->orderBy('sr_no')
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, function($data) {
                        return strtoupper($data->sr_no);
                    }, function($data) {
                        return strtoupper($data->sr_no);
                    });
        }
        return $value;
    }

    public function warrantyTillDate($date, $month) {
        $dt = date_create($date);
        $oldDate = date_format($dt, 'd');
        $tillDate = date('Y-m-d', strtotime("+" . $month . " months", strtotime($date)));
        $tillDate = date_create($tillDate);
        $newDate = $tillDate->format("d");
        if ($oldDate != $newDate) {
            $tillDate->sub(new DateInterval("P" . $newDate . "D"));
        }
        $date = $tillDate->format("d");
        $month = $tillDate->format("m");
        $year = $tillDate->format("Y");
        $tillDate = $year . '-' . $month . '-' . $date;
        return $tillDate;
    }

    public function allowEditSrNo() {
        $allowEdit = true;
        $installationModel = new TblInstallationDetail();
        $count = $installationModel->find()
                ->where(['sr_no' => $this->sr_no, 'product_code' => $this->product_code])
                ->count();
        if ($count > 0) {
            $allowEdit = false;
        } else {
            $complaintModel = new TblComplaintDetail();
            $compCount = $complaintModel->find()
                    ->where(['machine_sr_no' => $this->sr_no, 'machine_code' => $this->product_code])
                    ->count();
            if ($compCount > 0) {
                $allowEdit = false;
            }
        }
        return $allowEdit;
    }

    public function validateProductMapping($attribute, $params) {
        $itemMapping = new TblUserItemMapping();
        $data = $itemMapping->validateItemMapping($this->item_code);
        if (empty($data)) {
            $this->addError($attribute, Yii::t('app', 'You don\'t have rights to use this item ' . $this->item_code . '.'));
        }
    }

    public function validateSrNo($attribute, $params) {
        $count = $this->find()
                ->where(['sr_no' => $this->sr_no, 'product_code' => $this->product_code])
                ->all();

        if (!empty($count)) {
            foreach ($count as $data) {

                $new_date = date('Y-m-d', strtotime($data->warranty_till_date));
                $old_date = date('Y-m-d', strtotime($this->amc_datetime));
                if ($old_date < $new_date) {
                    $this->addError($attribute, Yii::t('app', 'Sr.No. is already available.'));
                }
            }
        }
    }

}
