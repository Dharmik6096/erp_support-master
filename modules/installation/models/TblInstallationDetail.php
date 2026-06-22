<?php

namespace app\modules\installation\models;

use app\modules\complaint\models\TblComplaint;
use app\modules\complaint\models\TblComplaintDetail;
use app\modules\general\models\TblGeneralMaster;
use Yii;
use app\modules\inventory\models\TblDispatchDetail;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_installation_detail".
 *
 * @property string $inst_detail_code
 * @property string $installation_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $warranty_period
 * @property string $warranty_start_date
 * @property string $warranty_end_date
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblInstallationDetail extends \app\models\ChildModel {

    public $attachment, $is_serial_no;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_installation_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['inst_detail_code'], 'required'],
            [['inst_detail_code', 'installation_code', 'product_code', 'sr_no', 'remarks', 'created_by', 'updated_by'], 'string'],
//            [['warranty_period'], 'number'],
            [['warranty_start_date', 'warranty_end_date', 'created_at', 'updated_at', 'attachment', 'device_id', 'lat_long','warranty_period'], 'safe'],
            [['inst_detail_code'], 'unique'],
            [['inst_detail_code'], 'setDetails'],
            [['product_code'], 'required', 'on' => ['portalupdate']],
            [['sr_no'],'required','on'=>['portalupdate'],'when' => function($model) {
                $gneralModel = new TblGeneralMaster();
                return 1 == $gneralModel->getIsSerialNo($model->product_code);
            }],
            ['sr_no', 'unique', 'targetAttribute' => ['product_code', 'installation_code', 'sr_no'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['portalupdate', 'create_inst']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'inst_detail_code' => Yii::t('app', 'Detail Code'),
            'installation_code' => Yii::t('app', 'Installation Code'),
            'product_code' => Yii::t('app', 'Name'),
            'sr_no' => Yii::t('app', 'Serial No.'),
            'warranty_period' => Yii::t('app', 'Warranty Period'),
            'warranty_start_date' => Yii::t('app', 'Warranty Start Date'),
            'warranty_end_date' => Yii::t('app', 'Warranty End Date'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'attachment' => Yii::t('app', 'Image'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getInstallationCode() {
        return $this->hasOne(TblInstallation::className(), ['installation_code' => 'installation_code']);
    }

    public function getWarrantyTillDate() {
        return $this->hasOne(TblDispatchDetail::className(), ['product_code' => 'product_code', 'sr_no' => 'sr_no']);
    }

    public function setDetails($attribute, $params) {
        $date = Yii::$app->general->getforeignkey($this->installationCode, 'installation_datetime');
        $this->warranty_start_date = (!empty($date) && $date != 'N/A') ? Yii::$app->controls->view_date($date, 'php:Y-m-d') : NULL;
        $this->warranty_period = NULL;
        $this->warranty_end_date = NULL;
    }

    public function getWarrantyTill() {
        $tillDate = Yii::$app->general->getforeignkey($this->warrantyTillDate, 'warranty_till_date');
        return !empty($tillDate) && $tillDate != 'N/A' ? Yii::$app->controls->view_date($tillDate) : 'N/A';
    }

    public function getSerialNo($product_code, $party_code, $project_code) {
        $data = $this->find()
                ->select(['sr_no'])
                ->joinWith(['installationCode'])
                ->where(['tbl_installation.project_code' => $project_code, 'tbl_installation.org_master_code' => $party_code, 'tbl_installation_detail.product_code' => $product_code])
                ->andWhere(['!=', 'tbl_installation_detail.sr_no', ''])
                ->andWhere(['IS NOT', 'tbl_installation_detail.sr_no', NULL])
                ->distinct()
                ->orderBy('sr_no')
                ->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'sr_no', function($data) {
                        return $data->sr_no;
                    });
        }
        return $value;
    }
    public function getInstallationSrno($product_code) {
        $data = TblInstallationDetail::find()
                ->joinWith(['installationCode'])
                ->where(['product_code' => $product_code])
                ->andWhere(['!=', 'tbl_installation_detail.sr_no', ''])
                ->andWhere(['IS NOT', 'tbl_installation_detail.sr_no', NULL])
                ->andWhere(['!=', 'tbl_installation.approval_status', Yii::$app->general->getGeneralMasterCode('trip_status', 'Rejected')]);
        // echo $data->createCommand()->getRawSql();die;
        $data=$data->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'sr_no', function($data) {
                        return $data->sr_no;
                    });
        }
        return $value;
    }

    public function getInstallationWarranty($productCode, $sr_no, $Fromdate) {
        $model = new TblDispatchDetail();
        $data = $model->getDispatchDataWithFlag($productCode, $sr_no,$Fromdate);
        $DayCount = 0;
        if (!empty($data)) {
            if (!empty($data->warranty_till_date && !empty($Fromdate))) {
                $tillDate = date_create(date('Y-m-d', strtotime($data->warranty_till_date)));
                $Date = date_create(date('Y-m-d', strtotime($Fromdate)));
                $diff = date_diff($tillDate, $Date);
                $DayCount = $diff->format("%a");
                $date = $Date->format('Y-m-d');
                $tillDate = $tillDate->format('Y-m-d');
                if($date > $tillDate){
                    $DayCount = 0;    
                }
            }
        }
        if(!empty($data)){
            $result['days'] = $DayCount.' Days';
            $result['warranty_till_date'] = $data->warranty_till_date;
        }else{
            $result = '';
        }
        return $result;
    }

    public function getinstalledSpare($product_code,$inst_detail_code){
        return $this->find()->select(['sr_no'])->where(['inst_detail_code' => $inst_detail_code, 'product_code' => $product_code])->one();
    }

    public function getComplaintPendingSerialNo($product_code) {
        $status_code[]= Yii::$app->general->getGeneralMasterCode('complaint_status', 'Processing');
        $status_code[]= Yii::$app->general->getGeneralMasterCode('complaint_status', 'Created');
        $data = TblComplaintDetail::find()->select(['machine_sr_no'])
        ->where(['machine_code' => $product_code])
        ->where(['in', 'complaint_status', $status_code])->all();
        // echo $data->createCommand()->getRawSql();die;
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'machine_sr_no', function($data) {
                return $data->machine_sr_no;
            });
        }
        return $value;
    }
}
