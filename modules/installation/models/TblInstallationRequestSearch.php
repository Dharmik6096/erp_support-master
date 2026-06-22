<?php

namespace app\modules\installation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\installation\models\TblInstallationRequest;

/**
 * TblInstallationRequestSearch represents the model behind the search form of `app\modules\installation\models\TblInstallationRequest`.
 */
class TblInstallationRequestSearch extends TblInstallationRequest {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['installation_request_code'], 'integer'],
            [['other_contact_person_name', 'other_contact_no', 'mobile_no', 'site_ready', 'device_ready', 'remarks', 'installation_date', 'created_at', 'created_by', 'updated_at', 'updated_by', 'activation_id'], 'safe'],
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
        $query = TblInstallationRequest::find();
//        $query->andFilterWhere(['machine_sr_no' => $this->machine_sr_no]);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        $query->joinWith(['dispatchVlcCode.dispatchDetail']);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
//            $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andWhere([
            'tbl_dispatch_detail_vlcc.machine_sr_no' => $this->machine_sr_no,
        ]);
        
        $query->andWhere(['!=', 'tbl_dispatch_detail_vlcc.machine_sr_no', '']);



        return $dataProvider;
    }

}
