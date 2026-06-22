<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_family_detail".
 *
 * @property string $family_detail_code
 * @property string $employee_code
 * @property string $member_first_name
 * @property string $member_middle_name
 * @property string $member_last_name
 * @property string $relationship_code
 * @property string $birth_date
 * @property string $occupation
 * @property int $is_dependent
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeFamilyDetail extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_family_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['family_detail_code'], 'required'],
            [['family_detail_code', 'employee_code', 'member_first_name', 'member_middle_name', 'member_last_name', 'relationship_code', 'occupation', 'created_by', 'updated_by'], 'string'],
            [['birth_date', 'created_at', 'updated_at'], 'safe'],
            [['is_dependent'], 'integer'],
            [['family_detail_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'family_detail_code' => Yii::t('app', 'Family Detail Code'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'member_first_name' => Yii::t('app', 'Member First Name'),
            'member_middle_name' => Yii::t('app', 'Member Middle Name'),
            'member_last_name' => Yii::t('app', 'Member Last Name'),
            'relationship_code' => Yii::t('app', 'Relationship Code'),
            'birth_date' => Yii::t('app', 'Birth Date'),
            'occupation' => Yii::t('app', 'Occupation'),
            'is_dependent' => Yii::t('app', 'Is Dependent'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
