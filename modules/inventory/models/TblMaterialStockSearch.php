<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialStock;
use yii\helpers\ArrayHelper;

/**
 * TblMaterialStockSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialStock`.
 */
class TblMaterialStockSearch extends TblMaterialStock {

    public $spare_type, $to_user_code;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['material_stock_code', 'qty', 'type'], 'safe'],
                [['product_code', 'sr_no', 'org_master_code', 'user_code', 'remarks', 'created_at', 'created_by', 'updated_at', 'updated_by', 'to_org_master_code', 'to_user_code', 'transaction_date', 'remarks', 'spare_type'], 'safe'],
                [['product_code', 'org_master_code', 'f_from_date', 'f_to_date'], 'required', 'on' => 'tagsrnosearch']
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
        $query = TblMaterialStock::find()->select(['product_code' => 'tbl_general_master.item_code', 'tbl_material_stock.user_code', 'SUM(qty) AS qty'])->groupBy(['tbl_general_master.item_code', 'tbl_material_stock.user_code']);
//        $query->andWhere(['user_code' => Yii::$app->session->get('UserCode')]);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['productCode', 'userCode', 'itemCode as code']);
        $this->load($params);
        Yii::$app->general->filterByOrg($query, $this);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere([
//            'tbl_material_stock.product_code' => !empty($this->spare_type) ? $this->spare_type : $this->product_code,
//            'tbl_general_master.field_value' => $this->product_code,
            'tbl_material_stock.user_code' => $this->user_code,
            'tbl_material_stock.org_master_code' => $this->org_master_code,
            'tbl_general_master.item_code' => $this->product_code,
        ]);


        $query->andFilterWhere(['like', 'tbl_material_stock.sr_no', $this->sr_no]);
        // ->andFilterWhere(['like', 'tbl_general_master.field_value', $this->product_code]);

        $query->orderBy('tbl_general_master.item_code');

        return $dataProvider;
    }

    public function stocktranssearch($params) {
        $query = TblMaterialStock::find();
        $query->andWhere(['user_code' => Yii::$app->session->get('UserCode')]);
        $query->andWhere(['!=', 'qty', 0]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);
        $query->joinWith(['productCode']);
        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'material_stock_code' => $this->material_stock_code,
//            'product_code' => !empty($this->spare_type) ? $this->spare_type : $this->product_code,
        ]);

        $query->andFilterWhere(['like', 'sr_no', $this->sr_no])
                ->andFilterWhere(['like', 'type', $this->type])
                ->andFilterWhere(['like', 'tbl_general_master.field_value', $this->product_code]);

        return $dataProvider;
    }

    public function stocktransuserwisesearch($params) {
        $query = TblMaterialStock::find();
        $this->load($params);
        if ($this->user_code) {
            $query->andWhere(['user_code' => $this->user_code]);
            $query->andWhere(['!=', 'qty', 0]);
        } else {
            $query->andWhere(['user_code' => '']);
        }

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);
        $query->joinWith(['productCode']);


        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'material_stock_code' => $this->material_stock_code,
//            'product_code' => !empty($this->spare_type) ? $this->spare_type : $this->product_code,
            'tbl_general_master.item_code' => $this->product_code,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type]);

        return $dataProvider;
    }

    public function detailsearch($params) {

        $query = TblMaterialStock::find();
        $query->andWhere(['user_code' => $this->user_code, 'product_code' => ArrayHelper::getColumn($this->itemProducts, 'master_code')]);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $dataProvider;
    }

    public function tagsrnosearch($params) {
        $query = TblMaterialStock::find()->select('tbl_material_stock.*')->distinct();
        $query->joinWith(['productCode', 'stockTransaction']);
        $this->load($params);
        $valid = FALSE;
        if (!empty($params) && $this->validate() && Yii::$app->general->validateDatePeriod($this, 'f_to_date', $this->f_from_date, $this->f_to_date, 30)) {
            $valid = TRUE;
            $query->andWhere(['>=', 'tbl_material_stock_transaction.transaction_date', date('Y-m-d', strtotime($this->f_from_date))]);
            $query->andWhere(['<=', 'tbl_material_stock_transaction.transaction_date', date('Y-m-d', strtotime($this->f_to_date))]);
            $query->andWhere(['tbl_material_stock.org_master_code' => $this->org_master_code]);
            $query->andWhere(['tbl_general_master.item_code' => $this->product_code, 'tbl_material_stock.is_tag' => 1]);
            $query->andWhere(['>', 'tbl_material_stock.qty', 0]);
            $query->andWhere(['OR', ['IS', 'tbl_material_stock.spare_tag_no', NULL], ['=', 'tbl_material_stock.spare_tag_no', '']]);
        }
        if (!$valid) {
            $query->andWhere('0=1');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);

        $query->andFilterWhere([
            'tbl_material_stock.user_code' => $this->user_code,
        ]);
        $query->orderBy('tbl_material_stock.user_code ASC');

        return $dataProvider;
    }

}
