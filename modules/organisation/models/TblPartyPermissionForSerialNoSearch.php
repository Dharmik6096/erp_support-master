<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblPartyPermissionForSerialNo;

/**
 * TblPartyPermissionForSerialNoSearch represents the model behind the search form of `app\modules\organisation\models\TblPartyPermissionForSerialNo`.
 */
class TblPartyPermissionForSerialNoSearch extends TblPartyPermissionForSerialNo {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['party_permission_code', 'party_code', 'is_allow_without_sr_no', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'safe'],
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
        $query = TblPartyPermissionForSerialNo::find();
        $query->joinWith(['partyCode']);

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
        return $dataProvider;
    }

}
