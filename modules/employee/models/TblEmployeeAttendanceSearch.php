<?php

namespace app\modules\employee\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\TblEmployeeAttendance;

/**
 * TblEmployeeAttendanceSearch represents the model behind the search form of `app\modules\employee\models\TblEmployeeAttendance`.
 */
class TblEmployeeAttendanceSearch extends TblEmployeeAttendance {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_attendance_code', 'date', 'in_time', 'out_time', 'employee_code', 'in_lat_long', 'out_lat_long', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
            [['day_count'], 'safe'],
            [['f_to_date'], 'validateToDate'],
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
        $query = TblEmployeeAttendance::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
//        Yii::$app->general->filterByDate($query, $this, 'date');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

//        if(empty($this->from_date)){
//            $this->from_date = date('Y-m-d');
//        }
//        
//        if(empty($this->to_date)){
//            $this->to_date = date('Y-m-d');
//        }
//        if (!empty($this->from_date) && !empty($this->to_date)) {
//            $query->andFilterWhere(['between', 'CAST(date AS DATE)', date('Y-m-d', strtotime($this->from_date)), date('Y-m-d', strtotime($this->to_date))]);
//        }
        // grid filtering conditions
        $query->andFilterWhere([
            'date' => $this->date
        ]);
//
//        $query->andFilterWhere(['like', 'employee_attendance_code', $this->employee_attendance_code])
//                ->andFilterWhere(['like', 'employee_code', $this->employee_code])
//                ->andFilterWhere(['like', 'in_lat_long', $this->in_lat_long])
//                ->andFilterWhere(['like', 'out_lat_long', $this->out_lat_long])
//                ->andFilterWhere(['like', 'created_by', $this->created_by])
//                ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }

    public function employeeattendancesearch($params) {
        $query = TblEmployeeAttendance::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['userCode.employeeCode']);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_employee_master.employee_code' => $this->employee_code,
        ]);

        return $dataProvider;
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->f_from_date) && !empty($this->f_to_date) && (date('Y-m-d', strtotime($this->f_to_date)) < date('Y-m-d', strtotime($this->f_from_date)))) {
            $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
            return false;
        }
    }

}
