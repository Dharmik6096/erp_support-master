<?php

namespace app\modules\pms\models;

use Yii;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_pms_detail".
 *
 * @property string $pms_detail_code
 * @property string $pms_master_code
 * @property string $machine_code
 * @property string $machine_name
 * @property string $machine_sr_no
 * @property string $remarks
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $lat_long
 * @property string $device_id
 * @property string $pms_status
 * @property string $user_code
 * @property string $status_datetime
 * @property string $pms_resolved_type
 * @property int $physical_damage
 * @property int $is_approved
 * @property string $old_user_code
 * @property string $email
 * @property int $received
 * @property string $amount
 * @property string $old_pass
 * @property string $new_pass
 * @property string $item_name
 * @property string $erp_item_code
 * @property string $pms_sub_type
 * @property string $pms_type
 * @property int $spare_require
 */
class TblPmsDetail extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_pms_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['pms_detail_code'], 'required'],
                [['pms_detail_code', 'pms_master_code', 'machine_code', 'machine_name', 'machine_sr_no', 'remarks', 'created_by', 'updated_by', 'lat_long', 'device_id', 'pms_status', 'user_code', 'pms_resolved_type', 'old_user_code', 'email', 'old_pass', 'new_pass', 'item_name', 'erp_item_code', 'pms_sub_type', 'pms_type'], 'string'],
                [['created_at', 'updated_at', 'status_datetime'], 'safe'],
                [['physical_damage', 'is_approved', 'received', 'spare_require'], 'integer'],
                [['amount'], 'number'],
                [['pms_detail_code'], 'unique'],
                [['machine_name'], 'required', 'on' => ['portalupdate']],
                [['machine_sr_no'], 'required', 'when' => function ($model) {
                    return ($model->machine_name != 'Other' && $model->machine_name != 'Solar Controller');
                }, 'on' => ['portalupdate']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'pms_detail_code' => Yii::t('app', 'Code'),
            'pms_master_code' => Yii::t('app', 'Pms Master Code'),
            'machine_code' => Yii::t('app', 'Machine Code'),
            'machine_name' => Yii::t('app', 'Machine Name'),
            'machine_sr_no' => Yii::t('app', 'Sr. No.'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'lat_long' => Yii::t('app', 'Lat Long'),
            'device_id' => Yii::t('app', 'Device ID'),
            'pms_status' => Yii::t('app', 'Pms Status'),
            'user_code' => Yii::t('app', 'User Code'),
            'status_datetime' => Yii::t('app', 'Status Datetime'),
            'pms_resolved_type' => Yii::t('app', 'Pms Resolved Type'),
            'physical_damage' => Yii::t('app', 'Physical Damage'),
            'is_approved' => Yii::t('app', 'Is Approved'),
            'old_user_code' => Yii::t('app', 'Old User Code'),
            'email' => Yii::t('app', 'Email'),
            'received' => Yii::t('app', 'Received'),
            'amount' => Yii::t('app', 'Amount'),
            'old_pass' => Yii::t('app', 'Old Pass'),
            'new_pass' => Yii::t('app', 'New Pass'),
            'item_name' => Yii::t('app', 'Item Name'),
            'erp_item_code' => Yii::t('app', 'Erp Item Code'),
            'pms_sub_type' => Yii::t('app', 'Pms Sub Type'),
            'pms_type' => Yii::t('app', 'Pms Type'),
            'spare_require' => Yii::t('app', 'Spare Require'),
        ];
    }

    public function getOldUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'old_user_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'user_code']);
    }

}
