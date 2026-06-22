<?php

namespace app\modules\general\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_general_master".
 *
 * @property string $master_code
 * @property string $master_type
 * @property string $field_value
 * @property string $field_status
 * @property int $is_active
 * @property string $parent_id
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblGeneralMaster extends \app\models\ChildModel {

    public $depend_key;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_general_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['master_type', 'field_value', 'item_code'], 'required'],
                [['parent_id'], 'required', 'message' => Yii::t('app/validation', '{attribute} cannot blank.'), 'when' => function($model) {
                    return $model->master_type == 'machine_type';
                }, 'whenClient' => "function (attribute, value) {  if($('#tblgeneralmaster-master_type').val()=='machine_type'){return true;} }", 'on' => 'machine'],
                [['parent_id'], 'required', 'message' => Yii::t('app/validation', '{attribute} cannot blank.'), 'when' => function($model) {
                    return $model->master_type == 'spare_type';
                }, 'whenClient' => "function (attribute, value) {  if($('#tblgeneralmaster-master_type').val()=='spare_type'){return true;} }", 'on' => 'spare'],
                [['master_type', 'field_value', 'field_status', 'parent_id', 'created_by', 'updated_by'], 'string'],
                [['is_active'], 'integer'],
                [['created_at', 'updated_at', 'is_serial_no', 'depend_key'], 'safe'],
                [['master_code'], 'unique'],
                [['is_active'], 'default', 'value' => 1],
                [['item_code'], 'number', 'min' => 1],
                [['item_code'], 'string', 'min' => 4, 'max' => 4],
                ['field_value', 'unique', 'targetAttribute' => ['field_value', 'master_type'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['machine']],
                ['item_code', 'unique', 'targetAttribute' => ['item_code', 'master_type'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['machine']],
                ['field_value', 'unique', 'targetAttribute' => ['field_value', 'master_type', 'parent_id'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['spare']],
                ['item_code', 'unique', 'targetAttribute' => ['item_code', 'master_type', 'parent_id'], 'message' => Yii::t('app/validation', '{attribute} has already been taken.'), 'on' => ['spare']],
                [['master_type'], 'erpCodeValidate', 'on' => ['machine', 'spare']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'master_code' => Yii::t('app', 'Master Code'),
            'master_type' => Yii::t('app', 'Master Name'),
            'field_value' => Yii::t('app', 'Name'),
            'field_status' => Yii::t('app', 'Field Status'),
            'is_active' => Yii::t('app', 'Is Active'),
            'parent_id' => $this->master_type == 'machine_type' ? Yii::t('app', 'Complaint Type') : ($this->master_type == 'spare_type' ? Yii::t('app', 'Machine') : Yii::t('app', 'Parent Name')),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'item_code' => Yii::t('app', 'ERP Code'),
        ];
    }

    public function getSparesList($machine_type) {
        $data = $this->find()
                ->select(['master_code', 'field_value'])
                ->where(['parent_id' => $machine_type, 'master_type' => 'spare_type'])
                ->all();
        $value = ArrayHelper::map($data, 'master_code', 'field_value');
        return $value;
    }

    public function getMasterCode() {
        return $this->find()
                        ->where(['master_type' => $this->master_type, 'field_value' => $this->field_value])
                        ->one();
    }

    public function getMasterData() {
        return $this->find()
                        ->where(['master_code' => $this->master_code])
                        ->one();
    }

    public function getParentId() {
        return $this->hasOne(self::className(), ['parent_id' => 'parent_id', 'master_code' => 'master_code']);
    }

    public function getMasterTypeRecords() {
        $data = $this->find()
                ->where(['master_type' => $this->master_type, 'is_active' => 1])
                ->all();
        return ArrayHelper::map($data, 'master_code', 'field_value');
    }

    public function getParentMaster() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'parent_id']);
    }

    public function getMachineSpare($master_type, $master_type2 = '', $mapped = true, $selected_code = '') {
        $data = $this->find()
                ->select(['MIN(master_code) as master_code', 'field_value'])
                ->where(['and', ['or', ['tbl_general_master.master_type' => $master_type], ['tbl_general_master.master_type' => $master_type2]], ['is_active' => 1]]);
        if ($mapped) {
            $data->leftJoin('tbl_user_item_mapping', 'tbl_user_item_mapping.mapped_item_code = tbl_general_master.item_code');
            $data->andWhere(['or', ['in', 'tbl_user_item_mapping.role_name', Yii::$app->session['__userRoles']], ['tbl_general_master.master_code' => $selected_code]]);
        }
        $data->groupBy(['tbl_general_master.item_code', 'tbl_general_master.field_value']);
        $data = $data->all();
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'master_code', function($data) {
                        return Yii::t('app', $data->field_value);
                    });

            asort($value, SORT_NATURAL | SORT_FLAG_CASE);
        }
        return $value;
    }

    public function getTypeWiseList($parent_id, $master_type) {
        $data = $this->find()
                ->select(['master_code', 'field_value'])
                ->where(['parent_id' => $parent_id, 'master_type' => $master_type])
                ->all();
        $value = ArrayHelper::map($data, 'master_code', 'field_value');
        return $value;
    }

    public function getMasterTypeData($master_type) {
        $data = $this->find()
                ->where(['master_type' => $master_type, 'is_active' => 1])
                ->all();
        return ArrayHelper::map($data, 'master_code', 'field_value');
    }

    public function erpCodeValidate($attribute, $params) {
        $masterType = $this->master_type == 'machine_type' ? 'spare_type' : 'machine_type';
        $count = $this->find()
                ->where(['master_type' => $masterType, 'item_code' => $this->item_code])
                ->andWhere(['!=', 'master_code', $this->master_code])
                ->andwhere(['!=', 'is_active', 0])
                ->count();
        if ($count > 0) {
            $this->addError('item_code', Yii::t('app/validation', 'ERP Code has already been taken.'));
        }
    }

    public function getParentSpare($parent_id, $mapped = true, $selected_code = '') {
        $data = $this->find()
                ->select(['master_code as master_code', 'field_value'])
                ->where(['parent_id' => $parent_id, 'is_active' => 1]);
        if ($mapped) {
            $data->leftJoin('tbl_user_item_mapping', 'tbl_user_item_mapping.mapped_item_code = tbl_general_master.item_code');
            $data->andWhere(['or', ['in', 'tbl_user_item_mapping.role_name', Yii::$app->session['__userRoles']], ['tbl_general_master.master_code' => $selected_code]]);
        }
        $data->distinct();
        $data = $data->all();
        // echo $data->createCommand()->getRawSql();die;
        $value = [];
        if (!empty($data)) {
            $value = ArrayHelper::map($data, 'master_code', function($data) {
                        return Yii::t('app', $data->field_value);
                    });

            asort($value, SORT_NATURAL | SORT_FLAG_CASE);
        }
        return $value;
    }

    public function getIsSerialNo($master_code) {
        $data = $this->find()
                ->where(['master_code' => $master_code])
                ->one();
        return $data->is_serial_no;
    }

    public function getSimilarProduct($item_code) {
        $data = $this->find()->select(['master_code'])
                ->where(['item_code' => $item_code])
                ->all();
        $product_codes = [];
        foreach ($data as $key => $value) {
            $product_codes[] = ($value->master_code);
        }
        return $product_codes;
    }

    public function getMaster() {
        return $this->hasOne(self::className(), ['master_code' => 'master_code']);
    }

}
