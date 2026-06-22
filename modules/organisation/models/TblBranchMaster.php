<?php

namespace app\modules\organisation\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_locations".
 *
 * @property string $branch_code
 * @property string $org_master_code
 * @property string $branch_name
 */
class TblBranchMaster extends \app\models\ChildModel {

    public $location;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_branch_master';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['branch_code', 'org_master_code','branch_name'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'branch_code' => Yii::t('app', 'Branch Code'),
            'org_master_code' => Yii::t('app', 'Org Master Code'),
            'branch_name' => Yii::t('app', 'Branch Name'),
        ];
    }

    public function getOrgMasterCode($branch_code) {
        $tblBranchMasterModel = new TblBranchMaster();
        $query=$tblBranchMasterModel->find()->where(['branch_code' => $branch_code]);
        $data=$query->one();
        return $data['org_master_code'];
    }

}
