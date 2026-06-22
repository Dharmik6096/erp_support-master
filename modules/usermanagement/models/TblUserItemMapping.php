<?php

namespace app\modules\usermanagement\models;

use app\modules\general\models\TblGeneralMaster;
use app\modules\webservice\erpsupport\v1\V1;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * This is the model class for table "tbl_user_hirarchy_level".
 *
 * @property string $user_item_mapping_code
 * @property string $role_name
 * @property int $mapped_item_code
 * @property string $product_code
 * @property string $product_type
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblUserItemMapping  extends \app\models\ChildModel
{
    public $level_type,$role;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_item_mapping';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['role_name', 'product_code'], 'required'],
            [['user_item_mapping_code','role_name', 'mapped_item_code', 'product_code','product_type','created_at','created_by','updated_at','updated_by'], 'safe'],
            [['product_code'], 'unique', 'targetAttribute' => ['product_code','role_name'],'message' => Yii::t('app/validation', '{attribute} has already been taken.')],
            ['product_code','setData'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'role_name' => Yii::t('app', 'Role Name'),
            'mapped_item_code' => Yii::t('app', 'Item Code'),
            'product_code' => Yii::t('app', 'Product'),
            'product_type' => Yii::t('app', 'Product Type'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getProductCount($id){
        $role_name = $this->find()->select('role_name')->where(['user_item_mapping_code'=> $id])->one();
        return $this->find()->where(['role_name'=>$role_name])->count();
    }

    public function setData($attribute, $params) {
        $generalMaster = new TblGeneralMaster();
        $generalMaster->master_code = $this->product_code;
        $data = $generalMaster->getMasterData();
        $this->mapped_item_code = $data->item_code;
        $this->product_type = $data->master_type;
    }

    public function validateItemMapping($item_code){
        return $this->find()->where(['mapped_item_code'=>$item_code])
                ->andwhere(['in','tbl_user_item_mapping.role_name',Yii::$app->session['__userRoles']])
                ->one();
    }
   
    public function getCountFromRole(){
        return $this->find()->where(['role_name'=>$this->role_name])->count();
    }

    public function masterCallUpdate($role_name,$request_url,$user_code = ''){
        $data = V1::getLabels('general/master-second');
        $sp_name = $data['sp'];
        $param = [];
        $param[] = $role_name;
        $param[] = $request_url;
        $param[] = $user_code;
        // var_dump($param);die;
        return Yii::$app->general->getSpData($sp_name, $param);  
    }
}