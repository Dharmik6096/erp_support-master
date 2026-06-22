<?php

namespace app\modules\trip\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\trip\models\TblTripTransaction;

/**
 * TblTripTransactionSearch represents the model behind the search form of `app\modules\trip\models\TblTripTransaction`.
 */
class TblTripTransactionSearch extends TblTripTransaction {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'mobile_no', 'email', 'designation_code', 'purpose', 'remarks', 'meeting_note', 'user_code', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long'], 'safe'],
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
        $query = TblTripTransaction::find();
        $query->andWhere(['trip_detail_code' => $this->trip_detail_code]);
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

        $query->andFilterWhere(['like', 'trip_transaction_code', $this->trip_transaction_code])
                ->andFilterWhere(['like', 'trip_detail_code', $this->trip_detail_code])
                ->andFilterWhere(['like', 'trip_code', $this->trip_code])
                ->andFilterWhere(['like', 'contact_person', $this->contact_person])
                ->andFilterWhere(['like', 'mobile_no', $this->mobile_no])
                ->andFilterWhere(['like', 'email', $this->email])
                ->andFilterWhere(['like', 'designation_code', $this->designation_code])
                ->andFilterWhere(['like', 'purpose', $this->purpose])
                ->andFilterWhere(['like', 'remarks', $this->remarks])
                ->andFilterWhere(['like', 'meeting_note', $this->meeting_note])
                ->andFilterWhere(['like', 'user_code', $this->user_code])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'created_by', $this->created_by])
                ->andFilterWhere(['like', 'updated_by', $this->updated_by])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long]);

        return $dataProvider;
    }

}
