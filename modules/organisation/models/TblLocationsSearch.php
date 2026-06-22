<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblLocations;

/**
 * TblLocationsSearch represents the model behind the search form of `app\modules\organisation\models\TblLocations`.
 */
class TblLocationsSearch extends TblLocations {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['location_code', 'location_name', 'state_code', 'district_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'region_code'], 'safe'],
                [['is_active'], 'integer'],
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
        $query = TblLocations::find();
        $query->joinWith(['stateCode', 'districtCode', 'regionCode']);

        $query->where(['IS NOT', 'location_type', NULL]);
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
            'tbl_locations.state_code' => $this->state_code,
            'tbl_locations.district_code' => $this->district_code,
            'tbl_locations.region_code' => $this->region_code,
        ]);

        $query->andFilterWhere(['like', 'location_name', $this->location_name]);
//        $query->orderBy('created_at desc');
        return $dataProvider;
    }

}
