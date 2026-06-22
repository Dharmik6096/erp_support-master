<?php

namespace app\modules\expense\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expense\models\TblExpenseMaster;

/**
 * TblExpenseMasterSearch represents the model behind the search form of `app\modules\expense\models\TblExpenseMaster`.
 */
class TblExpenseMasterSearch extends TblExpenseMaster {

    public $branch_code;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_master_code', 'user_code', 'lat_long', 'status', 'from_date', 'to_date', 'expense_datetime', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'remarks', 'narration', 'branch_code'], 'safe'],
            [['user_code'], 'required', 'on' => ['update_expense_search']],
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
        $query = TblExpenseMaster::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'expense_datetime');
        Yii::$app->general->filterByOrg($query, $this, 'USER', 'user_code');
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere(['tbl_expense_master.user_code' => $this->user_code]);
        return $dataProvider;
    }

    public function searchDetails($params) {
        $query = TblExpenseMaster::find();
        $query->andWhere(['tbl_expense_master.user_code' => $this->user_code]);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        $query->joinWith(['userCode', 'userCode.employeeCode']);
        Yii::$app->general->filterByDate($query, $this, 'from_Date', 'to_date');
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere([
            'tbl_expense_master.status' => $this->status,
//            'tbl_employee_master.org_master_code' => $this->branch_code,
        ]);

        return $dataProvider;
    }

}
