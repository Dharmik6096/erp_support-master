<?php

namespace app\modules\expense\models;

use Yii;

/**
 * This is the model class for table "tbl_expense_query".
 *
 * @property string $expense_query_code
 * @property string $expense_master_code
 * @property string $status
 * @property string $remarks
 * @property string $narration
 * @property string $lat_long
 * @property string $device_id
 * @property string $created_at
 * @property string $created_by
 */
class TblExpenseQuery extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_expense_query';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_query_code', 'status'], 'required'],
            [['expense_query_code', 'expense_master_code', 'status', 'remarks', 'narration', 'lat_long', 'device_id', 'created_by'], 'string'],
            [['created_at'], 'safe'],
            [['expense_query_code'], 'unique'],
//            [['remarks'], 'string', 'max' => 100],
//            [['remarks'], function ($attribute, $params) {
//                    Yii::$app->general->validateAlphaNumber($this, $attribute, $params);
//                }, 'skipOnEmpty' => false,],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'expense_query_code' => Yii::t('app', 'Expense Query Code'),
            'expense_master_code' => Yii::t('app', 'Expense Master Code'),
            'status' => Yii::t('app', 'Status'),
            'remarks' => Yii::t('app', 'Remarks'),
            'narration' => Yii::t('app', 'Narration'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
        ];
    }

    public function getExistData() {
        return $this->find()
                        ->where(['expense_master_code' => $this->expense_master_code])
                        ->one();
    }

}
