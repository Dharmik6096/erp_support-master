<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblDispatchMaster;

/**
 * TblDispatchMasterSearch represents the model behind the search form of `app\modules\inventory\models\TblDispatchMaster`.
 */
class TblDispatchMasterSearch extends TblDispatchMaster {

    public $master_types;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['master_types', 'dispatch_code', 'project_code', 'org_master_code', 'location_detail', 'dispatch_datetime', 'vehicle_no', 'mode_of_transport', 'arriving_detail', 'driver_detail', 'received_detail', 'created_at', 'created_by', 'updated_at', 'updated_by', 'invoice_no', 'sr_no'], 'safe'],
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
        $query = TblDispatchMaster::find();
        $query->joinWith(['projectCode', 'orgMasterCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['detailCode']);
        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'dispatch_datetime');
        Yii::$app->general->filterByOrg($query, $this);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'tbl_dispatch_detail.product_code' => $this->master_types,
        ]);

        $query->andFilterWhere(['LIKE', 'tbl_dispatch_master.invoice_no', $this->invoice_no])
                ->andFilterWhere(['LIKE', 'tbl_dispatch_detail.sr_no', $this->sr_no]);
        return $dataProvider;
    }

}
