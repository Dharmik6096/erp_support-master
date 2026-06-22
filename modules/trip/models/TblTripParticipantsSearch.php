<?php

namespace app\modules\trip\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\trip\models\TblTripParticipants;

/**
 * TblTripParticipantsSearch represents the model behind the search form of `app\modules\trip\models\TblTripParticipants`.
 */
class TblTripParticipantsSearch extends TblTripParticipants {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_participants_code'], 'integer'],
                [['trip_transaction_code', 'trip_detail_code', 'trip_code', 'contact_person', 'designation', 'mobile_no', 'email', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long'], 'safe'],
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
        $query = TblTripParticipants::find();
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
            'trip_participants_code' => $this->trip_participants_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'trip_detail_code', $this->trip_detail_code])
                ->andFilterWhere(['like', 'trip_code', $this->trip_code])
                ->andFilterWhere(['like', 'contact_person', $this->contact_person])
                ->andFilterWhere(['like', 'designation', $this->designation])
                ->andFilterWhere(['like', 'mobile_no', $this->mobile_no])
                ->andFilterWhere(['like', 'email', $this->email]);

        return $dataProvider;
    }

}
