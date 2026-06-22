<?php

namespace app\modules\employee\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * This is the model class for table "tbl_user_branch_mapping".
 *
 * @property int $user_branch_mapping_code
 * @property string $user_code
 * @property string $organization_code
 * @property string $organization_type
 * @property string $employee_code
 * @property string $created_at
 * @property string $updated_at
 * @property string $created_by
 * @property string $updated_by
 */
class TblUserBranchMapping extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_user_branch_mapping';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['user_code', 'organization_code', 'organization_type', 'employee_code', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'user_branch_mapping_code' => Yii::t('app', 'User Branch Mapping Code'),
            'user_code' => Yii::t('app', 'User Code'),
            'organization_code' => Yii::t('app', 'Organization Code'),
            'organization_type' => Yii::t('app', 'Organization Type'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function getEmployeeBranchMap($empCode) {
        $data = $this->find()
                ->select(['organization_code'])
                ->where(['employee_code' => $empCode])
                ->all();
        return ArrayHelper::map($data, 'organization_code', 'organization_code');
    }

    public function getExistMappedBranch() {
        return $this->find()
                        ->where(['employee_code' => $this->employee_code, 'organization_code' => $this->organization_code])
                        ->one();
    }

    public function getEmpUserCode() {
        return $this->hasOne(User::className(), ['refference_code' => 'employee_code'])->andWhere(['user.refference_type' => 'tbl_employee_master']);
    }

    public function getBranchCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'organization_code']);
    }

}
