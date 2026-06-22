<?php

namespace app\modules\organisation\models;

use Yii;

/**
 * This is the model class for table "tbl_regions_history".
 *
 * @property int $id
 * @property string $region_code
 * @property string $region_name
 * @property string $state_code
 * @property string $district_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblRegionsHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_regions_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['region_code', 'region_name', 'state_code', 'district_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by', 'org_master_code'], 'safe'],
            [['is_active'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'region_code' => Yii::t('app', 'Region Code'),
            'region_name' => Yii::t('app', 'Region Name'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblRegionsHistoryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblRegionsHistoryQuery(get_called_class());
    }

}
