<?php

namespace app\modules\expense\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expense\models\TblExpenseQuery;

/**
 * TblExpenseQuerySearch represents the model behind the search form of `app\modules\expense\models\TblExpenseQuery`.
 */
class TblExpenseQuerySearch extends TblExpenseQuery {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_query_code', 'expense_master_code', 'status', 'remarks', 'narration', 'lat_long', 'device_id', 'created_at', 'created_by'], 'safe'],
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
        $query = TblExpenseQuery::find();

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
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'expense_query_code', $this->expense_query_code])
                ->andFilterWhere(['like', 'expense_master_code', $this->expense_master_code])
                ->andFilterWhere(['like', 'status', $this->status])
                ->andFilterWhere(['like', 'remarks', $this->remarks])
                ->andFilterWhere(['like', 'narration', $this->narration])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'created_by', $this->created_by]);
        $query->orderBy('created_at desc');
        return $dataProvider;
    }

}
