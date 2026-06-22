<?php

namespace app\modules\webservice\models;

use Yii;

/**
 * This is the model class for table "tbl_app_version".
 *
 * @property int $app_version_id
 * @property string $version_code
 * @property string $version_date
 */
class TblAppVersion extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_app_version';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['version_code'], 'string'],
            [['version_date', 'version_no'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'app_version_id' => Yii::t('app', 'App Version ID'),
            'version_code' => Yii::t('app', 'Version Code'),
            'version_date' => Yii::t('app', 'Version Date'),
        ];
    }

    public function getLatestVersion() {
        return $this->find()
                        ->select(['version_code', 'is_force_update', 'version_no'])
                        ->orderBy('version_date desc')
                        ->one();
    }

}
