<?php

namespace app\modules\general\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\general\models\TblServiceFeedback;

/**
 * TblServiceFeedbackSearch represents the model behind the search form of `app\modules\general\models\TblServiceFeedback`.
 */
class TblServiceFeedbackSearch extends TblServiceFeedback {

    public $f_from_date, $f_to_date;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['service_feedback_code', 'module_name', 'module_code', 'rating', 'question_code', 'question', 'answer', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'device_id', 'remarks', 'f_from_date', 'f_to_date'], 'safe'],
                [['f_from_date', 'f_to_date'], 'required', 'message' => 'Date is required', 'on' => 'searchDate']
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
        $query = TblServiceFeedback::find();
        $query->joinWith(['moduleCode.projectCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $this->f_from_date = !empty($this->f_from_date) ? $this->f_from_date : date('d-m-Y');
        $this->f_to_date = !empty($this->f_to_date) ? $this->f_to_date : date('d-m-Y');

        Yii::$app->general->filterByDate($query, $this, 'tbl_service_feedback.created_at');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        return $dataProvider;
    }

}
