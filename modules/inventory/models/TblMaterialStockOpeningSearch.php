<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialStockOpening;

/**
 * TblMaterialStockOpeningSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialStockOpening`.
 */
class TblMaterialStockOpeningSearch extends TblMaterialStockOpening {
    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['stock_opening_code', 'product_code', 'org_master_code', 'user_code', 'remarks','qty','type','created_by', 'updated_by','opening_date', 'transaction_date', 'created_at', 'updated_at'], 'safe'],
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
        $query = TblMaterialStockOpening::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'opening_date');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'stock_opening_code' => $this->stock_opening_code,
//            'dispatch_date' => $this->dispatch_date,
        ]);

        $query->andFilterWhere(['like', 'product_code', $this->product_code])
                ->andFilterWhere(['like', 'org_master_code', $this->org_master_code])
                ->andFilterWhere(['like', 'user_code', $this->user_code])
                ->andFilterWhere(['like', 'type', $this->type]);

        return $dataProvider;
    }

}
