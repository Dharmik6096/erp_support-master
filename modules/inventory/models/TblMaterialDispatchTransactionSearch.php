<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialDispatchTransaction;

/**
 * TblMaterialDispatchTransactionSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialDispatchTransaction`.
 */
class TblMaterialDispatchTransactionSearch extends TblMaterialDispatchTransaction {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_transaction_code', 'material_dispatch_code', 'qty', 'is_without_stock', 'warranty_period', 'warranty_till_date'], 'safe'],
                [['product_code', 'product_type', 'sr_no', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblMaterialDispatchTransaction::find();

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
            'dispatch_transaction_code' => $this->dispatch_transaction_code,
            'material_dispatch_code' => $this->material_dispatch_code,
            'qty' => $this->qty,
        ]);

        $query->andFilterWhere(['like', 'product_code', $this->product_code])
                ->andFilterWhere(['like', 'product_type', $this->product_type])
                ->andFilterWhere(['like', 'sr_no', $this->sr_no]);
        $query->orderBy('dispatch_transaction_code desc');
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblMaterialDispatchTransaction::find();
        $query->joinWith(['productCode', 'materialDispCode', 'materialDispCode.fromOrgMasterCode', 'materialDispCode.toOrgMasterCode as toOrgCode', 'materialDispCode.fromUserCode', 'materialDispCode.toUserCode as toUser']);

        $query->andWhere(['sr_no' => $this->sr_no]);
        $query->andWhere(['!=', 'sr_no', '']);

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
        return $dataProvider;
    }

}
