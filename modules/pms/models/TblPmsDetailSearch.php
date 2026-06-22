<?php

namespace app\modules\pms\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\TblPmsDetail;

/**
 * TblPmsDetailSearch represents the model behind the search form of `app\modules\pms\models\TblPmsDetail`.
 */
class TblPmsDetailSearch extends TblPmsDetail
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pms_detail_code', 'pms_master_code', 'machine_code', 'machine_name', 'machine_sr_no', 'remarks', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'device_id', 'pms_status', 'user_code', 'status_datetime', 'pms_resolved_type', 'old_user_code', 'email', 'old_pass', 'new_pass', 'item_name', 'erp_item_code', 'pms_sub_type', 'pms_type'], 'safe'],
            [['physical_damage', 'is_approved', 'received', 'spare_require'], 'integer'],
            [['amount'], 'number'],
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
        $query = TblPmsDetail::find();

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
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'status_datetime' => $this->status_datetime,
            'physical_damage' => $this->physical_damage,
            'is_approved' => $this->is_approved,
            'received' => $this->received,
            'amount' => $this->amount,
            'spare_require' => $this->spare_require,
        ]);

        $query->andFilterWhere(['like', 'pms_detail_code', $this->pms_detail_code])
            ->andFilterWhere(['like', 'pms_master_code', $this->pms_master_code])
            ->andFilterWhere(['like', 'machine_code', $this->machine_code])
            ->andFilterWhere(['like', 'machine_name', $this->machine_name])
            ->andFilterWhere(['like', 'machine_sr_no', $this->machine_sr_no])
            ->andFilterWhere(['like', 'remarks', $this->remarks])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by])
            ->andFilterWhere(['like', 'lat_long', $this->lat_long])
            ->andFilterWhere(['like', 'device_id', $this->device_id])
            ->andFilterWhere(['like', 'pms_status', $this->pms_status])
            ->andFilterWhere(['like', 'user_code', $this->user_code])
            ->andFilterWhere(['like', 'pms_resolved_type', $this->pms_resolved_type])
            ->andFilterWhere(['like', 'old_user_code', $this->old_user_code])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'old_pass', $this->old_pass])
            ->andFilterWhere(['like', 'new_pass', $this->new_pass])
            ->andFilterWhere(['like', 'item_name', $this->item_name])
            ->andFilterWhere(['like', 'erp_item_code', $this->erp_item_code])
            ->andFilterWhere(['like', 'pms_sub_type', $this->pms_sub_type])
            ->andFilterWhere(['like', 'pms_type', $this->pms_type]);

        return $dataProvider;
    }
}
