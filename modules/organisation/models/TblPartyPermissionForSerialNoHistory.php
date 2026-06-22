<?php

namespace app\modules\organisation\models;

use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "tbl_party_permission_for_serial_no_history".
 *
 * @property string $party_permission_code
 * @property string $party_code
 * @property string $is_allow_without_sr_no
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 * @property string $history_created_by
 * @property string $history_created_at
 */
class TblPartyPermissionForSerialNoHistory extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_party_permission_for_serial_no_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['party_permission_code','party_code','is_allow_without_sr_no','created_by','updated_by','created_at', 'updated_at','history_created_at','history_created_by'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'party_permission_code' => Yii::t('app', 'Party Permission Code'),
            'party_code' => Yii::t('app', 'Party Code'),
            'is_allow_without_sr_no' => Yii::t('app', 'Allow Without Sr. No.'),
        ];
    }

}
