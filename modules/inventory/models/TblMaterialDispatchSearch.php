<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialDispatch;

/**
 * TblMaterialDispatchSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialDispatch`.
 */
class TblMaterialDispatchSearch extends TblMaterialDispatch {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['material_dispatch_code'], 'integer'],
                [['dispatch_date', 'location_detail', 'invoice_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'sr_no'], 'safe'],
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
    public function search($params, $party_wise = false) {
        $query = TblMaterialDispatch::find();
        $query->joinWith(['fromOrgMasterCode', 'fromUserCode', 'toOrgMasterCode as toOrgCode', 'toUserCode as toUser']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!empty($this->sr_no)) {
            $query->joinWith(['materialDispCode']);
        }
        Yii::$app->general->filterByDate($query, $this, 'dispatch_date');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        if ($party_wise) {
            $query->andWhere(['or', ['to_user_code' => ''], ['to_user_code' => NULL]]);
        } else {
            $query->andWhere(['and', ['!=', 'to_user_code', ''], ['is not', 'to_user_code', NULL]]);
        }
        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_material_dispatch.material_dispatch_code' => $this->material_dispatch_code,
//            'dispatch_date' => $this->dispatch_date,
        ]);

        $query->andFilterWhere(['like', 'tbl_material_dispatch.location_detail', $this->location_detail])
                ->andFilterWhere(['like', 'tbl_material_dispatch.invoice_no', $this->invoice_no])
                ->andFilterWhere(['like', 'tbl_material_dispatch.from_org_master_code', $this->from_org_master_code])
                ->andFilterWhere(['like', 'tbl_material_dispatch.to_org_master_code', $this->to_org_master_code])
                ->andFilterWhere(['like', 'tbl_material_dispatch.from_user_code', $this->from_user_code])
                ->andFilterWhere(['like', 'tbl_material_dispatch.to_user_code', $this->to_user_code])
                ->andFilterWhere(['like', 'tbl_material_dispatch_transaction.sr_no', $this->sr_no]);

        return $dataProvider;
    }

}
