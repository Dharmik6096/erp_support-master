<?php

namespace app\modules\inventory\models;

use app\modules\general\models\TblGeneralMaster;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\installation\models\TblInstallationDetail;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\usermanagement\models\TblUserItemMapping;
use DateInterval;

/**
 * This is the model class for table "tbl_dispatch_detail".
 *
 * @property string $dispatch_detail_code
 * @property string $dispatch_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblDispatchDetail extends \app\models\ChildModel {

    public $expense_master_code, $item_code, $product_type, $warranty_month;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_dispatch_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
//            [['dispatch_detail_code'], 'required'],
                [['warranty_till_date'], 'date', 'format' => 'php:Y-m-d', 'message' => Yii::t('app/validation', 'The format of Warranty Till Date is invalid. eg. 2019-12-01'), 'on' => ['create_disp', 'import_disp']],
                [['dispatch_code', 'sr_no', 'warranty_period', 'warranty_till_date'], 'required', 'on' => ['create_disp', 'import_disp', 'portalupdate']],
                [['dispatch_detail_code', 'dispatch_code', 'product_code', 'created_by', 'updated_by'], 'string', 'except' => ['portalupdate']],
                [['dispatch_detail_code', 'dispatch_code', 'product_code', 'created_by', 'updated_by'], 'safe'],
//            [['warranty_period'], 'number'],
            [['created_at', 'updated_at', 'invoice_no', 'item_code', 'sr_no', 'warranty_till_date', 'product_type', 'warranty_month', 'password', 'installation_status'], 'safe'],
                [['dispatch_detail_code'], 'unique'],
                [['item_code'], 'validateProduct', 'skipOnError' => false, 'on' => ['create_disp', 'import_disp']],
                ['sr_no', 'unique', 'targetAttribute' => ['sr_no', 'product_code'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['create_disp', 'import_disp', 'portalupdate']],
                [['warranty_month'], 'number', 'min' => 0, 'max' => 1200],
                [['password'], function ($attribute, $params) {
                    Yii::$app->general->validatePassword($this, $attribute, $params);
                }, 'skipOnEmpty' => false],
                [['warranty_month'], 'required', 'on' => ['import_disp']],
                [['item_code'], 'validateProductMapping','skipOnError' => false, 'on' => ['import_disp']]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'dispatch_detail_code' => Yii::t('app', 'Dispatch Detail Code'),
            'dispatch_code' => Yii::t('app', 'Dispatch Code'),
            'product_code' => Yii::t('app', 'Product Name'),
            'sr_no' => Yii::t('app', 'Sr. No.'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'warranty_month' => Yii::t('app', 'Warranty (Month)'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getDispatchCode() {
        return $this->hasMany(TblDispatchMaster::className(), ['dispatch_code' => 'dispatch_code']);
    }

    public function getDetailCode() {
        return $this->hasOne(TblDispatchMaster::className(), ['dispatch_code' => 'dispatch_code']);
    }

    public function getinstallationDetail() {
        return $this->hasMany(TblInstallationDetail::className(), ['product_code' => 'product_code']);
    }

    public function dispatchUnit($project_code, $party_code) {

        return $this->find()
                        ->select(['product_code'])
                        ->distinct()
                        ->joinWith(['dispatchCode'])
                        ->where(['tbl_dispatch_master.project_code' => $project_code, 'tbl_dispatch_master.org_master_code' => $party_code])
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
                if($diff->d >= 28)
                {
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

    public function getDispDetailData($productCode, $sr_no) {
        return $this->find()
                        ->select(['warranty_till_date'])
                        ->where(['product_code' => $productCode, 'sr_no' => $sr_no])
                        ->one();
    }

    public function getSerialNo($product_code, $party_code, $project_code) {
        $data = $this->find()
                ->select(['tbl_dispatch_detail.sr_no'])
                ->joinWith(['dispatchCode'])
                ->where(['tbl_dispatch_master.project_code' => $project_code, 'tbl_dispatch_master.org_master_code' => $party_code, 'tbl_dispatch_detail.product_code' => $product_code])
                ->andWhere(['!=', 'tbl_dispatch_detail.sr_no', ''])
                ->andWhere(['IS NOT', 'tbl_dispatch_detail.sr_no', NULL]);
            $data->distinct();
            // echo $data->createCommand()->getRawSql();die;
            // $data->orderBy('sr_no');            
        $data=$data->all();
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
        if($oldDate != $newDate) {
            $tillDate->sub(new DateInterval("P" . $newDate . "D"));
        }
        $date = $tillDate->format("d");
        $month = $tillDate->format("m");
        $year = $tillDate->format("Y");
        $tillDate = $year.'-'.$month.'-'.$date;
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

    public function fetchWarrantyDetail($machine,$sr_no,$org_master_code) {
        return $this->find()
            ->where(['product_code' => $machine, 'sr_no' => $sr_no,'org_master_code'=> $org_master_code])
            ->one();
    }

    public function getDispatchDataWithFlag($productCode, $sr_no, $date) {
        $time = new \DateTime($date);
        $date = $time->format('Y-m-d H:i:s');
        return $this->find()
                ->select(['warranty_till_date'])
                ->joinWith(['detailCode'])
                ->where(['product_code' => $productCode, 'sr_no' => $sr_no])
                ->andWhere(['and',['or',['>=','warranty_till_date',$date],['installation_status' => 2]],['<=','tbl_dispatch_master.dispatch_datetime',$date]])
                ->one();
        // echo $data->createCommand()->getRawSql();die;
    }

    public function validateProductMapping($attribute, $params) {
        $itemMapping = new TblUserItemMapping();
        $data = $itemMapping->validateItemMapping($this->item_code);
        if (empty($data)) {
            $this->addError($attribute, Yii::t('app', 'You don\'t have rights to use this item '.$this->item_code.'.'));
        }
    }
    public function getMachine($party_code) {
        $data = $this->find()
                ->select(['product_code'])
                ->distinct()
                ->joinWith(['dispatchCode'])
                ->where(['tbl_dispatch_master.org_master_code' => $party_code])
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'product_code',  function($model) {
                return Yii::$app->general->getforeignkey($model->productCode, 'field_value');
            });
        }
        return $value;
    }
}
