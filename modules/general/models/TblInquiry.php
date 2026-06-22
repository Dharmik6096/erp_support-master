<?php

namespace app\modules\general\models;

use Yii;
use app\modules\general\models\TblGeneralMaster;
/**
 * This is the model class for table "tbl_inquiry".
 *
 * @property int $inquiry_code
 * @property string $activation_id
 * @property string $lat
 * @property string $lng
 * @property string $device_type
 * @property string $quantity
 * @property string $remarks
 * @property string $mobile_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblInquiry extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_inquiry';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['activation_id', 'lat', 'lng', 'remarks', 'mobile_no', 'created_by', 'updated_by'], 'safe'],
            [['quantity'], 'safe'],
            [['created_at', 'updated_at', 'activation_id', 'device_type'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'inquiry_code' => Yii::t('app', 'Code'),
            'activation_id' => Yii::t('app', 'Activation ID'),
            'lat' => Yii::t('app', 'Lat'),
            'lng' => Yii::t('app', 'Lng'),
            'device_type' => Yii::t('app', 'Device Type'),
            'quantity' => Yii::t('app', 'Qty'),
            'remarks' => Yii::t('app', 'Remarks'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblInquiryQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblInquiryQuery(get_called_class());
    }

    public function getMasterCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'device_type']);
    }

}
