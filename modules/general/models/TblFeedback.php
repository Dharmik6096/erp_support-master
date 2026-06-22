<?php

namespace app\modules\general\models;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use Yii;

/**
 * This is the model class for table "tbl_feedback".
 *
 * @property string $feedback_code
 * @property string $refference_type
 * @property string $refference_code
 * @property string $master_code
 * @property string $feedback_detail
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $device_id
 */
class TblFeedback extends  \app\models\ChildModel
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_feedback';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['feedback_code'], 'required'],
            [['feedback_code', 'refference_type', 'refference_code', 'master_code', 'feedback_detail', 'user_code', 'created_by', 'updated_by', 'lat_long', 'device_id'], 'string'],
            [['created_at', 'updated_at','review'], 'safe'],
            [['feedback_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'feedback_code' => Yii::t('app', 'Code'),
            'refference_type' => Yii::t('app', 'Refference Type'),
            'refference_code' => Yii::t('app', 'Refference Code'),
            'master_code' => Yii::t('app', 'Question'),
            'feedback_detail' => Yii::t('app', 'Answer'),
            'user_code' => Yii::t('app', 'Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblFeedbackQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TblFeedbackQuery(get_called_class());
    }
    
      public function getMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'master_code']);
    }
    
     public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }
}
