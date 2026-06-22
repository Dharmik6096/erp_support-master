<?php

namespace app\modules\webservice\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\webservice\models\TblAppActivation;

/**
 * TblAppActivationSearch represents the model behind the search form of `app\modules\webservice\models\TblAppActivation`.
 */
class TblAppActivationSearch extends TblAppActivation {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['activation_id', 'type', 'sms_sent', 'is_active', 'is_delete', 'is_expired', 'language_code'], 'integer'],
            [['code', 'mobile_no', 'imei_no', 'orignating_timestamp', 'posting_timestamp', 'sms_log', 'otp_code', 'token', 'updated_at', 'expired_datetime', 'device_id', 'version_no', 'identity_code', 'lat_long', 'mobile_details', 'user_code', 'org_master_code'], 'safe'],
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
        $query = TblAppActivation::find()->where(['tbl_app_activation.is_active' => 1]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['userCode.employeeCode'])->where(['tbl_app_activation.type' => 1]);
        $this->load($params);
        Yii::$app->general->filterByOrg($query, $this, 'USER', 'code');
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions

        $query->andFilterWhere(['tbl_app_activation.code' => $this->user_code])
                ->andFilterWhere(['tbl_employee_master.org_master_code' => $this->org_master_code]);
        $query->andFilterWhere(['like', 'tbl_app_activation.mobile_no', $this->mobile_no]);
        if (empty($this->user_code) && empty($this->org_master_code)) {
            if (!empty($this->mobile_no)) {
                $query->orWhere([
                    'and',
                    ['type' => 2],
                    ['like', 'tbl_app_activation.mobile_no', $this->mobile_no]
                ]);
            } else {
                $query->orWhere(['type' => 2]);
            }
        }
        $query->andWhere(['tbl_app_activation.is_active' => 1]);
        return $dataProvider;
    }

}
