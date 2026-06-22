<?php

namespace app\modules\installation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\installation\models\TblInstallationDetail;

/**
 * TblInstallationDetailSearch represents the model behind the search form of `app\modules\installation\models\TblInstallationDetail`.
 */
class TblInstallationDetailSearch extends TblInstallationDetail {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['inst_detail_code', 'installation_code', 'product_code', 'sr_no', 'warranty_start_date', 'warranty_end_date', 'remarks', 'created_at', 'created_by', 'updated_at', 'updated_by', 'device_id', 'lat_long'], 'safe'],
                [['warranty_period'], 'number'],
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
        $query = TblInstallationDetail::find();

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

    public function serialnosearch($params) {
        $query = TblInstallationDetail::find();
        $query->joinWith(['productCode', 'installationCode', 'installationCode.projectCode', 'installationCode.organisationMasterCode', 'installationCode.organisationMasterCode.orgMasterType as type']);

        $query->andWhere(['sr_no' => $this->sr_no]);
        $query->andWhere(['!=', 'sr_no', '']);


        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
//            $query->where('0=1');
            return $dataProvider;
        }
        return $dataProvider;
    }

}
