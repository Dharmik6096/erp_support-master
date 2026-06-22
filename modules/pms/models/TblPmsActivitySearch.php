<?php

namespace app\modules\pms\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\TblPmsActivity;

/**
 * TblPmsActivitySearch represents the model behind the search form of `app\modules\pms\models\TblPmsActivity`.
 */
class TblPmsActivitySearch extends TblPmsActivity
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pms_activity_code'], 'integer'],
            [['pms_detail_code', 'pms_master_code', 'pms_question', 'pms_remarks', 'narration', 'lat_long', 'device_id', 'user_code', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblPmsActivity::find();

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
            'pms_activity_code' => $this->pms_activity_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'pms_detail_code', $this->pms_detail_code])
            ->andFilterWhere(['like', 'pms_master_code', $this->pms_master_code])
            ->andFilterWhere(['like', 'pms_question', $this->pms_question])
            ->andFilterWhere(['like', 'pms_remarks', $this->pms_remarks])
            ->andFilterWhere(['like', 'narration', $this->narration])
            ->andFilterWhere(['like', 'lat_long', $this->lat_long])
            ->andFilterWhere(['like', 'device_id', $this->device_id])
            ->andFilterWhere(['like', 'user_code', $this->user_code])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
