<?php

namespace app\modules\installation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\installation\models\TblInstallation;

/**
 * TblInstallationSearch represents the model behind the search form of `app\modules\installation\models\TblInstallation`.
 */
class TblInstallationSearch extends TblInstallation {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['installation_code', 'project_code', 'org_master_code', 'vlcc_detail', 'installation_datetime', 'contact_person', 'mobile_no', 'state_code', 'district_code', 'remarks', 'location_detail', 'device_id', 'user_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'other1', 'other2', 'approval_status'], 'safe'],
                [['status'], 'integer'],
                [['f_from_date', 'f_to_date'], 'required', 'message' => 'Date is required', 'on' => 'searchDate']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios() {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params) {
        $query = TblInstallation::find();
        $query->joinWith(['projectCode', 'locationCode', 'organisationMasterCode.orgMasterType', 'userCode.employeeCode.branchCode as masterCode', 'approvalStatus as status', 'userUpdate as users', 'userCode.employeeCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (empty($this->f_from_date)) {
            $date = new \DateTime();
            $this->f_from_date = $date->modify("-7 days")->format('d-m-Y');
        }
        if (empty($this->f_to_date)) {
            $this->f_to_date = date('d-m-Y');
        }
        if (!empty($this->approval_status)) {
            $query->andWhere(['tbl_installation.approval_status' => $this->approval_status]);
        }
        Yii::$app->general->filterByDate($query, $this, 'installation_datetime');
        Yii::$app->general->filterByOrg($query, $this);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere(['tbl_installation.user_code' => $this->user_code])
                ->andFilterWhere(['tbl_employee_master.org_master_code' => $this->org_master_code]);
        $query->andFilterWhere(['LIKE', 'installation_code', $this->installation_code]);

        return $dataProvider;
    }

}
