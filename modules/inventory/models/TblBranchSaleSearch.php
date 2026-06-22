<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblBranchSale;

/**
 * TblBranchSaleSearch represents the model behind the search form of `app\modules\inventory\models\TblBranchSale`.
 */
class TblBranchSaleSearch extends TblBranchSale {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['branch_sale_code'], 'integer'],
                [['sale_date', 'location_detail', 'invoice_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblBranchSale::find();
        $query->joinWith(['fromOrgMasterCode', 'fromUserCode', 'toOrgMasterCode as code', 'toUserCode as toUser']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'sale_date');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'branch_sale_code' => $this->branch_sale_code,
//            'dispatch_date' => $this->dispatch_date,
        ]);

        $query->andFilterWhere(['like', 'location_detail', $this->location_detail])
                ->andFilterWhere(['like', 'invoice_no', $this->invoice_no])
                ->andFilterWhere(['like', 'frmo_org_master_code', $this->from_org_master_code])
                ->andFilterWhere(['like', 'to_org_master_code', $this->to_org_master_code])
                ->andFilterWhere(['like', 'from_user_code', $this->from_user_code])
                ->andFilterWhere(['like', 'to_user_code', $this->to_user_code]);

        return $dataProvider;
    }

}
