<?php

namespace app\modules\complaint\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\complaint\models\TblComplaintDetail;

/**
 * TblComplaintDetailSearch represents the model behind the search form of `app\modules\complaint\models\TblComplaintDetail`.
 */
class TblComplaintDetailSearch extends TblComplaintDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['complaint_detail_code', 'complaint_code', 'machine_code', 'machine_sr_no', 'remarks', 'created_at', 'created_by', 'updated_at', 'updated_by', 'user_code', 'status_datetime', 'physical_damage', 'qc_remarks'], 'safe'],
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
        $query = TblComplaintDetail::find();
//                ->select(['complaint_code', 'machine_code', 'complaint_status'])
//                ->groupBy(['complaint_code', 'machine_code', 'complaint_status']);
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

        $query->andFilterWhere([
            'complaint_code' => $this->complaint_code,
        ]);
        return $dataProvider;
    }

    public function searchDetails($params) {
        $query = TblComplaintDetail::find();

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

        $query->andFilterWhere([
            'complaint_code' => $this->complaint_code,
            'machine_code' => $this->machine_code,
        ]);
        $query->orderBy('created_at desc');
        return $dataProvider;
    }

    public function serialnosearch($params) {
        $query = TblComplaintDetail::find();
        $query->joinWith(['machineType', 'complaintCode', 'complaintCode.projectCode', 'complaintCode.orgMasterCode', 'complaintCode.locationCode', 'complaintCode.orgMasterCode.orgMasterType as type', 'complaintType as compType', 'complaintStatus as status', 'userCode', 'complaintSubType as subType']);

        $query->andWhere(['machine_sr_no' => $this->machine_sr_no]);
        $query->andWhere(['!=', 'machine_sr_no', '']);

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
