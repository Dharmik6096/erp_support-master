<?php

namespace app\modules\usermanagement\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\usermanagement\models\TblUserLocations;

/**
 * TblUserLocationsSearch represents the model behind the search form of `app\modules\usermanagement\models\TblUserLocations`.
 */
class TblUserLocationsSearch extends TblUserLocations {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['user_location_code', 'location_code', 'user_code', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblUserLocations::find();
        $query->joinWith(['locationCode']);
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
            'user_code' => $this->user_code,
        ]);

        $query->andFilterWhere(['like', 'user_location_code', $this->user_location_code])
                ->andFilterWhere(['like', 'location_code', $this->location_code])
//            ->andFilterWhere(['like', 'user_code', $this->user_code])
                ->andFilterWhere(['like', 'created_by', $this->created_by])
                ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }

}
