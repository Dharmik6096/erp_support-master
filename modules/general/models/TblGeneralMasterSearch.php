<?php

namespace app\modules\general\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\general\models\TblGeneralMaster;

/**
 * TblGeneralMasterSearch represents the model behind the search form of `app\modules\general\models\TblGeneralMaster`.
 */
class TblGeneralMasterSearch extends TblGeneralMaster {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['master_code', 'master_type', 'field_value', 'field_status', 'parent_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'item_code', 'item_id'], 'safe'],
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
        $query = TblGeneralMaster::find();
        $query->joinWith(['parentMaster as master']);
        $query->andWhere(['NOT IN', 'tbl_general_master.master_type', ['complaint_status', 'user_type', 'trip_status', 'ORGANIZATION_TYPE', 'complaint_at', 'leave_type', 'installation_type', 'leave_status']]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByOrg($query, $this, '', 'tbl_general_master.master_code');

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere(['tbl_general_master.item_code' => $this->item_code]);
        $query->andFilterWhere(['like', 'tbl_general_master.master_code', $this->master_code]);
        $query->andFilterWhere(['like', 'tbl_general_master.master_type', $this->master_type]);
        $query->andFilterWhere(['like', 'tbl_general_master.field_value', $this->field_value]);

        return $dataProvider;
    }

}
