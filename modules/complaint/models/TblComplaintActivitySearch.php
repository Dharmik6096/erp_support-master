<?php

namespace app\modules\complaint\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\complaint\models\TblComplaintActivity;

/**
 * TblComplaintActivitySearch represents the model behind the search form of `app\modules\complaint\models\TblComplaintActivity`.
 */
class TblComplaintActivitySearch extends TblComplaintActivity {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['complaint_activity_code', 'complaint_detail_code', 'complaint_code', 'activity_type', 'remarks', 'narration', 'lat_long', 'device_id', 'user_code', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblComplaintActivity::find();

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
            'complaint_detail_code' => $this->complaint_detail_code,
            'complaint_code' => $this->complaint_code,
        ]);

        return $dataProvider;
    }

}
