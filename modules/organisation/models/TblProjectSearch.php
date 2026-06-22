<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblProject;

/**
 * TblProjectSearch represents the model behind the search form of `app\modules\organisation\models\TblProject`.
 */
class TblProjectSearch extends TblProject {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['project_code', 'project_group_code', 'project_name', 'created_at', 'created_by', 'updated_at', 'updated_by', 'local_name', 'org_master_code'], 'safe'],
                [['is_active'], 'integer'],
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
        $query = TblProject::find();
        $query->joinWith(['orgMasterCode']);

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

        // grid filtering conditions

        $query->andFilterWhere(['like', 'project_name', $this->project_name]);
        return $dataProvider;
    }

}
