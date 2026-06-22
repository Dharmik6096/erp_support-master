<?php

namespace app\modules\jasperreports\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\base\Model;

class ReportsModel extends Model {

    public $p_from_date, $p_to_date, $p_project_code, $p_company_code, $p_party_code, $report_type, $org_master_code, $user_code, $report_type2, $product_type, $p_trip_party, $p_product_code, $p_org_master_code;
    public $check_days = 366;

    public function hasAttribute($name) {
        return in_array($name, $this->attributes(), true);
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['org_master_code', 'user_code', 'p_company_code', 'p_party_code', 'p_trip_party', 'p_product_code', 'p_org_master_code'], 'default', 'value' => ''],
            [['report_type', 'org_master_code', 'report_type2', 'product_type', 'p_from_date', 'p_to_date', 'user_code', 'p_project_code', 'p_company_code', 'p_party_code', 'p_trip_party'], 'safe'],
            [['p_project_code', 'p_company_code', 'p_party_code', 'p_from_date', 'p_to_date', 'report_type'], 'required', 'on' => 'ServiceExpenseWith'],
            [['p_project_code', 'p_company_code', 'p_party_code', 'p_from_date', 'p_to_date', 'report_type'], 'required', 'on' => 'ServiceExpenseWithout'],
            [['p_from_date', 'p_to_date', 'report_type'], 'required', 'on' => 'BranchPerformance'],
            [['p_from_date', 'p_to_date', 'report_type', 'report_type2'], 'required', 'on' => 'StockSummary'],
            [['p_to_date'], 'validateToDate'],
            [['p_project_code', 'p_company_code', 'p_party_code', 'p_from_date', 'p_to_date'], 'required', 'on' => ['PrintService', 'PrintInstallation', 'PrintPreventiveCalibration']],
        ];
    }

    public function attributeLabels() {
        return [
            'p_from_date' => \Yii::t('app', 'From Date'),
            'p_to_date' => \Yii::t('app', 'To Date'),
            'p_project_code' => \Yii::t('app', 'Project'),
            'p_company_code' => \Yii::t('app', 'Company'),
            'p_party_code' => \Yii::t('app', 'Party'),
            'report_type' => \Yii::t('app', 'Report Type'),
            'report_type2' => \Yii::t('app', 'Report Type2'),
        ];
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->p_from_date) && !empty($this->p_to_date)) {
            $fDate = date('Y-m-d', strtotime($this->p_from_date));
            $tDate = date('Y-m-d', strtotime($this->p_to_date));
            if ($tDate < $fDate) {
                $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
                return false;
            } else {
                $fDate = date_create($fDate);
                $tDate = date_create($tDate);
                $diff = date_diff($fDate, $tDate);
                $DayCount = $diff->format("%a");
                $DayCount = $DayCount + 1;
                if ($DayCount > $this->check_days) {
                    $this->addError($attribute, Yii::t('app/validation', 'Day Difference can not be greater than ' . $this->check_days . ' Days.'));
                    return false;
                }
            }
        }
    }

}
