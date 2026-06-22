<?php

namespace app\modules\complaint\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\complaint\models\TblComplaint;

/**
 * TblComplaintSearch represents the model behind the search form of `app\modules\complaint\models\TblComplaint`.
 */
class TblComplaintSearch extends TblComplaint {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_code', 'project_code', 'state_code', 'district_code', 'approval_status', 'plant_code', 'mcc_code', 'vlcc_name', 'complaint_datetime', 'complaint_status', 'complaint_remarks', 'contact_person', 'contact_person_no', 'created_at', 'created_by', 'updated_at', 'updated_by', 'other1', 'other2', 'user_code', 'org_master_code', 'complaint_at', 'update_status'], 'safe'],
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
        $query = TblComplaint::find();
        $query->joinWith(['projectCode', 'locationCode', 'orgMasterCode', 'orgMasterCode.orgMasterType as type', 'complaintAt as compAt', 'approvalStatus as status', 'userCreate as createUser', 'userUpdate as updateUser']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $query->joinWith(['complaintStatus', 'complaintDetails.userCode.employeeCode']);
        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'complaint_datetime');
        Yii::$app->general->filterByOrg($query, $this);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            $query->where('0=1');
            return $dataProvider;
        }
        if (!empty($this->complaint_status)) {
            $query->andWhere(['tbl_complaint_detail.complaint_status' => $this->complaint_status]);
        }
        if (!empty($this->approval_status)) {
            $query->andWhere(['tbl_complaint.approval_status' => $this->approval_status]);
        }
        if (!empty($this->update_status)) {
            $query->andWhere(['tbl_complaint.update_status' => $this->update_status]);
        }
        if (!empty($this->complaint_code)) {
            $query->andWhere(['tbl_complaint.complaint_code' => $this->complaint_code]);
        }

        $query->andFilterWhere(['tbl_complaint_detail.user_code' => $this->user_code])
                ->andFilterWhere(['tbl_employee_master.org_master_code' => $this->org_master_code])
                ->andFilterWhere(['tbl_complaint.complaint_at' => $this->complaint_at]);

        return $dataProvider;
    }

}
