<?php

namespace app\modules\general\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\general\models\TblFeedback;

/**
 * TblFeedbackSearch represents the model behind the search form of `app\modules\general\models\TblFeedback`.
 */
class TblFeedbackSearch extends TblFeedback {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['feedback_code', 'refference_type', 'refference_code', 'master_code', 'feedback_detail', 'user_code', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'device_id'], 'safe'],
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
        $query = TblFeedback::find();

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


        $query
                ->andFilterWhere(['like', 'refference_type', $this->refference_type])
                ->andFilterWhere(['like', 'refference_code', $this->refference_code]);

        return $dataProvider;
    }

}
