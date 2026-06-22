<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblAmcType;

/**
 * TblAmcTypeSearch represents the model behind the search form of `app\modules\inventory\models\TblAmcType`.
 */
class TblAmcTypeSearch extends TblAmcType {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['amc_type_code', 'amc_type', 'project_code', 'org_master_code', 'location_detail', 'dispatch_datetime', 'vehicle_no', 'mode_of_transport', 'arriving_detail', 'driver_detail', 'received_detail', 'created_at', 'created_by', 'updated_at', 'updated_by', 'invoice_no', 'location_code', 'remarks', 'sr_no'], 'safe'],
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
        $query = TblAmcType::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['detailCode', 'projectCode', 'orgMasterCode', 'amcType']);
        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'tbl_amc_type.amc_datetime');
        Yii::$app->general->filterByOrg($query, $this);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere(['LIKE', 'tbl_amc_type.invoice_no', $this->invoice_no])
                ->andFilterWhere(['LIKE', 'tbl_amc_type_detail.sr_no', $this->sr_no]);
        return $dataProvider;
    }

}
