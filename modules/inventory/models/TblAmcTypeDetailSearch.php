<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblAmcTypeDetail;

/**
 * TblAmcTypeDetailSearch represents the model behind the search form of `app\modules\inventory\models\TblAmcTypeDetail`.
 */
class TblAmcTypeDetailSearch extends TblAmcTypeDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['amc_type_detail_code'], 'safe'],
                [['amc_type_code', 'product_code', 'sr_no', 'created_at', 'created_by', 'updated_at', 'updated_by', 'password', 'invoice_no', 'org_master_code', 'item_name', 'erp_item_code', 'warranty_till_date'], 'safe'],
                [['warranty_period'], 'number'],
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
        $query = TblAmcTypeDetail::find();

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
            'warranty_period' => $this->warranty_period,
            'amc_type_code' => $this->amc_type_code,
        ]);

        $query->andFilterWhere(['like', 'amc_type_detail_code', $this->amc_type_detail_code])
                ->andFilterWhere(['like', 'product_code', $this->product_code])
                ->andFilterWhere(['like', 'sr_no', $this->sr_no]);
        $query->orderBy('amc_type_detail_code desc');
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblAmcTypeDetail::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
//            $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andWhere([
            'sr_no' => $this->sr_no,
        ]);
        $query->andWhere(['!=', 'sr_no', '']);

        return $dataProvider;
    }

}
