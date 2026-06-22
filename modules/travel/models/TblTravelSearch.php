<?php

namespace app\modules\travel\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\travel\models\TblTravel;

/**
 * TblTravelSearch represents the model behind the search form of `app\modules\travel\models\TblTravel`.
 */
class TblTravelSearch extends TblTravel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['travel_code', 'start_datetime', 'device_id', 'job_id', 'job_type', 'vehicle_type', 'user_code', 'start_lat_long', 'end_lat_long', 'end_datettime', 'remarks'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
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
    public function search($params)
    {
        $query = TblTravel::find();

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
            'start_datetime' => $this->start_datetime,
            'end_datettime' => $this->end_datettime,
        ]);

        $query->andFilterWhere(['like', 'travel_code', $this->travel_code])
            ->andFilterWhere(['like', 'device_id', $this->device_id])
            ->andFilterWhere(['like', 'job_id', $this->job_id])
            ->andFilterWhere(['like', 'job_type', $this->job_type])
            ->andFilterWhere(['like', 'vehicle_type', $this->vehicle_type])
            ->andFilterWhere(['like', 'user_code', $this->user_code])
            ->andFilterWhere(['like', 'start_lat_long', $this->start_lat_long])
            ->andFilterWhere(['like', 'end_lat_long', $this->end_lat_long])
            ->andFilterWhere(['like', 'remarks', $this->remarks]);

        return $dataProvider;
    }
}
