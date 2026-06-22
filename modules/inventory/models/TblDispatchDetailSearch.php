<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchDetail;

/**
 * TblDispatchDetailSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchDetail`.
 */
class TblDispatchDetailSearch extends TblDispatchDetail {

    public $master_type;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_detail_code', 'dispatch_code', 'product_code', 'sr_no', 'created_at', 'created_by', 'updated_at', 'updated_by', 'master_type'], 'safe'],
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
        $query = TblDispatchDetail::find();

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
            'dispatch_code' => $this->dispatch_code,
            'product_code' => $this->master_type,
        ]);

        $query->andFilterWhere(['like', 'dispatch_detail_code', $this->dispatch_detail_code])
                ->andFilterWhere(['like', 'product_code', $this->product_code])
                ->andFilterWhere(['like', 'tbl_dispatch_detail.sr_no', $this->sr_no]);
        $query->orderBy('dispatch_detail_code desc');
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblDispatchDetail::find();
        $query->joinWith(['productCode', 'detailCode', 'detailCode.projectCode', 'detailCode.orgMasterCode']);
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
