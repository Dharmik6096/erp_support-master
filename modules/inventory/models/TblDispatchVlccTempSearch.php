<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchVlccTemp;
use app\modules\inventory\models\TblDispatchDetailVlccTemp;

/**
 * TblDispatchVlccTempSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchVlccTemp`.
 */
class TblDispatchVlccTempSearch extends TblDispatchVlccTemp {

    public $sr_no;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_vlcc_code_temp', 'project_code', 'org_master_code', 'state_code', 'district_code', 'vlcc_name', 'location_code', 'dispatch_type', 'contact_person', 'contact_person_no', 'installation_datetime', 'installed_by', 'lat_long', 'device_id', 'location_detail', 'created_at', 'created_by', 'updated_at', 'updated_by', 'vlcc_code', 'dispatch_datetime', 'status_datetime', 'action_by', 'bmc_code', 'status', 'sr_no'], 'safe'],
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
        $query = TblDispatchVlccTemp::find();
        $query->joinWith(['projectCode', 'orgMasterCode', 'stateCode', 'districtCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['detailCode']);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        Yii::$app->general->filterByDate($query, $this, 'dispatch_datetime');
//        Yii::$app->general->filterByOrg($query, $this);


        $query->andFilterWhere(['like', 'tbl_dispatch_vlcc_temp.dispatch_vlcc_code_temp', $this->dispatch_vlcc_code_temp])
//                ->andFilterWhere(['like', 'project_code', $this->project_code])
//                ->andFilterWhere(['like', 'org_master_code', $this->org_master_code])
                ->andFilterWhere(['like', 'state_code', $this->state_code])
                ->andFilterWhere(['like', 'district_code', $this->district_code])
                ->andFilterWhere(['like', 'vlcc_name', $this->vlcc_name])
                ->andFilterWhere(['like', 'location_code', $this->location_code])
                ->andFilterWhere(['like', 'dispatch_type', $this->dispatch_type])
                ->andFilterWhere(['like', 'contact_person', $this->contact_person])
                ->andFilterWhere(['like', 'contact_person_no', $this->contact_person_no])
                ->andFilterWhere(['like', 'installed_by', $this->installed_by])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'location_detail', $this->location_detail])
                ->andFilterWhere(['like', 'tbl_dispatch_vlcc_temp.created_by', $this->created_by])
                ->andFilterWhere(['like', 'tbl_dispatch_vlcc_temp.updated_by', $this->updated_by])
                ->andFilterWhere(['like', 'vlcc_code', $this->vlcc_code])
                ->andFilterWhere(['like', 'tbl_dispatch_vlcc_temp.action_by', $this->action_by])
                ->andFilterWhere(['like', 'tbl_dispatch_vlcc_temp.bmc_code', $this->bmc_code])
                ->andFilterWhere(['like', 'status', $this->status])
                ->andFilterWhere(['like', 'tbl_dispatch_detail_vlcc_temp.machine_sr_no', $this->sr_no]);

        return $dataProvider;
    }

    public function detailsearch($params) {
        $query = TblDispatchDetailVlccTemp::find();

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
            'dispatch_vlcc_code_temp' => $this->dispatch_vlcc_code_temp,
        ]);
        return $dataProvider;
    }

}
