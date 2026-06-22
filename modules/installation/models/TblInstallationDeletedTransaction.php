<?php

namespace app\modules\installation\models;

use Yii;

/**
 * This is the model class for table "tbl_installation_deleted_transaction".
 *
 * @property string $installation_code
 * @property string $inst_detail_code
 * @property string $project_code
 * @property string $org_master_code
 * @property string $vlcc_detail
 * @property string $installation_datetime
 * @property string $contact_person
 * @property string $mobile_no
 * @property string $user_code
 * @property string $product_code
 * @property string $sr_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_at
 * @property string $history_created_by
 */
class TblInstallationDeletedTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_installation_deleted_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['installation_code', 'inst_detail_code', 'project_code', 'org_master_code', 'vlcc_detail', 'contact_person', 'mobile_no', 'user_code', 'product_code', 'sr_no', 'created_by', 'updated_by', 'history_created_by'], 'string'],
            [['installation_datetime', 'created_at', 'updated_at', 'history_created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'installation_code' => 'Installation Code',
            'inst_detail_code' => 'Inst Detail Code',
            'project_code' => 'Project Code',
            'org_master_code' => 'Org Master Code',
            'vlcc_detail' => 'Vlcc Detail',
            'installation_datetime' => 'Installation Datetime',
            'contact_person' => 'Contact Person',
            'mobile_no' => 'Mobile No',
            'user_code' => 'User Code',
            'product_code' => 'Product Code',
            'sr_no' => 'Sr No',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'history_created_at' => 'History Created At',
            'history_created_by' => 'History Created By',
        ];
    }
}
