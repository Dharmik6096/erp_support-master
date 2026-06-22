<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblOrganisationMaster;

/**
 * TblOrganisationMasterSearch represents the model behind the search form of `app\modules\organisation\models\TblOrganisationMaster`.
 */
class TblOrganisationMasterSearch extends TblOrganisationMaster {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['org_master_code', 'org_master_type', 'organisation_name', 'parent_code_1', 'parent_code_2', 'description', 'email', 'mobile_no', 'contact_person', 'valid_from', 'state_code', 'district_code', 'sub_district_code', 'village_code', 'hamlet_code', 'bank_code', 'branch_code', 'account_no', 'nearest_branch', 'location_code', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
                [['status', 'is_active'], 'integer'],
                [['capacity'], 'number'],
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
        $query = TblOrganisationMaster::find();
        $query->joinWith(['orgMasterType', 'nearestBranchCode as branch']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByOrg($query, $this);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere(['like', 'tbl_organisation_master.organisation_name', $this->organisation_name]);
        $query->andFilterWhere(['like', 'tbl_organisation_master.org_master_type', $this->org_master_type]);
        return $dataProvider;
    }

    public function searchChild($params) {
        $query = TblOrganisationMaster::find();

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
            'parent_code_1' => $this->parent_code_1,
        ]);
        $query->orderBy('created_at desc');
        return $dataProvider;
    }

}
