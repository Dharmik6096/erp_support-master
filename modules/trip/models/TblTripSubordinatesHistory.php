<?php

namespace app\modules\trip\models;

use Yii;

/**
 * This is the model class for table "tbl_trip_subordinates_history".
 *
 * @property int $id
 * @property int $trip_subordinate_code
 * @property string $trip_code
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $operation_type
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblTripSubordinatesHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_trip_subordinates_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['trip_subordinate_code'], 'integer'],
            [['trip_code', 'user_code', 'created_by', 'updated_by', 'operation_type', 'history_created_by'], 'string'],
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
            'trip_subordinate_code' => Yii::t('app', 'Trip Subordinate Code'),
            'trip_code' => Yii::t('app', 'Trip Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }
}
