<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchImport;

/**
 * TblDispatchImportSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchImport`.
 */
class TblDispatchImportSearch extends TblDispatchImport
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dispatch_import_code'], 'integer'],
            [['invoice_no', 'party_code', 'item_code', 'serial_no', 'location', 'sale_datetime', 'warranty_till_date', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
            [['warranty_period'], 'number'],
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
        $query = TblDispatchImport::find();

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
            'dispatch_import_code' => $this->dispatch_import_code,
            'sale_datetime' => $this->sale_datetime,
            'warranty_period' => $this->warranty_period,
            'warranty_till_date' => $this->warranty_till_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'invoice_no', $this->invoice_no])
            ->andFilterWhere(['like', 'party_code', $this->party_code])
            ->andFilterWhere(['like', 'item_code', $this->item_code])
            ->andFilterWhere(['like', 'serial_no', $this->serial_no])
            ->andFilterWhere(['like', 'location', $this->location])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
