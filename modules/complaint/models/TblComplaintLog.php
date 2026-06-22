<?php

namespace app\modules\complaint\models;

use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblOrganisationMaster;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_complaint".
 *
 * @property string $contact_no
 * @property string $village_name
 * @property string $product_code
 * @property string $sr_no
 * @property string $problem_type
 * @property string $customer_remark
 * @property string $branch_code
 * @property string $status
 * @property string $remark
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $ticket_no
 */
class TblComplaintLog extends \app\models\ChildModel {

    public $complaint_type,$captcha,$verifycode;
    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_complaint_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['contact_no','village_name','product_code','ticket_no'], 'required'],
            [['verifycode'],'required', 'on' =>'create'],
            [['contact_no','village_name','product_code','sr_no','problem_type','customer_remark','branch_code','status','remark','created_by', 'updated_by','ticket_no'], 'string'],
            [['contact_no','village_name','product_code','sr_no','problem_type','customer_remark','branch_code','status','remark','created_at' ,'created_by', 'updated_by','captcha','verifycode','ticket_no'], 'safe'],
            [['contact_no'], function ($attribute, $params) {
                Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
            }, 'skipOnEmpty' => false, 'on' => 'create'],
            // ['captcha', 'required'],
            ['verifycode', 'captcha','captchaAction' => '/complaint/tbl-complaint-log/captcha', 'on'=>'create'],
            [['ticket_no'],'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'contact_no' => Yii::t('app', 'Mobile No.'),
            'village_name' => Yii::t('app', 'Village Name'),
            'product_code' => Yii::t('app', 'Machine'),
            'sr_no' => Yii::t('app', 'Sr. No.'),
            'problem_type' => Yii::t('app', 'Complaint Sub Type'),
            'customer_remark' => Yii::t('app', 'Customer Remark'),
            'branch_code' => Yii::t('app', 'Branch'),
            'status' => Yii::t('app', 'Status'),
            'remark' => Yii::t('app', 'Remark'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'verifycode' => Yii::t('app', 'Captcha'),
            'ticket_no' => Yii::t('app', 'Ticket No.'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'branch_code']);
    }
   
    public function getComplaintSubType() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'problem_type']);
    }

    public function getOrganizations($parent_code) {
        $select = ['org_master_code', 'organisation_name'];
        $query=TblOrganisationMaster::find()->select($select)->where(['parent_code_1' => $parent_code])->orderby('organisation_name ASC');
        $data=$query->asArray()->all();
        // var_dump ($data);
        // die();
        $machines = ArrayHelper::map($data, 'org_master_code', function ($data) {
            return $data['organisation_name'];
        });
        
        asort($machines, SORT_NATURAL | SORT_FLAG_CASE);
        return $machines;
    }
}
