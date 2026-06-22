<?php

namespace app\modules\usermanagement\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\usermanagement\models\User;

/**
 * UserSearch represents the model behind the search form about `webvimark\modules\UserManagement\models\User`.
 */
class UserSearch extends User {

    public $org_master_code;

    public function rules() {
        return [
            [['id', 'superadmin', 'status', 'created_at', 'updated_at', 'email_confirmed', 'vendor_type', 'mobile_no', 'org_master_code', 'user_code', 'username'], 'safe'],
            [['username', 'gridRoleSearch', 'registration_ip', 'email'], 'string'],
        ];
    }

    public function scenarios() {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params) {
        $query = User::find();

        $query->with(['roles']);
        $query->joinWith(['employeeCode']);

        if (!Yii::$app->user->isSuperadmin) {
            $query->where(['superadmin' => 0]);
        }
        // $query->where(['user.is_active' => 1]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'vendor_type' => $this->vendor_type,
            'tbl_employee_master.org_master_code' => $this->org_master_code,
//            'user_code' => $this->user_code,
        ]);
        $query->andFilterWhere(['or', ['LIKE', 'username', $this->username], ['LIKE', 'name', $this->username]]);
        $query->andFilterWhere(['LIKE', 'mobile_no', $this->mobile_no]);
        //   Yii::$app->general->filterByOrg($query, $this, 'USER', 'user_code');

        $query->orderBy('created_at desc');
        return $dataProvider;
    }

}
