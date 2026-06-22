<?php

namespace app\modules\trip\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\trip\models\TblTripTransactionDetail;

/**
 * TblTripTransactionDetailSearch represents the model behind the search form of `app\modules\trip\models\TblTripTransactionDetail`.
 */
class TblTripTransactionDetailSearch extends TblTripTransactionDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_transaction_detail_code', 'trip_transaction_code', 'trip_detail_code', 'trip_code', 'mom', 'action_taken', 'action_taken_by', 'mom_status', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'responsibility'], 'safe'],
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
        $query = TblTripTransactionDetail::find();
        $query->andWhere(['trip_transaction_code' => $this->trip_transaction_code]);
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
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'trip_transaction_detail_code', $this->trip_transaction_detail_code])
                ->andFilterWhere(['like', 'trip_detail_code', $this->trip_detail_code])
                ->andFilterWhere(['like', 'trip_code', $this->trip_code])
                ->andFilterWhere(['like', 'mom', $this->mom])
                ->andFilterWhere(['like', 'action_taken', $this->action_taken])
                ->andFilterWhere(['like', 'action_taken_by', $this->action_taken_by])
                ->andFilterWhere(['like', 'mom_status', $this->mom_status])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'created_by', $this->created_by])
                ->andFilterWhere(['like', 'updated_by', $this->updated_by])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long])
                ->andFilterWhere(['like', 'responsibility', $this->responsibility]);

        return $dataProvider;
    }

}
