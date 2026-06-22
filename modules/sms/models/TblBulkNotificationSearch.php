<?php

namespace app\modules\sms\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sms\models\TblBulkNotification;

/**
 * TblBulkNotificationSearch represents the model behind the search form of `app\modules\sms\models\TblBulkNotification`.
 */
class TblBulkNotificationSearch extends TblBulkNotification {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['bulk_notification_id', 'content_id', 'status'], 'integer'],
                [['app_type', 'user_type', 'user_code', 'org_master_code', 'department_code', 'project_code', 'wef_date', 'title', 'message', 'campaign_name', 'receiver_type', 'entry_datetime', 'pickup_datetime', 'response_datetime', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblBulkNotification::find();
        $query->joinWith(['apiMaster', 'orgMasterCode', 'departmentCode', 'userCode']);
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
            'bulk_notification_id' => $this->bulk_notification_id,
            'content_id' => $this->content_id,
            'status' => $this->status,
        ]);
        Yii::$app->general->filterByDate($query, $this, 'wef_date');

        $query->andFilterWhere(['like', 'app_type', $this->app_type])
                ->andFilterWhere(['like', 'user_type', $this->user_type])
                ->andFilterWhere(['like', 'user_code', $this->user_code])
                ->andFilterWhere(['like', 'org_master_code', $this->org_master_code])
                ->andFilterWhere(['like', 'department_code', $this->department_code])
                ->andFilterWhere(['like', 'project_code', $this->project_code])
                ->andFilterWhere(['like', 'title', $this->title])
                ->andFilterWhere(['like', 'message', $this->message])
                ->andFilterWhere(['like', 'campaign_name', $this->campaign_name])
                ->andFilterWhere(['like', 'receiver_type', $this->receiver_type]);
        return $dataProvider;
    }

}
