<?php

namespace app\modules\installation\models;

use Yii;

/**
 * This is the model class for table "tbl_installation_misc_history".
 *
 * @property int $id
 * @property string $inst_misc_code
 * @property string $installation_code
 * @property string $master_code
 * @property string $misc_detail
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $lat_long
 * @property string $device_id
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 */
class TblInstallationMiscHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_installation_misc_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['inst_misc_code', 'installation_code', 'master_code', 'misc_detail', 'created_by', 'updated_by', 'remarks', 'lat_long', 'device_id', 'operation_type', 'history_created_by'], 'safe'],
            [['created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'inst_misc_code' => Yii::t('app', 'Inst Misc Code'),
            'installation_code' => Yii::t('app', 'Installation Code'),
            'master_code' => Yii::t('app', 'Master Code'),
            'misc_detail' => Yii::t('app', 'Misc Detail'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
