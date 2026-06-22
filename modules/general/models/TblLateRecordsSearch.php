<?php

namespace app\modules\general\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\general\models\TblLateRecords;

/**
 * TblLateRecordsSearch represents the model behind the search form of `app\modules\general\models\TblLateRecords`.
 */
class TblLateRecordsSearch extends TblLateRecords {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['table_name'], 'required'],
            [['record_id', 'activation_id'], 'safe'],
            [['table_name', 'url', 'user_code', 'json', 'token', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat', 'lang', 'operation_type', 'org_master_code'], 'safe'],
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
        $query = TblLateRecords::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['userCode.employeeCode']);
        Yii::$app->general->filterByDate($query, $this, 'tbl_late_records.created_at');
        $this->load($params);

        $query->andWhere(['tbl_late_records.table_name' => $this->table_name]);
        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_late_records.activation_id' => $this->activation_id,
            'tbl_late_records.user_code' => $this->user_code,
            'tbl_employee_master.org_master_code' => $this->org_master_code,
        ]);

//        $query->andFilterWhere(['like', 'tbl_late_records.url', $this->url]);

        return $dataProvider;
    }

}
