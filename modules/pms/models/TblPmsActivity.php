<?php

namespace app\modules\pms\models;

use Yii;

/**
 * This is the model class for table "tbl_pms_activity".
 *
 * @property int $pms_activity_code
 * @property string $pms_detail_code
 * @property string $pms_master_code
 * @property string $pms_question
 * @property string $pms_remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 * @property string $user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblPmsActivity extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_pms_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['pms_detail_code', 'pms_master_code', 'pms_question', 'pms_remarks', 'narration', 'lat_long', 'device_id', 'user_code', 'created_by', 'updated_by'], 'string'],
                [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'pms_activity_code' => Yii::t('app', 'Pms Activity Code'),
            'pms_detail_code' => Yii::t('app', 'Pms Detail Code'),
            'pms_master_code' => Yii::t('app', 'Pms Master Code'),
            'pms_question' => Yii::t('app', 'Question'),
            'pms_remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
