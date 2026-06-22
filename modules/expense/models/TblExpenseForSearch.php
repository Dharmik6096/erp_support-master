<?php

namespace app\modules\expense\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expense\models\TblExpenseFor;

/**
 * TblExpenseForSearch represents the model behind the search form of `app\modules\expense\models\TblExpenseFor`.
 */
class TblExpenseForSearch extends TblExpenseFor {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_for_code', 'expense_master_code', 'refference_type', 'refference_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id'], 'safe'],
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
        $query = TblExpenseFor::find();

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
            'expense_master_code' => $this->expense_master_code,
        ]);
        return $dataProvider;
    }

}
