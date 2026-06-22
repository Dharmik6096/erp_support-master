<?php

namespace app\modules\trip\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\trip\models\TblTripDetail;

/**
 * TblTripDetailSearch represents the model behind the search form of `app\modules\trip\models\TblTripDetail`.
 */
class TblTripDetailSearch extends TblTripDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['trip_detail_code', 'trip_code', 'org_master_code', 'from_date', 'to_date', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'purpose', 'priority', 'substitute'], 'safe'],
            [['is_visited'], 'integer'],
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
        $query = TblTripDetail::find();
        $query->andWhere(['trip_code' => $this->trip_code]);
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
            'is_visited' => $this->is_visited,
            'from_date' => $this->from_date,
            'to_date' => $this->to_date,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'trip_detail_code', $this->trip_detail_code])
                ->andFilterWhere(['like', 'org_master_code', $this->org_master_code])
                ->andFilterWhere(['like', 'remarks', $this->remarks])
                ->andFilterWhere(['like', 'meeting_note', $this->meeting_note])
                ->andFilterWhere(['like', 'user_code', $this->user_code])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'created_by', $this->created_by])
                ->andFilterWhere(['like', 'updated_by', $this->updated_by])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long])
                ->andFilterWhere(['like', 'purpose', $this->purpose])
                ->andFilterWhere(['like', 'priority', $this->priority])
                ->andFilterWhere(['like', 'substitute', $this->substitute]);

        $query->orderBy('from_date asc');
        return $dataProvider;
    }

}
