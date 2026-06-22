<?php

namespace app\modules\inventory\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\TblMaterialIntransit;

/**
 * TblMaterialIntransitSearch represents the model behind the search form of `app\modules\inventory\models\TblMaterialIntransit`.
 */
class TblMaterialIntransitSearch extends TblMaterialIntransit {

    public $from_date, $to_date;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['intransit_code', 'qty', 'type'], 'integer'],
                [['product_code', 'sr_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'to_user_code', 'dispatch_date', 'created_at', 'created_by', 'updated_at', 'updated_by', 'from_date', 'to_date'], 'safe'],
                [['to_org_master_code', 'to_user_code', 'from_date', 'to_date'], 'required'],
                [['to_date'], 'validateToDate'],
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
    public function search($params, $self_check = TRUE, $autoScript = False) {
        $query = TblMaterialIntransit::find();
        $this->load($params);
        if ($self_check) {
            $query->andWhere(['to_user_code' => Yii::$app->session->get('UserCode')]);
        } else {
            if (!empty($this->to_user_code)) {
                $query->andWhere(['to_user_code' => $this->to_user_code]);
            }
        }
        if (!empty($this->dispatch_date)) {
            if ($autoScript) {
                $query->andWhere(['<=', 'created_at', date('Y-m-d H:i:s', strtotime($this->dispatch_date))]);
            } else {
                $query->andWhere(['between', 'created_at', date('Y-m-d H:i:s', strtotime($this->dispatch_date)), date('Y-m-d H:i:s')]);
            }
        }
        if (!$autoScript) {
            $from_date = !empty($this->from_date) ? date('Y-m-d', strtotime($this->from_date)) : date('Y-m-d');
            $query->andFilterWhere(['>=', 'cast(tbl_material_intransit.created_at as date)', $from_date]);
        }
        if (!$autoScript) {
            $to_date = !empty($this->to_date) ? date('Y-m-d', strtotime($this->to_date)) : date('Y-m-d');
            $query->andFilterWhere(['<=', 'cast(tbl_material_intransit.created_at as date)', $to_date]);
        }

        $query->andWhere(['!=', 'qty', 0]);
// add conditions that should always apply here
// var_dump($this->dispatch_date);
// var_dump(date('Y-m-d', strtotime($this->dispatch_date)));
// die();
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false
        ]);



        if (!$this->validate()) {
// uncomment the following line if you do not want to return any records when validation fails
// $query->where('0=1');
            return $dataProvider;
        }

// grid filtering conditions

        return $dataProvider;
    }

    public function validateToDate($attribute, $params) {
        if (!empty($this->from_date) && !empty($this->to_date)) {
            $fDate = date('Y-m-d', strtotime($this->from_date));
            $tDate = date('Y-m-d', strtotime($this->to_date));
            if ($tDate < $fDate) {
                $this->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
                return false;
            } else {
                $fDate = date_create($fDate);
                $tDate = date_create($tDate);
                $diff = date_diff($fDate, $tDate);
                $DayCount = $diff->format("%a");
                $DayCount = $DayCount + 1;
                if ($DayCount > 30) {
                    $this->addError('to_date', Yii::t('app/validation', 'Day Difference can not be greater than 30.'));
                    return false;
                }
            }
        }
    }

    public function serialnosearch($params) {
        $query = TblMaterialIntransit::find();
        $query->andWhere(['sr_no' => $this->sr_no]);
        $query->andWhere(['!=', 'sr_no', '']);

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
