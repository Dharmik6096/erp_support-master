<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchDetailVlcc;

/**
 * TblDispatchDetailVlccSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchDetailVlcc`.
 */
class TblDispatchDetailVlccSearch extends TblDispatchDetailVlcc {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_detail_vlcc_code', 'dispatch_vlcc_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblDispatchDetailVlcc::find();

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
            'dispatch_vlcc_code' => $this->dispatch_vlcc_code,
        ]);

        $query->orderBy('machine_code desc');
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblDispatchDetailVlcc::find();
        $query->joinWith(['machineType', 'detailCode', 'detailCode.projectCode', 'detailCode.orgMasterCode', 'detailCode.orgMasterCode.orgMasterType as masterType', 'detailCode.dispatchType type', 'detailCode.locationCode']);

        $query->andWhere(['machine_sr_no' => $this->machine_sr_no]);
        $query->andWhere(['!=', 'machine_sr_no', '']);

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

        return $dataProvider;
    }

}
