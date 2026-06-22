<?php

namespace app\modules\usermanagement\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\usermanagement\models\TblUserItemMapping;

/**
 * TblUserItemMappingSearch represents the model behind the search form of `app\modules\usermanagement\models\TblUserItemMapping`.
 */
class TblUserItemMappingSearch extends TblUserItemMapping {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['user_item_mapping_code','role_name', 'items_code', 'product_code','product_type','created_at','created_by','updated_at','updated_by'], 'safe'],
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
        $query = TblUserItemMapping::find();
        // add conditions that should always apply here
        if(!empty($this->role_name)){
            $query->where(['role_name' => $this->role_name]);
        }
        else{
            $query->select('role_name');
            $query->groupBy('role_name');
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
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
