<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialStockTransaction;

/**
 * TblMaterialStockTransactionSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialStockTransaction`.
 */
class TblMaterialStockTransactionSearch extends TblMaterialStockTransaction {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['stock_transaction_code', 'material_stock_code', 'old_qty', 'new_qty', 'qty', 'type'], 'safe'],
                [['product_code', 'sr_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'transaction_date', 'transaction_type', 'remarks', 'lat_long', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblMaterialStockTransaction::find();
        // $query->andWhere(['!=', 'qty', 0]);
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
            'product_code' => $this->product_code,
            'material_stock_code' => $this->material_stock_code,
        ]);
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblMaterialStockTransaction::find();
        $query->joinWith(['productCode', 'userCode', 'toUserCode as toUser', 'orgMasterCode', 'toOrgMasterCode as toOrgCode']);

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
