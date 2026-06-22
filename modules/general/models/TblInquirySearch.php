<?php

namespace app\modules\general\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\general\models\TblInquiry;

/**
 * TblInquirySearch represents the model behind the search form of `app\modules\general\models\TblInquiry`.
 */
class TblInquirySearch extends TblInquiry {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['inquiry_code'], 'integer'],
                [['lat', 'lng', 'device_type', 'remarks', 'mobile_no', 'created_at', 'created_by', 'updated_at', 'updated_by', 'activation_id'], 'safe'],
                [['quantity'], 'number'],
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
        $query = TblInquiry::find();
        $query->joinWith(['masterCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByOrg($query, $this, '', 'inquiry_code');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'inquiry_code' => $this->inquiry_code,
            'device_type' => $this->device_type,
        ]);

//        $query->andFilterWhere(['like', 'device_type', $this->device_type]);

        return $dataProvider;
    }

}
