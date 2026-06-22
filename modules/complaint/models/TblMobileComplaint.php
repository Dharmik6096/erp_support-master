<?php

namespace app\modules\complaint\models;

use Yii;

/**
 * This is the model class for table "tbl_mobile_complaint".
 *
 * @property int $mobile_complaint_code
 * @property string $product_code
 * @property string $serial_no
 * @property string $complaint_date
 * @property string $mobile_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMobileComplaint extends \app\models\ChildModel {

    public $lat, $lng;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_mobile_complaint';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['product_code', 'serial_no', 'mobile_no', 'created_by', 'updated_by'], 'string'],
            [['complaint_date', 'created_at', 'updated_at', 'activation_id', 'lat_long', 'lat', 'lng', 'complaint_sub_type', 'physical_damage', 'remarks'], 'safe'],
            [['product_code'], 'setLatLong'],
            [['product_code'], 'setDate'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'mobile_complaint_code' => Yii::t('app', 'Mobile Complaint Code'),
            'product_code' => Yii::t('app', 'Product Code'),
            'serial_no' => Yii::t('app', 'Serial No'),
            'complaint_date' => Yii::t('app', 'Complaint Date'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMobileComplaintQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMobileComplaintQuery(get_called_class());
    }

    public function setLatLong($attribute, $params) {
        if (!empty($this->lat) && !empty($this->lng)) {
            $this->lat_long = $this->lat . ',' . $this->lng;
        }
    }

    public function setDate($attribute, $params) {
        $this->complaint_date = !empty($this->complaint_date) ? $this->complaint_date : date('Y-m-d H:i:s');
    }

}
