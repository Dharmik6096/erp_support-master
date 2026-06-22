<?php

namespace app\modules\expense\models;

use Yii;
use app\modules\travel\models\TblTravel;

/**
 * This is the model class for table "tbl_expense_for".
 *
 * @property string $expense_for_code
 * @property string $expense_master_code
 * @property string $refference_type
 * @property string $refference_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 */
class TblExpenseFor extends \app\models\ChildModel {

    public $user_code;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_expense_for';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_for_code'], 'required'],
            [['expense_for_code', 'expense_master_code', 'refference_type', 'refference_code', 'created_by', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id'], 'string'],
            [['created_at', 'updated_at', 'travelled_km'], 'safe'],
            [['expense_for_code'], 'unique'],
            [['refference_type'], 'CalculateDistance'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'expense_for_code' => Yii::t('app', 'Code'),
            'expense_master_code' => Yii::t('app', 'Expense Master Code'),
            'refference_type' => Yii::t('app', 'Refference Type'),
            'refference_code' => Yii::t('app', 'Refference Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
        ];
    }

    public function getExpenseMaster() {
        return $this->hasOne(TblExpenseMaster::className(), ['expense_master_code' => 'expense_master_code']);
    }

    public function getTravelDetail() {
        return $this->hasOne(TblTravel::className(), ['job_type' => 'refference_type', 'job_id' => 'refference_code'])->filterWhere(['user_code' => $this->user_code]);
    }

    public function CalculateDistance() {
        $this->user_code = !empty($this->expenseMaster) ? $this->expenseMaster->user_code : NULL;
        if (!empty($this->travelDetail)) {
            $startLatLng = explode(',', $this->travelDetail->start_lat_long);
            $endLatLng = explode(',', $this->travelDetail->end_lat_long);
            if (isset($startLatLng[1]) && isset($endLatLng[1])) {
                $this->travelled_km = Yii::$app->general->distanceCalculation($startLatLng[0], $startLatLng[1], $endLatLng[0], $endLatLng[1]);
            }
        }
    }

}
