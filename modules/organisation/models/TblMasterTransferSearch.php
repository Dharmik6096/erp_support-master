<?php

namespace app\modules\organisation\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\organisation\models\TblMasterTransfer;

/**
 * TblMasterTransferSearch represents the model behind the search form of `app\modules\organisation\models\TblMasterTransfer`.
 */
class TblMasterTransferSearch extends TblMasterTransfer {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['master_transfer_code', 'status', 'update_transaction'], 'safe'],
                [['master_type', 'transfer_type', 'invoice_no', 'old_project_code', 'new_project_code', 'old_org_master_code', 'new_org_master_code', 'wef_date', 'pick_datetime', 'response_datetime', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'safe'],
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
        $query = TblMasterTransfer::find();
        $query->joinWith(['oldProjectCode', 'oldOrgMasterCode', 'newProjectCode as project', 'newOrgMasterCode as orgMaster']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        Yii::$app->general->filterByDate($query, $this, 'wef_date');


        return $dataProvider;
    }

}
