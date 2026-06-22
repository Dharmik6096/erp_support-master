<?php

namespace app\modules\employee\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\TblEmployeeLeaveDetail;
use app\modules\employee\models\TblEmployeeMaster;

/**
 * TblEmployeeLeaveDetailSearch represents the model behind the search form of `app\modules\employee\models\TblEmployeeLeaveDetail`.
 */
class TblEmployeeLeaveDetailSearch extends TblEmployeeLeaveDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['leave_detail_code', 'leave_date', 'leave_type', 'day_type', 'employee_code', 'approved_by', 'leave_reason', 'leave_status', 'reject_reason', 'created_at', 'created_by', 'updated_at', 'updated_by', 'leave_from', 'leave_to', 'org_master_code', 'user_code'], 'safe'],
                [['day_count'], 'number'],
                [['salary_done'], 'integer'],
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
        $query = TblEmployeeLeaveDetail::find();
        $query->joinWith(['leaveStatus', 'leaveType as type']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'leave_date');
        //  Yii::$app->general->filterByOrg($query, $this, 'EMPLOYEE', 'employee_cod');
        $query->joinWith(['userCode.employeeCode.branchCode']);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->where(['tbl_employee_master.org_master_code' => Yii::$app->general->getUserParentChildOrg()]);
        // grid filtering conditions
        $query->andFilterWhere([
            'leave_detail_code' => $this->leave_detail_code,
            'tbl_employee_master.org_master_code' => $this->org_master_code,
            'user.user_code' => $this->user_code,
        ]);

        return $dataProvider;
    }

    public function employeeleavesearch($params) {
        $query = TblEmployeeLeaveDetail::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'employee_code' => $this->employee_code,
        ]);
        return $dataProvider;
    }

}
