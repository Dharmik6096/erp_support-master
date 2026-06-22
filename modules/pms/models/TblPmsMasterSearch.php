<?php

namespace app\modules\pms\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\TblPmsMaster;

/**
 * TblPmsMasterSearch represents the model behind the search form of `app\modules\pms\models\TblPmsMaster`.
 */
class TblPmsMasterSearch extends TblPmsMaster {

    public $user_code;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['pms_master_code', 'project_code', 'state_code', 'district_code', 'plant_code', 'mcc_code', 'vlcc_code', 'vlcc_name', 'pms_datetime', 'pms_status', 'pms_remarks', 'contact_person', 'contact_person_no', 'location_code', 'org_master_code', 'location_detail', 'pms_performance', 'lat_long', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'other1', 'other2', 'location_name', 'approval_status', 'approval_remarks', 'pms_at', 'entry_type', 'user_code'], 'safe'],
                [['update_status'], 'integer'],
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
        $query = TblPmsMaster::find();
        $query->joinWith(['projectCode', 'locationCode', 'userCode', 'orgMasterCode.orgMasterType']);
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
        Yii::$app->general->filterByDate($query, $this, 'pms_datetime');
        Yii::$app->general->filterByOrg($query, $this);
        // grid filtering conditions


        $query->andFilterWhere(['like', 'pms_master_code', $this->pms_master_code])
                ->andFilterWhere(['like', 'project_code', $this->project_code])
                ->andFilterWhere(['like', 'state_code', $this->state_code])
                ->andFilterWhere(['like', 'district_code', $this->district_code])
                ->andFilterWhere(['like', 'plant_code', $this->plant_code])
                ->andFilterWhere(['like', 'mcc_code', $this->mcc_code])
                ->andFilterWhere(['like', 'vlcc_code', $this->vlcc_code])
                ->andFilterWhere(['like', 'vlcc_name', $this->vlcc_name])
                ->andFilterWhere(['like', 'pms_status', $this->pms_status])
                ->andFilterWhere(['like', 'pms_remarks', $this->pms_remarks])
                ->andFilterWhere(['like', 'contact_person', $this->contact_person])
                ->andFilterWhere(['like', 'contact_person_no', $this->contact_person_no])
                ->andFilterWhere(['like', 'location_code', $this->location_code])
                ->andFilterWhere(['like', 'org_master_code', $this->org_master_code])
                ->andFilterWhere(['like', 'location_detail', $this->location_detail])
                ->andFilterWhere(['like', 'pms_performance', $this->pms_performance])
                ->andFilterWhere(['like', 'lat_long', $this->lat_long])
                ->andFilterWhere(['like', 'device_id', $this->device_id])
                ->andFilterWhere(['like', 'tbl_pms_master.created_by', $this->user_code])
                ->andFilterWhere(['like', 'updated_by', $this->updated_by])
                ->andFilterWhere(['like', 'other1', $this->other1])
                ->andFilterWhere(['like', 'other2', $this->other2])
                ->andFilterWhere(['like', 'location_name', $this->location_name])
                ->andFilterWhere(['like', 'approval_status', $this->approval_status])
                ->andFilterWhere(['like', 'approval_remarks', $this->approval_remarks])
                ->andFilterWhere(['like', 'pms_at', $this->pms_at])
                ->andFilterWhere(['like', 'entry_type', $this->entry_type]);

        return $dataProvider;
    }

}
