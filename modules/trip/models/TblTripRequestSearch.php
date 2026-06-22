<?php

namespace app\modules\trip\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\trip\models\TblTripRequest;

/**
 * TblTripRequestSearch represents the model behind the search form of `app\modules\trip\models\TblTripRequest`.
 */
class TblTripRequestSearch extends TblTripRequest {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['trip_code', 'user_code', 'status', 'device_id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'lat_long', 'from_date', 'to_date', 'remarks', 'purpose', 'status_remarks', 'travelling_mode', 'approval_authority'], 'safe'],
                [['advance_amount'], 'number'],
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
        $query = TblTripRequest::find();
        $query->joinWith(['subOrdinaterDetails', 'userCode', 'regionCode', 'masterCode', 'regionMasterCode as regionGeneralMaster', 'travellingMode as generalMaster', 'statusMasterCode as satusGeneralMaster', 'userCode.employeeCode']);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'from_date', 'to_date');
        Yii::$app->general->filterByOrg($query, $this, '', 'user_code');
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'tbl_trip_request.advance_amount' => $this->advance_amount,
            'tbl_trip_request.user_code' => $this->user_code
        ]);

        $query->andFilterWhere(['like', 'tbl_trip_request.status', $this->status]);

        if (empty(Yii::$app->session->get('removeRls'))) {
            $query->andWhere(['or', ['tbl_trip_request.approval_authority' => NULL], ['tbl_trip_request.approval_authority' => Yii::$app->session->get('UserCode')], ['tbl_trip_request.user_code' => Yii::$app->session->get('UserCode')], ['tbl_trip_subordinates.user_code' => Yii::$app->session->get('UserCode')]]);
        }

        return $dataProvider;
    }

}
