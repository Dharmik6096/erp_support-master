<?php

namespace app\modules\inventory\models;

use app\modules\general\models\TblGeneralMaster;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\usermanagement\models\User;
use Yii;

/**
 * This is the model class for table "tbl_material_stock_opening_transaction".
 *
 * @property int $stock_opening_transaction_code
 * @property string $stock_opening_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $type
 * @property string $grep_no
 * @property string $password
 * @property string $opening_date
 * @property string $transaction_date
 * @property string $org_master_code
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $status
 * @property string $stock_remarks
 * @property string $status_datetime
 */
class TblMaterialStockOpeningTransaction extends \app\models\ChildModel
{
    public $is_serial_no,$item_code;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_material_stock_opening_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stock_opening_code', 'product_code', 'sr_no', 'grep_no', 'password', 'org_master_code', 'user_code', 'created_by', 'updated_by'], 'safe'],
            [['qty', 'type'], 'integer'],
            [['product_code','qty'], 'required'],
            [['opening_date', 'transaction_date', 'created_at', 'updated_at','stock_remarks','status','status_datetime'], 'safe'],
            [['status'], 'default', 'value' => '0', 'except' => ['schedular']],
            // [['item_code'], 'validateProduct', 'skipOnError' => false, 'on' => ['create_disp', 'import_disp']],
            [['sr_no'], 'unique', 'targetAttribute' => ['sr_no','product_code','opening_date'], 'message' => 'Product with this serial no. is already taken please change the serial no.'],
            [['grep_no'], 'unique', 'targetAttribute' => ['grep_no','product_code','opening_date'], 'message' => 'Product with this GREP no. is already taken please change the GREP no.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'stock_opening_transaction_code' => 'Stock Opening Transaction Code',
            'stock_opening_code' => 'Stock Opening Code',
            'product_code' => 'Product Code',
            'sr_no' => 'Sr No',
            'qty' => 'Qty',
            'type' => 'Type',
            'grep_no' => 'Grep No',
            'password' => 'Password',
            'opening_date' => 'Opening Date',
            'transaction_date' => 'Transaction Date',
            'org_master_code' => 'Org Master Code',
            'user_code' => 'User Code',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'org_master_code']);
    }

    public function getuserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }
    
    public function getMaterial($status,$limit = 10) {
        return $this->find()->where(['status' => $status])->limit($limit)->orderBy('created_at ASC')->all();
    }

    public function updateFileStatus($value) {
        $this->scenario = 'schedular';
        return $this->updateAll(['status' => 1, 'status_datetime' => date('Y-m-d H:i:s'), 'stock_remarks' => 'Stock in process'], ['stock_opening_transaction_code' => $value]);
    }

    public function getErpItemCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['item_code' => 'product_code'])->andWhere(['is_active' => 1]);
    }

    public function validateProduct($item_code) {
        $this->product_code = $item_code;
        $data = $this->erpItemCode;
        if (!empty($data)) {
            $this->product_code = $data->master_code;
        }
        return $this->product_code;
    }

    // public function getMasterCode() {
    //     return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'item_code']);
    // }
}
