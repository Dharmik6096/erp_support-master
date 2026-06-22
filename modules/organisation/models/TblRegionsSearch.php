<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblRegions;

/**
 * TblRegionsSeach represents the model behind the search form of `app\modules\organisation\models\TblRegions`.
 */
class TblRegionsSearch extends TblRegions {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['region_code', 'region_name', 'state_code', 'district_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'org_master_code'], 'safe'],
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
        $query = TblRegions::find();
        $query->joinWith(['stateCode', 'districtCode', 'branchCode']);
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
        Yii::$app->general->filterByOrg($query, $this);

        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_regions.state_code' => $this->state_code,
            'tbl_regions.district_code' => $this->district_code,
            'tbl_regions.org_master_code' => $this->org_master_code,
        ]);

        $query->andFilterWhere(['like', 'region_name', $this->region_name]);
//        $query->orderBy('created_at desc');

        return $dataProvider;
    }

}
