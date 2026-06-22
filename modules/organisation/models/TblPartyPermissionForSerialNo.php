<?php

namespace app\modules\organisation\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_party_permission_for_serial_no".
 *
 * @property string $party_permission_code
 * @property string $party_code
 * @property string $is_allow_without_sr_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblPartyPermissionForSerialNo extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_party_permission_for_serial_no';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['party_code','is_allow_without_sr_no'], 'required'],
            [['created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'party_permission_code'], 'safe'],
            [['party_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'party_permission_code' => Yii::t('app', 'Party Permission Code'),
            'party_code' => Yii::t('app', 'Party'),
            'is_allow_without_sr_no' => Yii::t('app', 'Allow Without Sr. No.'),
        ];
    }

    public function getPartyCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'party_code']);
    }

}
