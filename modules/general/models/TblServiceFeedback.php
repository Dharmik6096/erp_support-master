<?php

namespace app\modules\general\models;

use Yii;
use app\modules\complaint\models\TblComplaint;

/**
 * This is the model class for table "tbl_service_feedback".
 *
 * @property string $service_feedback_code
 * @property string $module_name
 * @property string $module_code
 * @property string $rating
 * @property string $question_code
 * @property string $question
 * @property string $answer
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $remarks
 */
class TblServiceFeedback extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_service_feedback';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['service_feedback_code'], 'required'],
                [['service_feedback_code', 'module_name', 'module_code', 'rating', 'question_code', 'question', 'answer', 'created_by', 'updated_by', 'lat_long', 'device_id', 'remarks'], 'safe'],
                [['created_at', 'updated_at'], 'safe'],
                [['service_feedback_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'service_feedback_code' => Yii::t('app', 'Service Feedback Code'),
            'module_name' => Yii::t('app', 'Module Name'),
            'module_code' => Yii::t('app', 'Module Code'),
            'rating' => Yii::t('app', 'Rating'),
            'question_code' => Yii::t('app', 'Question Code'),
            'question' => Yii::t('app', 'Question'),
            'answer' => Yii::t('app', 'Answer'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'remarks' => Yii::t('app', 'Remarks'),
        ];
    }

    public function getModuleCode() {
        return $this->hasOne(TblComplaint::className(), ['complaint_code' => 'module_code']);
    }

}
