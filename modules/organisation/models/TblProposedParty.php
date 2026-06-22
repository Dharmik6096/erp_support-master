<?php

namespace app\modules\organisation\models;

use Yii;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_proposed_party".
 *
 * @property string $proposed_party_code
 * @property string $organisation_name
 * @property string $email
 * @property string $mobile_no
 * @property string $contact_person
 * @property string $nearest_branch
 * @property string $region_code
 * @property string $location_code
 * @property int $is_active
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblProposedParty extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_proposed_party';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['proposed_party_code', 'organisation_name', 'contact_person', 'nearest_branch', 'region_code'], 'required'],
                [['proposed_party_code', 'organisation_name', 'email', 'mobile_no', 'contact_person', 'nearest_branch', 'region_code', 'location_code', 'created_by', 'updated_by'], 'string'],
                [['is_active'], 'integer'],
                [['created_at', 'updated_at'], 'safe'],
                [['proposed_party_code'], 'unique'],
                [['is_active'], 'default', 'value' => 1],
                [['mobile_no'], 'string', 'min' => 10, 'max' => 12],
                [['mobile_no'], 'number'],
//            [['mobile_no'], function ($attribute, $params) {
//            Yii::$app->general->vaildateMobileNumbers($this, $attribute, $params);
//        }, 'skipOnEmpty' => false],
//            [['contact_person'], function ($attribute, $params) {
//                    Yii::$app->general->validateName($this, $attribute, $params);
//                }, 'skipOnEmpty' => false],
//                [['organisation_name'], function ($attribute, $params) {
//                    Yii::$app->general->validateName($this, $attribute, $params);
//                }, 'skipOnEmpty' => false],
                [['email'], 'email'],
                [['organisation_name'], 'validateOrgName'],
                [['mobile_no', 'email'], 'validateMobileEmail', 'skipOnEmpty' => false]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'proposed_party_code' => Yii::t('app', 'Proposed Party Code'),
            'organisation_name' => Yii::t('app', 'Organization Name'),
            'email' => Yii::t('app', 'Email'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'contact_person' => Yii::t('app', 'Contact Person'),
            'nearest_branch' => Yii::t('app', 'Nearest Branch'),
            'region_code' => Yii::t('app', 'Region Code'),
            'location_code' => Yii::t('app', 'Location Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getCode() {
        $data = $this->find()->select(["max(convert(int,substring(proposed_party_code,2,6))) as proposed_party_code"])->one();
        $code = !empty($data->proposed_party_code) ? $data->proposed_party_code : 0;
        $code = (int) $code + 1;
        $code = 'P' . $code;
        return $code;
    }

    public function validateOrgName($attribute, $params) {
        $count = $this->find()->where(['organisation_name' => $this->organisation_name])->count();
        if ($count == 0) {
            $model = new TblOrganisationMaster();
            $count = $model->find()
                    ->joinWith(['orgMasterType'])
                    ->where(['tbl_organisation_master.organisation_name' => $this->organisation_name])
                    ->andWhere(['tbl_general_master.field_value' => 'PARTY', 'tbl_general_master.master_type' => 'ORGANIZATION_TYPE'])
                    ->count();
        }
        if ($count > 0) {
            $this->addError($attribute, Yii::t('app/validation', 'Organisation Name has already been taken.'));
        }
    }

    public function validateMobileEmail($attribute, $params) {
        if (empty($this->mobile_no) && empty($this->email)) {
            $this->addError($attribute, Yii::t('app/validation', 'Mobile No or Email cannot be blank.'));
        }
    }

}
