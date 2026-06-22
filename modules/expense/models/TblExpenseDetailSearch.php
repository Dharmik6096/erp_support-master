<?php

namespace app\modules\expense\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expense\models\TblExpenseDetail;

/**
 * TblExpenseDetailSearch represents the model behind the search form of `app\modules\expense\models\TblExpenseDetail`.
 */
class TblExpenseDetailSearch extends TblExpenseDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['expense_detail_code', 'expense_master_code', 'expense_type', 'expense_sub_type', 'value1', 'value2', 'value3', 'value4', 'created_at', 'created_by', 'updated_at', 'updated_by', 'remarks', 'narration', 'lat_long', 'device_id'], 'safe'],
            [['amount', 'taxable_amount', 'discount', 'net_payable'], 'number'],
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
        $query = TblExpenseDetail::find();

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
