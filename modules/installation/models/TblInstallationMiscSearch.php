<?php

namespace app\modules\installation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\installation\models\TblInstallationMisc;

/**
 * TblInstallationMiscSearch represents the model behind the search form of `app\modules\installation\models\TblInstallationMisc`.
 */
class TblInstallationMiscSearch extends TblInstallationMisc {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['inst_misc_code', 'installation_code', 'master_code', 'misc_detail', 'created_at', 'created_by', 'updated_at', 'updated_by', 'remarks', 'lat_long', 'device_id'], 'safe'],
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
        $query = TblInstallationMisc::find();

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
            'installation_code' => $this->installation_code,
        ]);
        return $dataProvider;
    }

}
