<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchVlcc;

/**
 * TblDispatchVlccSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchVlcc`.
 */
class TblDispatchVlccSearch extends TblDispatchVlcc {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['dispatch_vlcc_code', 'project_code', 'org_master_code', 'state_code', 'district_code', 'vlcc_name', 'location_code', 'dispatch_type', 'contact_person', 'contact_person_no', 'installation_datetime', 'installed_by', 'lat_long', 'device_id', 'location_detail', 'created_at', 'created_by', 'updated_at', 'updated_by', 'dispatch_datetime'], 'safe'],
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
        $query = TblDispatchVlcc::find();

        $query->joinWith(['projectCode', 'orgMasterCode', 'stateCode', 'districtCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'dispatch_datetime');
        Yii::$app->general->filterByOrg($query, $this);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }


        $query->andFilterWhere(['like', 'contact_person_no', $this->contact_person_no]);
        return $dataProvider;
    }

}
