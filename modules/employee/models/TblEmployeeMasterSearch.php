<?php

namespace app\modules\employee\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\TblEmployeeMaster;

/**
 * TblEmployeeMasterSearch represents the model behind the search form of `app\modules\employee\models\TblEmployeeMaster`.
 */
class TblEmployeeMasterSearch extends TblEmployeeMaster {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['employee_code', 'first_name', 'middle_name', 'last_name', 'department_code', 'designation_code', 'joining_date', 'leaving_date', 'location_code', 'address', 'contact_no_one', 'contact_no_two', 'gender_code', 'religion_code', 'aadhar_card_no', 'bank_account_no', 'birth_date', 'email_id', 'ifsc', 'pan_no', 'blood_group_code', 'bank_code', 'branch_code', 'village_code', 'sub_district_code', 'state_code', 'district_code', 'employee_type_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'full_name', 'org_master_code', 'ref_code_hr', 'user_code', 'is_active'], 'safe'],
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
        $query = TblEmployeeMaster::find();
        $query->joinWith(['branchCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['empUserCode']);
        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'joining_date');
        Yii::$app->general->filterByOrg($query, $this);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_employee_master.employee_code' => $this->employee_code,
            'tbl_employee_master.department_code' => $this->department_code,
            'tbl_employee_master.designation_code' => $this->designation_code,
            'tbl_employee_master.org_master_code' => $this->org_master_code,
            'user.user_code' => $this->user_code,
            'tbl_employee_master.is_active' => $this->is_active
        ]);
        $query->andFilterWhere(['LIKE', "concat(first_name,' ',middle_name,' ',last_name)", $this->full_name]);
        $query->andFilterWhere(['LIKE', 'ref_code_hr', $this->ref_code_hr])
                ->andFilterWhere(['LIKE', 'contact_no_one', $this->contact_no_one]);
        // echo $query->createCommand()->getRawSql();die;
//        $query->orderBy('created_at desc');
        return $dataProvider;
    }

}
