<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblProjectLocations;

/**
 * TblProjectLocationsSearch represents the model behind the search form of `app\modules\organisation\models\TblProjectLocations`.
 */
class TblProjectLocationsSearch extends TblProjectLocations {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['project_location_code', 'location_code', 'project_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'user_code'], 'safe'],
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
        $query = TblProjectLocations::find();
        $query->select(['project_code', 'tbl_project_locations.created_at']);
        $query->distinct(['project_code']);
        // add conditions that should always apply here
        //$query->andWhere(['location_code' => $this->location_code]);
        $query->joinWith(['userLocationCode']);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere(['tbl_user_locations.user_code' => $this->user_code]);

        // grid filtering conditions

        return $dataProvider;
    }

}
