<?php

namespace app\modules\inventory\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_branch_sale".
 *
 * @property int $branch_sale_code
 * @property string $sale_date
 * @property string $location_detail
 * @property string $challan_no
 * @property string $invoice_no
 * @property string $from_org_master_code
 * @property string $to_org_master_code
 * @property string $from_user_code
 * @property string $to_user_code
 * @property string $payment_mode
 * @property string $total_qty
 * @property string $total_amount
 * @property string $payment_status
 * @property string $material_type
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblBranchSale extends \app\models\ChildModel {

    public $user_filter;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_branch_sale';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['sale_date', 'location_detail', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'payment_mode', 'material_type'], 'required'],
                [['branch_sale_code'], 'integer'],
                [['invoice_no'], 'unique'],
                [['sale_date', 'invoice_no', 'challan_no', 'total_qty', 'total_amount', 'payment_status', 'created_at', 'updated_at', 'to_user_code', 'material_type', 'remarks'], 'safe'],
                [['location_detail', 'invoice_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'created_by', 'updated_by'], 'string'],
                [['branch_sale_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'branch_sale_code' => Yii::t('app', 'Branch Sale Code'),
            'sale_date' => Yii::t('app', 'Sale Date'),
            'location_detail' => Yii::t('app', 'Location Detail'),
            'invoice_no' => Yii::t('app', 'Invoice No'),
            'from_org_master_code' => Yii::t('app', 'From Organisation'),
            'payment_mode' => Yii::t('app', 'Payment Mode'),
            'remarks' => Yii::t('app', 'Remarks'),
            'to_org_master_code' => Yii::t('app', 'To Organisation'),
            'from_user_code' => Yii::t('app', 'From User'),
            'to_user_code' => Yii::t('app', 'To User'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblBranchSaleQuery the active query used by this AR class.
     */
    // public static function find() {
    //     return new TblBranchSaleQuery(get_called_class());
    // }

    public function getFromOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'from_org_master_code']);
    }

    public function getToOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'to_org_master_code']);
    }

    public function getFromUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'from_user_code']);
    }

    public function getToUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'to_user_code']);
    }

    public function getTotalRecords() {
        return $this->find()->count();
    }

}
