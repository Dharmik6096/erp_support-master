<?php

namespace app\modules\usermanagement\models;

use Yii;

/**
 * This is the model class for table "user_history".
 *
 * @property int $h_id
 * @property string $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string $confirmation_token
 * @property int $status
 * @property int $superadmin
 * @property int $created_at
 * @property int $updated_at
 * @property string $registration_ip
 * @property string $bind_to_ip
 * @property string $email
 * @property int $email_confirmed
 * @property string $name
 * @property int $is_active
 * @property string $mobile_no
 * @property string $user_code
 * @property int $user_type_id
 * @property string $vendor_type
 * @property string $created_by
 * @property string $updated_by
 * @property string $user_identity
 * @property string $department_code
 * @property string $designation_code
 * @property string $refference_type
 * @property string $refference_code
 * @property string $history_created_at
 * @property string $operation_type
 * @property string $history_created_by
 * @property string $inactive_datetime
 */
class UserHistory extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'user_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'username', 'auth_key', 'password_hash', 'confirmation_token', 'registration_ip', 'bind_to_ip', 'email', 'name', 'mobile_no', 'user_code', 'vendor_type', 'created_by', 'updated_by', 'user_identity', 'department_code', 'designation_code', 'refference_type', 'refference_code', 'operation_type', 'history_created_by','inactive_datetime'], 'safe'],
                [['username', 'auth_key', 'password_hash', 'status', 'created_at', 'updated_at', 'email_confirmed'], 'safe'],
                [['status', 'superadmin', 'created_at', 'updated_at', 'email_confirmed', 'is_active', 'user_type_id'], 'safe'],
                [['history_created_at', 'remove_rls'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'h_id' => Yii::t('app', 'H ID'),
            'id' => Yii::t('app', 'ID'),
            'username' => Yii::t('app', 'Username'),
            'auth_key' => Yii::t('app', 'Auth Key'),
            'password_hash' => Yii::t('app', 'Password Hash'),
            'confirmation_token' => Yii::t('app', 'Confirmation Token'),
            'status' => Yii::t('app', 'Status'),
            'superadmin' => Yii::t('app', 'Superadmin'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'registration_ip' => Yii::t('app', 'Registration Ip'),
            'bind_to_ip' => Yii::t('app', 'Bind To Ip'),
            'email' => Yii::t('app', 'Email'),
            'email_confirmed' => Yii::t('app', 'Email Confirmed'),
            'name' => Yii::t('app', 'Name'),
            'is_active' => Yii::t('app', 'Is Active'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'user_code' => Yii::t('app', 'User Code'),
            'user_type_id' => Yii::t('app', 'User Type ID'),
            'vendor_type' => Yii::t('app', 'Vendor Type'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'user_identity' => Yii::t('app', 'User Identity'),
            'department_code' => Yii::t('app', 'Department Code'),
            'designation_code' => Yii::t('app', 'Designation Code'),
            'refference_type' => Yii::t('app', 'Refference Type'),
            'refference_code' => Yii::t('app', 'Refference Code'),
            'history_created_at' => Yii::t('app', 'History Created At'),
            'operation_type' => Yii::t('app', 'Operation Type'),
            'history_created_by' => Yii::t('app', 'History Created By'),
        ];
    }

}
