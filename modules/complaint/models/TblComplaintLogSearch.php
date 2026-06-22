<?php

namespace app\modules\complaint\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\complaint\models\TblComplaintLog;

class TblComplaintLogSearch extends TblComplaintLog {

    public $org_master_code;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['contact_no', 'village_name', 'product_code', 'sr_no', 'problem_type', 'customer_remark', 'branch_code', 'status', 'remark', 'created_at', 'created_by', 'updated_by', 'org_master_code', 'ticket_no'], 'safe'],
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
        $query = TblComplaintLog::find();
        $query->joinWith(['orgMasterCode', 'productCode', 'complaintSubType as type']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        Yii::$app->general->filterByDate($query, $this, 'tbl_complaint_log.created_at');

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'tbl_complaint_log.contact_no' => $this->contact_no,
            'tbl_complaint_log.product_code' => $this->product_code,
            'tbl_complaint_log.branch_code' => $this->org_master_code,
            'tbl_complaint_log.status' => $this->status,
            'tbl_complaint_log.ticket_no' => $this->ticket_no,
        ]);
        return $dataProvider;
    }

}
