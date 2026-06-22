<?php

namespace app\modules\inventory\models;

use app\modules\complaint\models\TblComplaintDetail;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;
use Yii;

/**
 * This is the model class for table "tbl_branch_stock_report".
 *
 * @property int $branch_stock_report_code
 * @property int $branch_code
 * @property string $cutoff_date
 * @property string $org_master_code
 */
class TblBranchStockReport extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_branch_stock_report';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_code'], 'integer'],
            [['cutoff_date'], 'safe'],
            [['org_master_code'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'branch_stock_report_code' => 'Branch Stock Report Code',
            'branch_code' => 'Branch Code',
            'cutoff_date' => 'Cutoff Date',
            'org_master_code' => 'Org Master Code',
        ];
    }

    public function check_cut_off($complaint_code,$complaint_date){
        $tblCompDetail = new TblComplaintDetail();
        $tblCompDetail->complaint_code = $complaint_code;
        $complaint_details = $tblCompDetail->getComplaintDetailData();
        
        $user_model = new User();
        $user_model->user_code = $complaint_details[0]->user_code;
        $user_details = $user_model->getUserByCode();
        
        $user_model->refference_code = !empty($user_details->refference_code) ? $user_details->refference_code: '' ;
        if(!empty($user_model->refference_code)){
            $branch_code = Yii::$app->general->getforeignkey($user_model->employeeCode, 'org_master_code');
            $data = $this->find()->where(['org_master_code' => $branch_code])->one();
            if(!empty($data)){
                if(strtotime($complaint_date) < strtotime($data->cutoff_date)){
                    return true;
                }
            }
        }
        return false;
    }
}
